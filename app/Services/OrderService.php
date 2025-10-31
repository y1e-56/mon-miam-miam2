<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use App\Models\Referral;
use App\Models\User;
use Exception;

class OrderService
{
    protected CinetpayService $cinetpayService;

    public function __construct(CinetpayService $cinetpayService)
    {
        $this->cinetpayService = $cinetpayService;
    }

    /**
     * Crée une commande après vérification du paiement
     */
    public function createOrderFromPayment(array $data): ?Order
    {
        // Étape 1 : Vérifier le paiement avec Cinetpay
        $transactionId = $data['transaction_id'] ?? null;
        if (!$transactionId) {
            throw new Exception('Transaction ID requis pour valider le paiement.');
        }

        $paymentResponse = $this->cinetpayService->verifyTransaction($transactionId);
        if (!$paymentResponse || !$this->cinetpayService->isPaymentValid($paymentResponse)) {
            throw new Exception('Paiement non validé par Cinetpay.');
        }

        // Optionnel : vérifie que le montant correspond
        $expectedAmount = $data['total'] ?? 0;
        $paidAmount = (float) ($paymentResponse['cpm_amount'] ?? 0);
        if ($paidAmount < $expectedAmount) {
            throw new Exception("Montant payé ({$paidAmount}) inférieur au montant attendu ({$expectedAmount}).");
        }

        // Étape 2 : Créer la commande (comme avant)
        return DB::transaction(function () use ($data) {
            $order = Order::create([
                'user_id' => $data['user_id'],
                'total_amount' => $data['total'] ?? 0,
                'status' => 'confirmée', // ou 'payée'
                'transaction_id' => $data['transaction_id'],
            ]);

            foreach ($data['items'] as $it) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $it['menu_item_id'],
                    'quantity' => $it['quantity'],
                    'price' => $it['price'] ?? 0,
                ]);
            }

            // Loyalty points
            $user = User::find($data['user_id']);
            $total = $data['total'] ?? 0;
            $pointsEarned = (int) floor($total / 1000);
            if ($pointsEarned > 0 && $user) {
                $user->addLoyaltyPoints($pointsEarned);
            }

            // Récompense parrainage
            if ($user) {
                $referral = Referral::where('referred_id', $user->id)
                    ->where('status', 'en attente')
                    ->first();
                if ($referral) {
                    $referrer = User::find($referral->referrer_id);
                    if ($referrer) {
                        $referrer->addLoyaltyPoints(5);
                        $referral->points_awarded = 5;
                        $referral->status = 'récompensé';
                        $referral->save();
                    }
                }
            }

            return $order;
        });
    }
}
