<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\CreateOrderRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\MenuItem;
use App\Models\Referral;
use App\Models\User;
use App\Events\OrderStatusUpdated;
use App\Events\NewOrderCreated;

class OrderController extends Controller
{
    // 🔸 1. Ajouter un plat au panier
    public function addToCart(Request $request)
    {
        $request->validate([
            'menu_item_id' => 'required|exists:menu_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Vérifier que le plat existe et est disponible
        $menuItem = MenuItem::find($request->menu_item_id);

        if (!$menuItem) {
            return response()->json(['message' => 'Plat introuvable'], 404);
        }

        if (!$menuItem->is_available) {
            return response()->json([
                'message' => 'Ce plat n\'est actuellement pas disponible',
                'error' => 'unavailable'
            ], 400);
        }

        Cart::create([
            'user_id' => auth()->id(),
            'menu_item_id' => $request->menu_item_id,
            'quantity' => $request->quantity,
        ]);

        return response()->json(['message' => 'Plat ajouté au panier'], 201);
    }

    // 🔸 2. Valider la commande
    public function placeOrder(CreateOrderRequest $request)
    {
        $cartItems = Cart::where('user_id', auth()->id())->with('menuItem')->get();

        if ($cartItems->isEmpty()) {
            return response()->json(['message' => 'Panier vide'], 400);
        }

        // Vérifier que tous les plats sont toujours disponibles
        $unavailableItems = [];
        foreach ($cartItems as $item) {
            if (!$item->menuItem) {
                $unavailableItems[] = 'Plat supprimé';
                continue;
            }

            if (!$item->menuItem->is_available) {
                $unavailableItems[] = $item->menuItem->name;
            }
        }

        if (!empty($unavailableItems)) {
            // Retirer les plats indisponibles du panier
            foreach ($cartItems as $item) {
                if (!$item->menuItem || !$item->menuItem->is_available) {
                    $item->delete();
                }
            }

            return response()->json([
                'message' => 'Certains plats ne sont plus disponibles : ' . implode(', ', $unavailableItems),
                'unavailable_items' => $unavailableItems,
                'error' => 'unavailable_items'
            ], 400);
        }

        $total = 0;
        foreach ($cartItems as $item) {
            $total += $item->menuItem->price * $item->quantity;
        }

        $appliedPromoCode = null;
        $discount = 0;
        $pointsUsed = 0;
        $pointsDiscount = 0;

        // Appliquer la réduction des points de fidélité si demandée
        if ($request->boolean('use_points')) {
            $user = auth()->user();
            $availablePoints = $user->loyalty_points ?? 0;

            // Calculer combien de points peuvent être utilisés (multiples de 15)
            $pointsToUse = floor($availablePoints / 15) * 15;

            // Calculer la réduction : 15 points = 1000 FCFA
            if ($pointsToUse > 0) {
                $pointsDiscount = floor($pointsToUse / 15) * 1000;

                // Ne pas dépasser le total de la commande
                if ($pointsDiscount > $total) {
                    $pointsDiscount = $total;
                    // Recalculer les points nécessaires pour cette réduction
                    $pointsToUse = ceil($pointsDiscount / 1000) * 15;
                    // S'assurer qu'on ne dépasse pas les points disponibles
                    if ($pointsToUse > $availablePoints) {
                        $pointsToUse = floor($availablePoints / 15) * 15;
                        $pointsDiscount = floor($pointsToUse / 15) * 1000;
                    }
                }

                $pointsUsed = $pointsToUse;
                \Log::info("Points de fidélité utilisés: {$pointsUsed} points pour une réduction de {$pointsDiscount} FCFA");
            }
        }

        // Appliquer la réduction du code promo si présent
        if ($request->filled('promo_code')) {
            $promo = \App\Models\Promotion::where('code', $request->promo_code)
                ->whereDate('date_debut', '<=', now())
                ->whereDate('date_fin', '>=', now())
                ->first();
            if ($promo && $promo->discount_amount) {
                $discount = (float) $promo->discount_amount;
                // Ensure discount does not exceed total
                if ($discount > $total) {
                    $discount = $total;
                }
                $appliedPromoCode = $promo->code;
            }
        }

        // Calculer le total final : total - réduction points - réduction promo
        $finalTotal = $total - $pointsDiscount - $discount;

        // S'assurer que le total final n'est pas négatif
        if ($finalTotal < 0) {
            $finalTotal = 0;
        }

        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $finalTotal,
            'promo_code' => $appliedPromoCode,
            'discount_amount' => ($discount + $pointsDiscount) ?: null,
            'status' => 'en préparation',
            'payment_status' => 'pending',
            'loyalty_points_used' => $pointsUsed ?: null,
            'points_discount' => $pointsDiscount ?: null,
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_item_id' => $item->menu_item_id,
                'quantity' => $item->quantity,
                'price' => $item->menuItem->price,
            ]);
        }

        Cart::where('user_id', auth()->id())->delete();

        // Déduire les points utilisés avant d'ajouter les nouveaux points
        $user = auth()->user();
        if ($pointsUsed > 0) {
            $user->decrement('loyalty_points', $pointsUsed);
            \Log::info("Points déduits pour utilisateur {$user->id}: {$pointsUsed} points");
        }

        // Ajout des points de fidélité basés sur le total AVANT réduction
        // 1000 FCFA = 1 point
        $pointsEarned = floor($total / 1000);
        if ($pointsEarned > 0) {
            $user->increment('loyalty_points', $pointsEarned);
            \Log::info("Points gagnés pour utilisateur {$user->id}: {$pointsEarned} points (sur total {$total} FCFA)");
        }

        // Si l'utilisateur a été parrainé, récompenser le parrain sur la première commande
        $user = auth()->user();
        $referral = Referral::where('referred_id', $user->id)->where('status', 'en attente')->first();
        if ($referral) {
            $referrer = User::find($referral->referrer_id);
            if ($referrer) {
                $referrer->increment('loyalty_points', 5);
                $referral->points_awarded = 5;
                $referral->status = 'récompensé';
                $referral->save();
            }
        }

        // Déclencher l'événement de nouvelle commande (ne pas faire échouer la commande si le broadcasting échoue)
        try {
            event(new NewOrderCreated($order));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting NewOrderCreated:', ['error' => $e->getMessage()]);
        }

        // Déclencher l'événement de mise à jour du classement des meilleurs clients (ne pas faire échouer la commande si le broadcasting échoue)
        try {
            event(new \App\Events\TopClientsUpdated('month')); // Mettre à jour le classement mensuel
            event(new \App\Events\TopClientsUpdated('week'));  // Mettre à jour le classement hebdomadaire
            event(new \App\Events\TopClientsUpdated('day'));   // Mettre à jour le classement journalier
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting TopClientsUpdated:', ['error' => $e->getMessage()]);
        }

        // Recharger la commande avec ses relations
        $order->load('items.menuItem');

        return response()->json([
            'message' => 'Commande validée',
            'order' => [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'total_amount' => $order->total_amount,
                'status' => $order->status,
                'payment_status' => $order->payment_status,
                'created_at' => $order->created_at,
                'loyalty_points_used' => $pointsUsed,
                'points_discount' => $pointsDiscount,
                'points_earned' => $pointsEarned,
                'items' => $order->items->map(function ($item) {
                    return [
                        'menuItemId' => $item->menu_item_id,
                        'name' => $item->menuItem->name ?? 'Plat supprimé',
                        'quantity' => $item->quantity,
                        'price' => $item->price
                    ];
                })
            ]
        ], 201);
    }

    // 🔸 3. Voir l’historique des commandes
    public function userOrders($id)
    {
        $orders = Order::where('user_id', $id)->with('items.menuItem')->get();
        return response()->json($orders);
    }

    // Récupère les commandes de l'utilisateur connecté
    public function myOrders()
    {
        $orders = Order::where('user_id', auth()->id())
            ->where('hidden_from_user', false)
            ->with(['items.menuItem'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Formater les données pour le frontend
        $formattedOrders = $orders->map(function ($order) {
            // Mapper les statuts pour l'affichage côté étudiant
            // "livré" en DB correspond à "prêt" pour l'étudiant
            // "annulé" en DB correspond à "stock épuisé" pour l'étudiant
            $statusMapping = [
                'livré' => 'prêt',
                'annulé' => 'stock épuisé',
                'en préparation' => 'en préparation'
            ];
            $displayStatus = $statusMapping[$order->status] ?? $order->status;

            return [
                'id' => $order->id,
                'userId' => $order->user_id,
                'userName' => auth()->user()->name,
                'items' => $order->items->map(function ($item) {
                    return [
                        'menuItemId' => $item->menu_item_id,
                        'name' => $item->menuItem->name ?? 'Plat supprimé',
                        'quantity' => $item->quantity,
                        'price' => $item->price
                    ];
                }),
                'total' => $order->total_amount,
                'status' => $displayStatus, // Utiliser le statut mappé pour l'affichage
                'db_status' => $order->status, // Garder le statut DB pour référence
                'orderType' => 'delivery', // Par défaut
                'deliveryTime' => null,
                'location' => $order->delivery_address ?? 'Non spécifiée',
                'comment' => $order->comment ?? '',
                'pointsEarned' => floor($order->total_amount / 1000),
                'createdAt' => $order->created_at->toISOString(),
                'completedAt' => $order->delivered_at ? $order->delivered_at->toISOString() : null
            ];
        });

        return response()->json($formattedOrders);
    }

    // 🔸 4. Modifier le statut d’une commande
    public function updateStatus($id, Request $request)
    {
        // code ici

    $request->validate([
        'status' => 'required|in:en préparation,livré,annulé',
    ]);

    $order = Order::findOrFail($id);
    $update = ['status' => $request->status];
    if ($request->status === 'livré') {
        $update['delivered_at'] = now();
    }
    $order->update($update);

    // Déclencher l'événement de mise à jour du statut (ne pas faire échouer la mise à jour si le broadcasting échoue)
    try {
        event(new OrderStatusUpdated($order));
    } catch (\Exception $e) {
        \Log::warning('Erreur broadcasting OrderStatusUpdated:', ['error' => $e->getMessage()]);
    }

    return response()->json(['message' => 'Statut mis à jour']);
    }

    // 🔸 5. Laisser un avis/commentaire sur une commande livrée
    public function leaveFeedback($id, Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $order = Order::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if ($order->status !== 'livré') {
            return response()->json(['message' => 'La commande doit être livrée pour laisser un avis'], 422);
        }

        $order->rating = (int) $request->rating;
        $order->comment = $request->comment;
        $order->save();

        return response()->json(['message' => 'Avis enregistré']);
    }
    public function store(Request $request, OrderService $orderService)
{
    try {
        $order = $orderService->createOrderFromPayment([
            'user_id' => auth()->id(),
            'total' => $request->total,
            'items' => $request->items,
            'transaction_id' => $request->transaction_id, // envoyé par Cinetpay après paiement
        ]);

        return response()->json($order, 201);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 400);
    }
}
}
