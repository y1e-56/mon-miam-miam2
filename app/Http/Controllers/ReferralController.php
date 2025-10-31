<?php

namespace App\Http\Controllers;

use App\Models\Referral;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReferralController extends Controller
{
    /**
     * Génère un code de parrainage unique pour l'utilisateur
     */
    public function generate(Request $request)
    {
        $user = Auth::user();

        // Si l'utilisateur n'a pas encore de code, en générer un
        if (!$user->referral_code) {
            do {
                $code = Str::upper(Str::random(8));
            } while (User::where('referral_code', $code)->exists());

            $user->update(['referral_code' => $code]);
        }

        return response()->json([
            'referral_code' => $user->referral_code,
            'message' => 'Code de parrainage généré avec succès'
        ]);
    }

    /**
     * Utilise un code de parrainage lors de l'inscription
     */
    public function useCode(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        $user = Auth::user();
        $code = $request->code;

        // Vérifier que l'utilisateur n'a pas déjà utilisé un code
        $existingReferral = Referral::where('referred_id', $user->id)->first();
        if ($existingReferral) {
            return response()->json(['message' => 'Vous avez déjà utilisé un code de parrainage'], 400);
        }

        // Trouver le parrain par son code
        $referrer = User::where('referral_code', $code)->first();
        if (!$referrer) {
            return response()->json(['message' => 'Code de parrainage invalide'], 404);
        }

        // Vérifier qu'on ne peut pas se parrainer soi-même
        if ($referrer->id === $user->id) {
            return response()->json(['message' => 'Vous ne pouvez pas utiliser votre propre code'], 400);
        }

        // Créer l'enregistrement de parrainage
        Referral::create([
            'referrer_id' => $referrer->id,
            'referred_id' => $user->id,
            'referral_date' => now(),
            'points_awarded' => 0,
            'status' => 'en attente',
        ]);

        return response()->json([
            'message' => 'Code de parrainage utilisé avec succès',
            'referrer_name' => $referrer->name
        ]);
    }

    /**
     * Attribue les récompenses de parrainage après première commande
     */
    public function rewardReferrer(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id']);

        $order = \App\Models\Order::findOrFail($request->order_id);
        $user = $order->user;

        // Trouver le parrainage en attente
        $referral = Referral::where('referred_id', $user->id)
            ->where('status', 'en attente')
            ->first();

        if (!$referral) {
            return response()->json(['message' => 'Aucun parrainage en attente trouvé'], 404);
        }

        // Vérifier que c'est bien la première commande de l'utilisateur
        $firstOrder = \App\Models\Order::where('user_id', $user->id)
            ->orderBy('created_at', 'asc')
            ->first();

        if ($firstOrder->id !== $order->id) {
            return response()->json(['message' => 'Ce n\'est pas la première commande de l\'utilisateur'], 400);
        }

        // Attribuer les points de récompense (5 points par défaut)
        $rewardPoints = 5;
        $referrer = User::find($referral->referrer_id);
        $referrer->addLoyaltyPoints($rewardPoints);

        // Mettre à jour le statut du parrainage
        $referral->update([
            'points_awarded' => $rewardPoints,
            'status' => 'récompensé'
        ]);

        return response()->json([
            'message' => 'Récompense de parrainage attribuée',
            'points_awarded' => $rewardPoints,
            'referrer_name' => $referrer->name
        ]);
    }

    /**
     * Récupère les statistiques de parrainage d'un utilisateur
     */
    public function getReferralStats(Request $request)
    {
        $user = Auth::user();

        $referralsSent = Referral::where('referrer_id', $user->id)->get();
        $referralsReceived = Referral::where('referred_id', $user->id)->first();

        $stats = [
            'referral_code' => $user->referral_code,
            'total_referrals' => $referralsSent->count(),
            'successful_referrals' => $referralsSent->where('status', 'récompensé')->count(),
            'pending_referrals' => $referralsSent->where('status', 'en attente')->count(),
            'total_points_earned' => $referralsSent->sum('points_awarded'),
            'has_used_referral' => $referralsReceived ? true : false,
            'referrer_name' => $referralsReceived ? $referralsReceived->referrer->name : null
        ];

        return response()->json($stats);
    }

    /**
     * Liste des filleuls d'un utilisateur
     */
    public function getReferrals(Request $request)
    {
        $user = Auth::user();

        $referrals = Referral::where('referrer_id', $user->id)
            ->with('referred:id,name,email,created_at')
            ->orderBy('referral_date', 'desc')
            ->get()
            ->map(function ($referral) {
                return [
                    'id' => $referral->id,
                    'referred_user' => [
                        'name' => $referral->referred->name,
                        'email' => $referral->referred->email,
                        'joined_at' => $referral->referred->created_at
                    ],
                    'referral_date' => $referral->referral_date,
                    'status' => $referral->status,
                    'points_awarded' => $referral->points_awarded
                ];
            });

        return response()->json($referrals);
    }
}
