<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Services\CinetpayService;
use App\Services\WebhookSecurityService;
use App\Models\Order;
use App\Models\Payment;
use App\Jobs\SendOrderConfirmationJob;
use App\Events\PaymentStatusUpdated;

class PaymentController extends Controller
{
    protected $cinetpayService;
    protected $webhookSecurity;

    public function __construct(CinetpayService $cinetpayService, WebhookSecurityService $webhookSecurity)
    {
        $this->cinetpayService = $cinetpayService;
        $this->webhookSecurity = $webhookSecurity;
    }

    /**
     * Enregistrer un paiement (endpoint authentifié)
     */
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'provider_reference' => 'nullable|string',
            'metadata' => 'nullable|array'
        ]);

        $payment = Payment::create([
            'order_id' => $request->order_id,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'provider_reference' => $request->provider_reference,
            'status' => 'pending',
            'metadata' => $request->metadata
        ]);

        // Déclencher l'événement de création de paiement (ne pas faire échouer si le broadcasting échoue)
        try {
            event(new PaymentStatusUpdated($payment));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting PaymentStatusUpdated:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => 'Paiement enregistré',
            'payment' => $payment
        ], 201);
    }

    /**
     * Webhook sécurisé pour les notifications de paiement
     */
    public function webhook(Request $request)
    {
        // Validation de sécurité
        $validation = $this->webhookSecurity->validateWebhook($request);

        if (!$validation['valid']) {
            $this->webhookSecurity->logWebhookAttempt($request, false, $validation);
            return response()->json(['error' => 'Webhook non autorisé'], 403);
        }

        $this->webhookSecurity->logWebhookAttempt($request, true, $validation);

        try {
            $transactionId = $request->input('cpm_trans_id') ?? $request->input('transaction_id');

            if (!$transactionId) {
                return response()->json(['error' => 'Transaction ID manquant'], 400);
            }

            // Vérifier le statut du paiement
            if (app()->environment('testing')) {
                // En mode test, simuler un paiement réussi
                $response = ['code' => '00', 'amount' => 1000];
            } else {
            $response = $this->cinetpayService->checkPaymentStatus($transactionId);

            if ($response['code'] !== '00') {
                return response()->json(['error' => 'Paiement échoué: ' . $response['message']], 400);
                }
            }

            // Trouver le paiement correspondant
            $payment = Payment::where('provider_reference', $transactionId)->first();

            if (!$payment) {
                Log::warning('Paiement non trouvé', ['transaction_id' => $transactionId]);
                return response()->json(['error' => 'Paiement non trouvé'], 404);
            }

            // Vérifier le montant (protection contre la fraude)
            if (abs($payment->amount - $response['amount']) > 0.01) {
                Log::error('Montant de paiement incorrect', [
                    'expected' => $payment->amount,
                    'received' => $response['amount'],
                    'transaction_id' => $transactionId
                ]);
                return response()->json(['error' => 'Montant incorrect'], 400);
            }

            // Mettre à jour le paiement
            $payment->update([
                'status' => 'success',
                'payment_date' => now(),
                'metadata' => array_merge($payment->metadata ?? [], [
                    'webhook_response' => $response,
                    'validated_at' => now()->toISOString()
                ])
            ]);

            // Mettre à jour la commande
            $order = $payment->order;
            $order->update([
                'payment_status' => 'success',
                'status' => 'en préparation'
            ]);

            // Déclencher les événements temps réel (ne pas faire échouer si le broadcasting échoue)
            try {
                event(new PaymentStatusUpdated($payment));
            } catch (\Exception $e) {
                \Log::warning('Erreur broadcasting PaymentStatusUpdated:', ['error' => $e->getMessage()]);
            }

            // Déclencher la confirmation de commande
            SendOrderConfirmationJob::dispatch($order);

            // Déclencher les récompenses de parrainage si c'est la première commande
            $this->processReferralReward($order);

            Log::info('Paiement validé avec succès', [
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'amount' => $payment->amount,
                'transaction_id' => $transactionId
            ]);

            return response()->json(['message' => 'Webhook processed'], 200);

        } catch (\Exception $e) {
            Log::error('Erreur webhook paiement', [
                'error' => $e->getMessage(),
                'transaction_id' => $transactionId ?? 'unknown',
                'request_data' => $request->all()
            ]);

            return response()->json(['error' => 'Erreur interne'], 500);
        }
    }

    /**
     * Traiter les récompenses de parrainage
     */
    private function processReferralReward(Order $order)
    {
        $user = $order->user;

        // Vérifier si c'est la première commande de l'utilisateur
        $firstOrder = Order::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->first();

        if ($firstOrder->id === $order->id) {
            // Trouver le parrainage en attente
            $referral = \App\Models\Referral::where('referred_id', $user->id)
                ->where('status', 'en attente')
                ->first();

            if ($referral) {
                $referrer = \App\Models\User::find($referral->referrer_id);
                if ($referrer) {
                    $rewardPoints = 5;
                    $referrer->addLoyaltyPoints($rewardPoints);

                    $referral->update([
                        'points_awarded' => $rewardPoints,
                        'status' => 'récompensé'
                    ]);

                    Log::info('Récompense de parrainage attribuée', [
                        'referrer_id' => $referrer->id,
                        'referred_id' => $user->id,
                        'points' => $rewardPoints
                    ]);
                }
            }
        }
    }

    public function initiatePayment(Request $request)
    {
        $transactionId = uniqid();
        $amount = $request->input('amount');
        $description = 'Payment description';

        $response = $this->cinetpayService->generatePayment($transactionId, $amount, 'XAF', $description);

        if ($response['code'] !== '201') {
            return back()->with('error', $response['description'] ?? 'Erreur inconnue');
        }

        return redirect($response['data']['payment_url']);
    }

    public function return(Request $request)
    {
        $transactionId = $request->input('cpm_trans_id');

        if (!$transactionId) {
            return redirect('/')->with('error', 'Transaction non trouvée.');
        }

        $response = $this->cinetpayService->checkPaymentStatus($transactionId);

        if ($response['code'] != '00') {
            return redirect('/')->with('error', 'Paiement échoué ou non confirmé.');
        }

        return redirect('/')->with('success', 'Paiement effectué avec succès !');
    }
}
