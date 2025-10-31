<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\MenuItem;
use App\Models\Promotion;
use App\Models\GameHistory;
use App\Models\Complaint;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    /**
     * Récupérer les statistiques générales du dashboard
     */
    public function getDashboardStats()
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // Revenus du mois actuel
        $currentMonthRevenue = Order::where('created_at', '>=', $currentMonth)
            ->where('payment_status', 'success')
            ->sum('total_amount');

        // Revenus du mois dernier
        $lastMonthRevenue = Order::whereBetween('created_at', [$lastMonth, $currentMonth])
            ->where('payment_status', 'success')
            ->sum('total_amount');

        // Commandes du mois
        $currentMonthOrders = Order::where('created_at', '>=', $currentMonth)->count();
        $lastMonthOrders = Order::whereBetween('created_at', [$lastMonth, $currentMonth])->count();

        // Nouveaux clients du mois
        $newClientsThisMonth = User::where('created_at', '>=', $currentMonth)
            ->where('role', 'student')
            ->count();

        // Points utilisés ce mois
        $pointsUsedThisMonth = GameHistory::where('created_at', '>=', $currentMonth)
            ->where('net_points', '<', 0)
            ->sum(DB::raw('ABS(net_points)'));

        // Top clients du mois (triés par nombre de commandes)
        $topClients = Order::where('created_at', '>=', $currentMonth)
            ->where('payment_status', 'success')
            ->where('hidden_from_user', false) // Exclure les commandes masquées
            ->select('user_id', DB::raw('SUM(total_amount) as total_spent'), DB::raw('COUNT(*) as total_orders'))
            ->with('user:id,name,email')
            ->groupBy('user_id')
            ->orderBy('total_orders', 'desc') // Trier par nombre de commandes (ordre décroissant)
            ->limit(5)
            ->get()
            ->map(function ($client) {
                // Générer les initiales pour l'avatar
                $nameParts = explode(' ', $client->user->name ?? 'Utilisateur');
                $avatar = '';
                if (count($nameParts) >= 2) {
                    $avatar = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                } else {
                    $avatar = strtoupper(substr($client->user->name ?? 'U', 0, 2));
                }

                return [
                    'id' => $client->user_id,
                    'name' => $client->user->name ?? 'Utilisateur supprimé',
                    'email' => $client->user->email ?? 'N/A',
                    'total_orders' => $client->total_orders,
                    'total_spent' => (float) $client->total_spent,
                    'avatar' => $avatar,
                ];
            });

        // Commandes récentes
        $recentOrders = Order::with(['user:id,name,email', 'items.menuItem'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Statistiques des employés
        $employees = User::where('role', 'employee')->get();
        $employeeStats = $employees->map(function ($employee) use ($currentMonth) {
            $ordersHandled = Order::where('created_at', '>=', $currentMonth)
                ->where('status', 'completed')
                ->count(); // On peut ajouter un champ employee_id plus tard

            return [
                'id' => $employee->id,
                'name' => $employee->name,
                'email' => $employee->email,
                'orders_handled' => $ordersHandled,
                'created_at' => $employee->created_at
            ];
        });

        // Promotions actives
        $activePromotions = Promotion::where('is_active', true)
            ->where('date_debut', '<=', now())
            ->where('date_fin', '>=', now())
            ->get();

        // Évolution des ventes (7 derniers jours)
        $salesEvolution = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $sales = Order::whereDate('created_at', $date)
                ->where('payment_status', 'success')
                ->sum('total_amount');
            $salesEvolution[] = [
                'date' => $date->format('Y-m-d'),
                'sales' => $sales
            ];
        }

        return response()->json([
            'success' => true,
            'stats' => [
                'revenue' => [
                    'current_month' => $currentMonthRevenue,
                    'last_month' => $lastMonthRevenue,
                    'growth' => $lastMonthRevenue > 0 ?
                        round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 2) : 0
                ],
                'orders' => [
                    'current_month' => $currentMonthOrders,
                    'last_month' => $lastMonthOrders,
                    'growth' => $lastMonthOrders > 0 ?
                        round((($currentMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100, 2) : 0
                ],
                'new_clients' => $newClientsThisMonth,
                'points_used' => $pointsUsedThisMonth,
                'top_clients' => $topClients,
                'recent_orders' => $recentOrders,
                'employees' => $employeeStats,
                'active_promotions' => $activePromotions,
                'sales_evolution' => $salesEvolution
            ]
        ]);
    }

    /**
     * Récupérer les meilleurs clients avec filtres (jour, semaine, mois)
     */
    public function getTopClients(Request $request)
    {
        $period = $request->input('period', 'month'); // day, week, month

        // Déterminer la date de début selon la période
        switch ($period) {
            case 'day':
                $startDate = Carbon::now()->startOfDay();
                break;
            case 'week':
                $startDate = Carbon::now()->startOfWeek();
                break;
            case 'month':
            default:
                $startDate = Carbon::now()->startOfMonth();
                break;
        }

        // Récupérer les meilleurs clients basés sur le nombre de commandes (ordre décroissant)
        $topClients = Order::where('created_at', '>=', $startDate)
            ->where('payment_status', 'success')
            ->where('hidden_from_user', false) // Exclure les commandes masquées
            ->select('user_id', DB::raw('SUM(total_amount) as total_spent'), DB::raw('COUNT(*) as total_orders'))
            ->with(['user:id,name,email'])
            ->groupBy('user_id')
            ->orderBy('total_orders', 'desc') // Trier par nombre de commandes (ordre décroissant)
            ->limit(10) // Top 10
            ->get()
            ->map(function ($client) use ($period) {
                // Générer les initiales pour l'avatar
                $nameParts = explode(' ', $client->user->name ?? 'Utilisateur');
                $avatar = '';
                if (count($nameParts) >= 2) {
                    $avatar = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                } else {
                    $avatar = strtoupper(substr($client->user->name ?? 'U', 0, 2));
                }

                return [
                    'id' => $client->user_id,
                    'name' => $client->user->name ?? 'Utilisateur supprimé',
                    'email' => $client->user->email ?? 'N/A',
                    'total_orders' => $client->total_orders,
                    'total_spent' => (float) $client->total_spent,
                    'avatar' => $avatar,
                ];
            });

        return response()->json([
            'success' => true,
            'top_clients' => $topClients,
            'period' => $period,
            'period_label' => $period === 'day' ? 'Aujourd\'hui' : ($period === 'week' ? 'Cette semaine' : 'Ce mois'),
            'count' => $topClients->count()
        ]);
    }

    /**
     * Récupérer les commandes récentes avec détails des plats
     */
    public function getRecentOrders()
    {
        $orders = Order::with(['user:id,name,email', 'items.menuItem:id,name,price,category'])
            ->orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'user' => [
                        'id' => $order->user->id ?? null,
                        'name' => $order->user->name ?? 'Utilisateur supprimé',
                        'email' => $order->user->email ?? 'N/A'
                    ],
                    'items' => $order->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'menu_item_id' => $item->menu_item_id,
                            'name' => $item->menuItem->name ?? 'Plat supprimé',
                            'category' => $item->menuItem->category ?? 'N/A',
                            'quantity' => $item->quantity,
                            'price' => $item->price,
                            'subtotal' => $item->price * $item->quantity
                        ];
                    }),
                    'total_amount' => $order->total_amount,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status,
                    'loyalty_points_used' => $order->loyalty_points_used,
                    'points_discount' => $order->points_discount,
                    'created_at' => $order->created_at->toISOString(),
                    'created_at_formatted' => $order->created_at->format('d/m/Y H:i')
                ];
            });

        return response()->json([
            'success' => true,
            'orders' => $orders
        ]);
    }

    /**
     * Récupérer les nouveaux clients avec leurs noms
     */
    public function getNewClients()
    {
        $currentMonth = Carbon::now()->startOfMonth();

        $newClients = User::where('created_at', '>=', $currentMonth)
            ->where('role', 'student')
            ->orderBy('created_at', 'desc')
            ->select('id', 'name', 'email', 'created_at', 'loyalty_points')
            ->get()
            ->map(function ($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'loyalty_points' => $user->loyalty_points ?? 0,
                    'created_at' => $user->created_at->toISOString(),
                    'created_at_formatted' => $user->created_at->format('d/m/Y H:i'),
                    'days_since_registration' => $user->created_at->diffInDays(now())
                ];
            });

        return response()->json([
            'success' => true,
            'new_clients' => $newClients,
            'count' => $newClients->count(),
            'period' => 'Ce mois'
        ]);
    }

    /**
     * Récupérer les utilisations de points de fidélité
     */
    public function getLoyaltyPointsUsage()
    {
        $currentMonth = Carbon::now()->startOfMonth();

        // Points utilisés dans les commandes
        $orderPointsUsage = Order::where('created_at', '>=', $currentMonth)
            ->whereNotNull('loyalty_points_used')
            ->where('loyalty_points_used', '>', 0)
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($order) {
                return [
                    'type' => 'order',
                    'id' => $order->id,
                    'user' => [
                        'id' => $order->user->id ?? null,
                        'name' => $order->user->name ?? 'Utilisateur supprimé',
                        'email' => $order->user->email ?? 'N/A'
                    ],
                    'points_used' => $order->loyalty_points_used,
                    'points_discount' => $order->points_discount,
                    'order_id' => $order->id,
                    'order_total' => $order->total_amount,
                    'created_at' => $order->created_at->toISOString(),
                    'created_at_formatted' => $order->created_at->format('d/m/Y H:i')
                ];
            });

        // Points utilisés dans les jeux (coût des jeux)
        $gamePointsUsage = GameHistory::where('created_at', '>=', $currentMonth)
            ->where('cost', '>', 0)
            ->with('user:id,name,email')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($game) {
                return [
                    'type' => 'game',
                    'id' => $game->id,
                    'user' => [
                        'id' => $game->user->id ?? null,
                        'name' => $game->user->name ?? 'Utilisateur supprimé',
                        'email' => $game->user->email ?? 'N/A'
                    ],
                    'points_used' => $game->cost,
                    'game_type' => $game->game_type,
                    'points_won' => $game->points_won ?? 0,
                    'net_points' => $game->net_points ?? 0,
                    'created_at' => $game->created_at->toISOString(),
                    'created_at_formatted' => $game->created_at->format('d/m/Y H:i')
                ];
            });

        // Combiner et trier par date
        $allUsage = $orderPointsUsage->concat($gamePointsUsage)
            ->sortByDesc('created_at')
            ->values();

        return response()->json([
            'success' => true,
            'usage' => $allUsage,
            'total_points_used_orders' => $orderPointsUsage->sum('points_used'),
            'total_points_used_games' => $gamePointsUsage->sum('points_used'),
            'total_points_used' => $allUsage->sum('points_used'),
            'count' => $allUsage->count(),
            'period' => 'Ce mois'
        ]);
    }

    // Placeholder pour les autres méthodes référencées dans les routes
    public function getEmployees() {
        return response()->json(['success' => true, 'employees' => []]);
    }

    public function createEmployee(Request $request) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function deleteEmployee($id) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function getMenuItems() {
        try {
            $menuItems = MenuItem::orderBy('category')
                ->orderBy('name')
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'name' => $item->name,
                        'description' => $item->description,
                        'price' => (float) $item->price,
                        'category' => $item->category,
                        'image' => $item->image,
                        'is_available' => $item->is_available ?? true,
                        'is_daily_special' => $item->is_daily_special ?? false,
                        'created_at' => $item->created_at,
                        'updated_at' => $item->updated_at,
                    ];
                });

            return response()->json([
                'success' => true,
                'menu_items' => $menuItems,
                'menuItems' => $menuItems, // Alias pour compatibilité
                'count' => $menuItems->count()
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur getMenuItems:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération du menu',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function createMenuItem(Request $request) {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'price' => 'required|numeric|min:0',
                'category' => 'required|string|max:255',
                'image' => 'nullable|string',
                'image_url' => 'nullable|string',
                'is_available' => 'boolean',
                'is_daily_special' => 'boolean',
            ]);

            // Utiliser image_url si fourni, sinon image
            if (isset($validated['image_url'])) {
                $validated['image'] = $validated['image_url'];
                unset($validated['image_url']);
            }

            // Valeurs par défaut
            if (!isset($validated['is_available'])) {
                $validated['is_available'] = true;
            }
            if (!isset($validated['is_daily_special'])) {
                $validated['is_daily_special'] = false;
            }

            $menuItem = MenuItem::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Plat créé avec succès',
                'menu_item' => [
                    'id' => $menuItem->id,
                    'name' => $menuItem->name,
                    'description' => $menuItem->description,
                    'price' => (float) $menuItem->price,
                    'category' => $menuItem->category,
                    'image' => $menuItem->image,
                    'is_available' => $menuItem->is_available ?? true,
                    'is_daily_special' => $menuItem->is_daily_special ?? false,
                ]
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur createMenuItem:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la création du plat',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateMenuItem(Request $request, $id) {
        try {
            $menuItem = MenuItem::findOrFail($id);

            $validated = $request->validate([
                'name' => 'sometimes|string|max:255',
                'description' => 'nullable|string',
                'price' => 'sometimes|numeric|min:0',
                'category' => 'sometimes|string|max:255',
                'image' => 'nullable|string',
                'image_url' => 'nullable|string',
                'is_available' => 'sometimes|boolean',
                'is_daily_special' => 'sometimes|boolean',
            ]);

            // Utiliser image_url si fourni, sinon image
            if (isset($validated['image_url'])) {
                $validated['image'] = $validated['image_url'];
                unset($validated['image_url']);
            }

            $menuItem->update($validated);
            $menuItem->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Plat mis à jour avec succès',
                'menu_item' => [
                    'id' => $menuItem->id,
                    'name' => $menuItem->name,
                    'description' => $menuItem->description,
                    'price' => (float) $menuItem->price,
                    'category' => $menuItem->category,
                    'image' => $menuItem->image,
                    'is_available' => $menuItem->is_available ?? true,
                    'is_daily_special' => $menuItem->is_daily_special ?? false,
                ]
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Plat non trouvé'
            ], 404);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur updateMenuItem:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du plat',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteMenuItem($id) {
        try {
            $menuItem = MenuItem::findOrFail($id);
            $menuItemName = $menuItem->name;
            $menuItem->delete();

            return response()->json([
                'success' => true,
                'message' => "Plat '{$menuItemName}' supprimé avec succès"
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Plat non trouvé'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Erreur deleteMenuItem:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la suppression du plat',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getPromotions() {
        return response()->json(['success' => true, 'promotions' => []]);
    }

    public function createPromotion(Request $request) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function updatePromotion(Request $request, $id) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function deletePromotion($id) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function getOrders() {
        return response()->json(['success' => true, 'orders' => []]);
    }

    public function updateOrderStatus(Request $request, $id) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function getComplaints() {
        return response()->json(['success' => true, 'complaints' => []]);
    }

    public function resolveComplaint(Request $request, $id) {
        return response()->json(['success' => false, 'message' => 'Non implémenté']);
    }

    public function getWeeklyStats() {
        return response()->json(['success' => true, 'stats' => []]);
    }

    public function updateMenuItemStatus(Request $request, $id) {
        try {
            $menuItem = MenuItem::findOrFail($id);

            $validated = $request->validate([
                'is_available' => 'sometimes|boolean',
                'is_daily_special' => 'sometimes|boolean',
            ]);

            $menuItem->update($validated);
            $menuItem->refresh();

            return response()->json([
                'success' => true,
                'message' => 'Statut du plat mis à jour avec succès',
                'menu_item' => [
                    'id' => $menuItem->id,
                    'name' => $menuItem->name,
                    'is_available' => $menuItem->is_available ?? true,
                    'is_daily_special' => $menuItem->is_daily_special ?? false,
                ]
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Plat non trouvé'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Erreur updateMenuItemStatus:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour du statut',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les paramètres de l'application
     */
    public function getSettings() {
        try {
            // Récupérer tous les paramètres depuis la base de données
            $settings = Setting::getAll();

            // Valeurs par défaut si certains paramètres n'existent pas
            $defaultSettings = [
                'opening_time' => '08:00',
                'closing_time' => '20:00',
                'points_per_1000f' => 1,
                'points_for_1000f_discount' => 15,
                'referral_bonus_points' => 20,
            ];

            // Fusionner avec les valeurs par défaut
            $allSettings = array_merge($defaultSettings, $settings);

            return response()->json([
                'success' => true,
                'settings' => $allSettings
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur getSettings:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la récupération des paramètres',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Récupérer les horaires d'ouverture (endpoint public)
     */
    public function getOpeningHours() {
        try {
            $openingTime = Setting::getValue('opening_time', '08:00');
            $closingTime = Setting::getValue('closing_time', '20:00');

            // Extraire l'heure du format HH:MM
            $openingHour = (int)explode(':', $openingTime)[0];
            $closingHour = (int)explode(':', $closingTime)[0];

            return response()->json([
                'success' => true,
                'opening_time' => $openingTime,
                'closing_time' => $closingTime,
                'opening_hour' => $openingHour,
                'closing_hour' => $closingHour,
                'display' => "Ouvert {$openingHour}h - {$closingHour}h"
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur getOpeningHours:', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'opening_time' => '08:00',
                'closing_time' => '20:00',
                'opening_hour' => 8,
                'closing_hour' => 20,
                'display' => 'Ouvert 8h - 20h'
            ]);
        }
    }

    /**
     * Mettre à jour les paramètres de l'application
     */
    public function updateSettings(Request $request) {
        try {
            $validated = $request->validate([
                'opening_time' => 'required|date_format:H:i',
                'closing_time' => 'required|date_format:H:i',
                'points_per_1000f' => 'required|integer|min:0',
                'points_for_1000f_discount' => 'required|integer|min:0',
                'referral_bonus_points' => 'required|integer|min:0',
            ]);

            Log::info('Mise à jour des paramètres:', $validated);

            // Sauvegarder dans la base de données
            try {
                Setting::setValue('opening_time', $validated['opening_time'], 'time');
                Setting::setValue('closing_time', $validated['closing_time'], 'time');
                Setting::setValue('points_per_1000f', $validated['points_per_1000f'], 'integer');
                Setting::setValue('points_for_1000f_discount', $validated['points_for_1000f_discount'], 'integer');
                Setting::setValue('referral_bonus_points', $validated['referral_bonus_points'], 'integer');
            } catch (\Exception $e) {
                Log::error('Erreur lors de la sauvegarde des paramètres:', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }

            return response()->json([
                'success' => true,
                'message' => 'Paramètres enregistrés avec succès',
                'settings' => $validated
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Erreur de validation des paramètres:', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur de validation',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erreur updateSettings:', [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors de la mise à jour des paramètres',
                'error' => $e->getMessage(),
                'details' => config('app.debug') ? [
                    'file' => $e->getFile(),
                    'line' => $e->getLine(),
                ] : null
            ], 500);
        }
    }
}
