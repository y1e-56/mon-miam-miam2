<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\GameHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserStatsController extends Controller
{
    /**
     * Réinitialiser les statistiques personnelles de l'utilisateur
     */
    public function resetPersonalStats(Request $request)
    {
        $user = Auth::user();

        // Vérifier que l'utilisateur est un étudiant
        if ($user->role !== 'student') {
            return response()->json([
                'success' => false,
                'message' => 'Seuls les étudiants peuvent réinitialiser leurs statistiques personnelles'
            ], 403);
        }

        DB::beginTransaction();
        try {
            // Marquer les commandes comme "masquées" pour l'utilisateur (pas supprimées)
            Order::where('user_id', $user->id)
                ->update(['hidden_from_user' => true]);

            // Marquer l'historique des jeux comme "masqué" pour l'utilisateur
            GameHistory::where('user_id', $user->id)
                ->update(['hidden_from_user' => true]);

            // Réinitialiser les points de fidélité à 0
            $user->loyalty_points = 0;
            $user->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Statistiques personnelles réinitialisées avec succès',
                'new_balance' => $user->loyalty_points
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la réinitialisation'
            ], 500);
        }
    }

    /**
     * Récupérer les statistiques personnelles de l'utilisateur (commandes non masquées)
     */
    public function getPersonalStats(Request $request)
    {
        $user = Auth::user();

        // Récupérer les commandes non masquées pour l'utilisateur
        $orders = Order::where('user_id', $user->id)
            ->where('hidden_from_user', false)
            ->with(['items.menuItem'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Calculer les statistiques
        $totalSpent = (float) $orders->sum('total_amount'); // S'assurer que c'est un float
        $totalOrders = $orders->count();
        $loyaltyPoints = (int) ($user->loyalty_points ?? 0);

        return response()->json([
            'success' => true,
            'stats' => [
                'total_spent' => $totalSpent, // Retourner 0.0 même si pas de commandes
                'total_orders' => $totalOrders,
                'loyalty_points' => $loyaltyPoints,
                'average_order' => $totalOrders > 0 ? round($totalSpent / $totalOrders, 2) : 0
            ],
            'orders' => $orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'total' => $order->total_amount,
                    'status' => $order->status,
                    'created_at' => $order->created_at->toISOString(),
                    'items' => $order->items->map(function ($item) {
                        return [
                            'name' => $item->menuItem->name ?? 'Plat supprimé',
                            'quantity' => $item->quantity,
                            'price' => $item->price
                        ];
                    })
                ];
            })
        ]);
    }

    /**
     * Récupérer toutes les commandes d'un utilisateur (pour admin/gérant)
     */
    public function getAllUserOrders(Request $request, $userId)
    {
        $currentUser = Auth::user();

        // Vérifier que l'utilisateur est admin ou gérant
        if (!in_array($currentUser->role, ['admin', 'gerant'])) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        $orders = Order::where('user_id', $userId)
            ->with(['items.menuItem', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'orders' => $orders->map(function ($order) {
                return [
                    'id' => $order->id,
                    'user_name' => $order->user->name,
                    'user_email' => $order->user->email,
                    'total' => $order->total_amount,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'created_at' => $order->created_at->toISOString(),
                    'hidden_from_user' => $order->hidden_from_user ?? false,
                    'items' => $order->items->map(function ($item) {
                        return [
                            'name' => $item->menuItem->name ?? 'Plat supprimé',
                            'quantity' => $item->quantity,
                            'price' => $item->price
                        ];
                    })
                ];
            })
        ]);
    }
}
