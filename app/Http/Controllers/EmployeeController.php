<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\MenuItem;
use App\Models\Complaint;
use App\Models\EmployeeDailyRevenue;
use App\Events\OrderStatusUpdated;
use App\Events\ComplaintStatusUpdated;
use App\Events\MenuItemStatusUpdated;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Validation des commandes après service
     */
    public function validateOrders(Request $request)
    {
        $status = $request->query('status', 'en préparation');

        $orders = Order::with(['user', 'items.menuItem'])
            ->where('status', $status)
            ->orderBy('created_at', 'asc')
            ->get();

        // Mapper les statuts pour l'affichage
        // "livré" en DB → "prêt" pour l'affichage
        // "annulé" en DB → "stock épuisé" pour l'affichage
        $statusMapping = [
            'livré' => 'prêt',
            'annulé' => 'stock épuisé',
            'en préparation' => 'en préparation'
        ];

        $formattedOrders = $orders->map(function ($order) use ($statusMapping) {
            $displayStatus = $statusMapping[$order->status] ?? $order->status;

            return [
                'id' => $order->id,
                'user_id' => $order->user_id,
                'user' => $order->user ? [
                    'id' => $order->user->id,
                    'name' => $order->user->name,
                    'email' => $order->user->email
                ] : null,
                'items' => $order->items->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'menu_item_id' => $item->menu_item_id,
                        'quantity' => $item->quantity,
                        'price' => $item->price,
                        'menuItem' => $item->menuItem ? [
                            'id' => $item->menuItem->id,
                            'name' => $item->menuItem->name
                        ] : null
                    ];
                }),
                'total_amount' => $order->total_amount,
                'total' => $order->total_amount,
                'status' => $displayStatus, // Statut mappé pour l'affichage
                'db_status' => $order->status, // Statut en base de données
                'delivery_address' => $order->delivery_address,
                'location' => $order->delivery_address,
                'created_at' => $order->created_at->toISOString(),
                'createdAt' => $order->created_at->toISOString(),
                'delivered_at' => $order->delivered_at ? $order->delivered_at->toISOString() : null
            ];
        });

        return response()->json($formattedOrders);
    }

    /**
     * Mettre à jour le statut d'une commande
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:en préparation,livré,annulé,prêt,stock épuisé'
        ]);

        $order = Order::findOrFail($id);

        $requestedStatus = $request->status;

        // Mapping des statuts pour la base de données
        $statusMapping = [
            'prêt' => 'livré', // "prêt" est stocké comme "livré" en DB
            'stock épuisé' => 'annulé' // "stock épuisé" est stocké comme "annulé" en DB
        ];

        $dbStatus = $statusMapping[$requestedStatus] ?? $requestedStatus;

        $updateData = ['status' => $dbStatus];

        // Si le statut est "prêt" ou "livré", marquer comme livré
        $isOrderValidated = false;
        if (in_array($dbStatus, ['livré'])) {
            $updateData['delivered_at'] = now();

            // Si la commande n'était pas déjà validée, enregistrer le CA pour l'employé
            if ($order->status !== 'livré' && $order->status !== 'prêt') {
                $isOrderValidated = true;
            }
        }

        $order->update($updateData);

        // Si l'employé vient de valider la commande (statut passé à "livré"), enregistrer le CA
        if ($isOrderValidated && in_array($dbStatus, ['livré'])) {
            $employee = auth()->user();
            $orderAmount = $order->total_amount ?? 0;

            // Enregistrer le chiffre d'affaires journalier pour cet employé
            $revenueRecord = EmployeeDailyRevenue::incrementRevenue(
                $employee->id,
                $orderAmount,
                now()->format('Y-m-d')
            );

            \Log::info("CA enregistré pour employé {$employee->id}: {$orderAmount} FCFA pour commande #{$order->id}");
        }

        // Recharger l'order pour avoir les données à jour
        $order->refresh();

        // Toujours émettre l'événement de mise à jour de statut (même si pas de CA enregistré) (ne pas faire échouer si le broadcasting échoue)
        try {
            event(new OrderStatusUpdated($order, auth()->id()));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting OrderStatusUpdated:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => 'Statut de la commande mis à jour',
            'order' => $order,
            'status' => $requestedStatus, // Retourner le statut demandé (prêt/stock épuisé)
            'db_status' => $dbStatus, // Statut en base de données pour référence
            'revenue_recorded' => $isOrderValidated, // Indique si le CA a été enregistré
            'revenue_amount' => $isOrderValidated ? ($order->total_amount ?? 0) : null // Montant enregistré pour le CA
        ]);
    }

    /**
     * Mise à jour de la disponibilité des plats (sold out/available)
     */
    public function updateMenuItemAvailability(Request $request, $id)
    {
        $request->validate([
            'is_available' => 'required|boolean'
        ]);

        $menuItem = MenuItem::findOrFail($id);
        $menuItem->update(['is_available' => $request->is_available]);

        // Recharger le menu item pour avoir toutes les données à jour
        $menuItem->refresh();

        // Émettre un événement WebSocket pour mise à jour en temps réel
        // Émettre l'événement de mise à jour du menu (ne pas faire échouer si le broadcasting échoue)
        try {
            event(new MenuItemStatusUpdated($menuItem));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting MenuItemStatusUpdated:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => $request->is_available ? 'Plat remis en service' : 'Plat marqué comme épuisé',
            'menu_item' => $menuItem
        ]);
    }

    /**
     * Mise à jour du plat du jour
     */
    public function updateDailySpecial(Request $request, $id)
    {
        $request->validate([
            'is_daily_special' => 'required|boolean'
        ]);

        // D'abord, retirer le statut "plat du jour" de tous les autres plats
        if ($request->is_daily_special) {
            MenuItem::where('is_daily_special', true)->update(['is_daily_special' => false]);
        }

        $menuItem = MenuItem::findOrFail($id);
        $menuItem->update(['is_daily_special' => $request->is_daily_special]);

        // Recharger le menu item pour avoir toutes les données à jour
        $menuItem->refresh();

        // Émettre un événement WebSocket pour mise à jour en temps réel
        // Émettre l'événement de mise à jour du menu (ne pas faire échouer si le broadcasting échoue)
        try {
            event(new MenuItemStatusUpdated($menuItem));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting MenuItemStatusUpdated:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => $request->is_daily_special ? 'Plat défini comme plat du jour' : 'Plat retiré du plat du jour',
            'menu_item' => $menuItem
        ]);
    }

    /**
     * Gestion des réclamations - Liste des réclamations à traiter
     */
    public function handleComplaints(Request $request)
    {
        $status = $request->query('status', 'en attente');

        $complaints = Complaint::with(['user', 'order'])
            ->where('status', $status)
            ->orderBy('complaint_date', 'asc')
            ->get();

        return response()->json($complaints);
    }

    /**
     * Répondre à une réclamation
     */
    public function respondToComplaint(Request $request, $id)
    {
        $request->validate([
            'response' => 'required|string',
            'status' => 'required|in:en attente,traitée,rejetée'
        ]);

        $complaint = Complaint::findOrFail($id);

        $complaint->update([
            'response' => $request->response,
            'status' => $request->status
        ]);

        // Émettre un événement WebSocket pour mise à jour en temps réel
        // Émettre l'événement de mise à jour de la réclamation (ne pas faire échouer si le broadcasting échoue)
        try {
            event(new ComplaintStatusUpdated($complaint));
        } catch (\Exception $e) {
            \Log::warning('Erreur broadcasting ComplaintStatusUpdated:', ['error' => $e->getMessage()]);
        }

        return response()->json([
            'message' => 'Réponse enregistrée avec succès',
            'complaint' => $complaint
        ]);
    }

    /**
     * Statistiques hebdomadaires pour les employés
     */
    public function weeklyStats()
    {
        $weekStart = Carbon::now()->startOfWeek();
        $weekEnd = Carbon::now()->endOfWeek();

        $orders = Order::whereBetween('created_at', [$weekStart, $weekEnd]);
        $complaints = Complaint::whereBetween('complaint_date', [$weekStart, $weekEnd]);

        // Calculer le nombre total de plats vendus (somme des quantités de tous les OrderItems)
        $totalItemsSold = \App\Models\OrderItem::join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$weekStart, $weekEnd])
            ->sum('order_items.quantity');

        $stats = [
            'week_period' => [
                'start' => $weekStart->toISOString(),
                'end' => $weekEnd->toISOString()
            ],
            'orders' => [
                'total' => $orders->count(),
                'revenue' => $orders->where('payment_status', 'success')->sum('total_amount'),
                'by_status' => $orders->selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
            ],
            'complaints' => [
                'total' => $complaints->count(),
                'resolved' => $complaints->where('status', 'traitée')->count(),
                'pending' => $complaints->where('status', 'en attente')->count()
            ],
            'menu_items' => [
                'total' => MenuItem::count(),
                'available' => MenuItem::where('is_available', true)->count(),
                'unavailable' => MenuItem::where('is_available', false)->count(),
                'sold' => $totalItemsSold, // Nombre total de plats vendus cette semaine
                'daily_special' => MenuItem::where('is_daily_special', true)->first()
            ]
        ];

        return response()->json($stats);
    }

    /**
     * Liste des plats avec leur statut de disponibilité
     */
    public function menuItemsStatus()
    {
        $menuItems = MenuItem::select('id', 'name', 'price', 'category', 'is_available', 'is_daily_special')
            ->orderBy('category')
            ->orderBy('name')
            ->get();

        return response()->json($menuItems);
    }

    /**
     * Obtenir l'historique du chiffre d'affaires journalier de l'employé
     */
    public function getDailyRevenueHistory(Request $request)
    {
        $employee = auth()->user();
        $days = $request->input('days', 30); // Par défaut, 30 derniers jours

        // Récupérer l'historique des CA journaliers
        $revenues = EmployeeDailyRevenue::where('employee_id', $employee->id)
            ->where('revenue_date', '>=', now()->subDays($days)->format('Y-m-d'))
            ->orderBy('revenue_date', 'desc')
            ->get();

        // Calculer les statistiques
        $totalRevenue = $revenues->sum('revenue');
        $totalOrders = $revenues->sum('orders_count');

        // CA du jour actuel
        $todayRevenue = EmployeeDailyRevenue::where('employee_id', $employee->id)
            ->whereDate('revenue_date', now()->format('Y-m-d'))
            ->first();

        // CA d'hier pour comparaison
        $yesterdayRevenue = EmployeeDailyRevenue::where('employee_id', $employee->id)
            ->whereDate('revenue_date', now()->subDay()->format('Y-m-d'))
            ->first();

        // Calcul de la variation (hausse/baisse)
        $todayAmount = $todayRevenue ? (float)$todayRevenue->revenue : 0;
        $yesterdayAmount = $yesterdayRevenue ? (float)$yesterdayRevenue->revenue : 0;

        $variation = 0;
        $variationPercent = 0;
        if ($yesterdayAmount > 0) {
            $variation = $todayAmount - $yesterdayAmount;
            $variationPercent = round(($variation / $yesterdayAmount) * 100, 2);
        } elseif ($todayAmount > 0) {
            $variation = $todayAmount;
            $variationPercent = 100; // Hausse de 100% si hier = 0 et aujourd'hui > 0
        }

        // Moyenne journalière sur la période
        $averageDaily = $revenues->count() > 0 ? round($totalRevenue / $revenues->count(), 2) : 0;

        // Préparer les données pour le graphique (7 derniers jours pour l'affichage)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->format('Y-m-d');
            $dayRevenue = $revenues->firstWhere('revenue_date', $date);
            $chartData[] = [
                'date' => $date,
                'revenue' => $dayRevenue ? (float)$dayRevenue->revenue : 0,
                'orders_count' => $dayRevenue ? $dayRevenue->orders_count : 0
            ];
        }

        return response()->json([
            'success' => true,
            'today' => [
                'revenue' => $todayAmount,
                'orders_count' => $todayRevenue ? $todayRevenue->orders_count : 0,
                'date' => now()->format('Y-m-d')
            ],
            'yesterday' => [
                'revenue' => $yesterdayAmount,
                'orders_count' => $yesterdayRevenue ? $yesterdayRevenue->orders_count : 0,
                'date' => now()->subDay()->format('Y-m-d')
            ],
            'variation' => [
                'amount' => $variation,
                'percent' => $variationPercent,
                'trend' => $variation > 0 ? 'up' : ($variation < 0 ? 'down' : 'stable')
            ],
            'period_stats' => [
                'total_revenue' => (float)$totalRevenue,
                'total_orders' => $totalOrders,
                'average_daily' => $averageDaily,
                'days_count' => $revenues->count(),
                'period_days' => $days
            ],
            'history' => $revenues->map(function ($revenue) {
                return [
                    'date' => $revenue->revenue_date->format('Y-m-d'),
                    'revenue' => (float)$revenue->revenue,
                    'orders_count' => $revenue->orders_count,
                    'formatted_date' => $revenue->revenue_date->format('d/m/Y')
                ];
            }),
            'chart_data' => $chartData // 7 derniers jours pour graphique
        ]);
    }
}
