<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PromotionController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\StatsController;
use App\Http\Controllers\GerantController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CookieConsentController;
use App\Http\Controllers\GameController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/menus', [MenuItemController::class, 'index']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/menus', [MenuItemController::class, 'store']);
    Route::put('/menus/{id}', [MenuItemController::class, 'update']);
    Route::delete('/menus/{id}', [MenuItemController::class, 'destroy']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/cart/add', [OrderController::class, 'addToCart']);
    Route::post('/order', [OrderController::class, 'placeOrder']);
    Route::get('/orders/user/{id}', [OrderController::class, 'userOrders']);
    Route::put('/order/{id}/status', [OrderController::class, 'updateStatus']);
    Route::get('/commandes', [OrderController::class, 'myOrders']);
    Route::post('/order/{id}/feedback', [OrderController::class, 'leaveFeedback']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/payments', [PaymentController::class, 'store']);
});

// Public webhook endpoint for payment providers (sécurisé)
Route::post('/payments/webhook', [PaymentController::class, 'webhook']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/complaints', [ComplaintController::class, 'store']);
    Route::get('/complaints/me', [ComplaintController::class, 'userComplaints']);
    Route::get('/complaints/all', [ComplaintController::class, 'getAllComplaints']);
    Route::post('/complaints/{id}/resolve', [ComplaintController::class, 'resolveComplaint']);
});
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user/points', [\App\Http\Controllers\LoyaltyController::class, 'points']);
    Route::get('/user/historique-points', [\App\Http\Controllers\LoyaltyController::class, 'history']);
});
Route::middleware(['auth:sanctum', 'role:admin'])->post('/admin/employee', [AdminController::class, 'createEmployee']);
// Routes publiques pour les promotions
Route::get('/promotions/active', [PromotionController::class, 'getActivePromotions']);
Route::get('/promotions/events', [PromotionController::class, 'getEvents']);
Route::get('/promotions/games', [PromotionController::class, 'getGames']);

// Routes authentifiées pour les promotions
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/promotions/{id}/participate', [PromotionController::class, 'participateInEvent']);
    Route::post('/promotions/use-code', [PromotionController::class, 'usePromoCode']);
});

// Routes admin pour les promotions
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::post('/promotions', [PromotionController::class, 'store']);
    Route::get('/promotions', [PromotionController::class, 'index']);
    Route::post('/promotions/assign', [PromotionController::class, 'assignToUser']);
    Route::get('/promotions/stats', [PromotionController::class, 'getStats']);
});
// Public auth routes
Route::post('/register', [RegisterController::class, 'register']);
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->middleware('auth:sanctum');
Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset']);
// Aliases for tests and backward compatibility
Route::post('/password/forgot', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail']);
// Provide a GET route used by the default ResetPassword notification to generate the reset URL
Route::post('/password/reset', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset']);
Route::get('/password/reset/{token}', function ($token) {
    return response()->json(['token' => $token]);
})->name('password.reset');

// Referral routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/referral/generate', [ReferralController::class, 'generate']);
    Route::post('/referral/use', [ReferralController::class, 'useCode']);
    Route::post('/referral/reward', [ReferralController::class, 'rewardReferrer']);
    Route::get('/referral/stats', [ReferralController::class, 'getReferralStats']);
    Route::get('/referral/list', [ReferralController::class, 'getReferrals']);
    Route::get('/stats/top-customers', [StatsController::class, 'topCustomers']);
});

// Espace Gérant - Supervision et gestion
Route::middleware(['auth:sanctum', 'role:gerant'])->group(function () {
    Route::get('/gerant/orders/supervise', [GerantController::class, 'superviseOrders']);
    Route::get('/gerant/employees', [GerantController::class, 'listEmployees']);
    Route::post('/gerant/employees', [GerantController::class, 'createEmployee']);
    Route::put('/gerant/employees/{id}/toggle-status', [GerantController::class, 'toggleEmployeeStatus']);
    Route::get('/gerant/complaints', [GerantController::class, 'manageComplaints']);
    Route::post('/gerant/complaints/{id}/respond', [GerantController::class, 'respondToComplaint']);
    Route::get('/gerant/stats', [GerantController::class, 'generalStats']);
});

// Espace Employé - Validation et mise à jour
Route::middleware(['auth:sanctum', 'role:employee'])->group(function () {
    Route::get('/employee/orders', [EmployeeController::class, 'validateOrders']);
    Route::put('/employee/orders/{id}/status', [EmployeeController::class, 'updateOrderStatus']);
    Route::put('/employee/menu-items/{id}/availability', [EmployeeController::class, 'updateMenuItemAvailability']);
    Route::put('/employee/menu-items/{id}/daily-special', [EmployeeController::class, 'updateDailySpecial']);
    Route::get('/employee/complaints', [EmployeeController::class, 'handleComplaints']);
    Route::post('/employee/complaints/{id}/respond', [EmployeeController::class, 'respondToComplaint']);
    Route::get('/employee/stats/weekly', [EmployeeController::class, 'weeklyStats']);
    Route::get('/employee/revenue/history', [EmployeeController::class, 'getDailyRevenueHistory']);
    Route::get('/employee/menu-items/status', [EmployeeController::class, 'menuItemsStatus']);
});

// Routes pour les notifications temps réel
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/notifications/unread', [NotificationController::class, 'getUnreadNotifications']);
    Route::put('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::put('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::post('/notifications/send', [NotificationController::class, 'sendNotification']);
    Route::post('/notifications/test-realtime', [NotificationController::class, 'testRealtimeNotification']);
});

// Routes admin pour les notifications
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/notifications/stats', [NotificationController::class, 'getNotificationStats']);
});

// Routes publiques pour les cookies RGPD
Route::get('/cookies/info', [CookieConsentController::class, 'getCookieInfo']);
Route::post('/cookies/consent', [CookieConsentController::class, 'storeConsent']);
Route::get('/cookies/consent', [CookieConsentController::class, 'getConsent']);
Route::put('/cookies/consent', [CookieConsentController::class, 'updateConsent']);
Route::delete('/cookies/consent', [CookieConsentController::class, 'revokeConsent']);

// Routes admin pour les statistiques de cookies
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/admin/cookies/stats', [CookieConsentController::class, 'getConsentStats']);
});

// Routes pour la gestion du profil utilisateur
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
 return $request->user();
    });
    Route::put('/user', [\App\Http\Controllers\UserController::class, 'update']);
    Route::put('/user/password', [\App\Http\Controllers\UserController::class, 'changePassword']);
});

// Routes pour les mini-jeux
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/games/spin-wheel', [GameController::class, 'playSpinWheel']);
    Route::post('/games/chef-quiz', [GameController::class, 'playChefQuiz']);
    Route::get('/games/history', [GameController::class, 'getGameHistory']);
    Route::get('/games/stats', [GameController::class, 'getGameStats']);
});

// Routes pour les statistiques utilisateur
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/user/reset-stats', [\App\Http\Controllers\UserStatsController::class, 'resetPersonalStats']);
    Route::get('/user/personal-stats', [\App\Http\Controllers\UserStatsController::class, 'getPersonalStats']);
    Route::get('/admin/user-orders/{userId}', [\App\Http\Controllers\UserStatsController::class, 'getAllUserOrders']);
});

// Routes pour le dashboard administrateur
Route::middleware(['auth:sanctum', 'role:admin,gerant'])->group(function () {
    // Statistiques générales
    Route::get('/admin/dashboard/stats', [\App\Http\Controllers\AdminDashboardController::class, 'getDashboardStats']);

    // Gestion des employés
    Route::get('/admin/employees', [\App\Http\Controllers\AdminDashboardController::class, 'getEmployees']);
    Route::post('/admin/employees', [\App\Http\Controllers\AdminDashboardController::class, 'createEmployee']);
    Route::delete('/admin/employees/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'deleteEmployee']);

    // Gestion du menu
    Route::get('/admin/menu', [\App\Http\Controllers\AdminDashboardController::class, 'getMenuItems']);
    Route::post('/admin/menu', [\App\Http\Controllers\AdminDashboardController::class, 'createMenuItem']);
    Route::put('/admin/menu/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'updateMenuItem']);
    Route::delete('/admin/menu/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'deleteMenuItem']);
    // Alias pour la compatibilité avec le frontend
    Route::delete('/admin/menu-items/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'deleteMenuItem']);

    // Gestion des promotions
    Route::get('/admin/promotions', [\App\Http\Controllers\AdminDashboardController::class, 'getPromotions']);
    Route::post('/admin/promotions', [\App\Http\Controllers\AdminDashboardController::class, 'createPromotion']);
    Route::put('/admin/promotions/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'updatePromotion']);
    Route::delete('/admin/promotions/{id}', [\App\Http\Controllers\AdminDashboardController::class, 'deletePromotion']);

    // Routes spécifiques au gérant
    Route::get('/admin/orders', [\App\Http\Controllers\AdminDashboardController::class, 'getOrders']);
    Route::put('/admin/orders/{id}/status', [\App\Http\Controllers\AdminDashboardController::class, 'updateOrderStatus']);
    Route::get('/admin/complaints', [\App\Http\Controllers\AdminDashboardController::class, 'getComplaints']);
    Route::put('/admin/complaints/{id}/resolve', [\App\Http\Controllers\AdminDashboardController::class, 'resolveComplaint']);
    Route::get('/admin/weekly-stats', [\App\Http\Controllers\AdminDashboardController::class, 'getWeeklyStats']);
    Route::put('/admin/menu-items/{id}/status', [\App\Http\Controllers\AdminDashboardController::class, 'updateMenuItemStatus']);

    // Vues détaillées en temps réel
    Route::get('/admin/recent-orders', [\App\Http\Controllers\AdminDashboardController::class, 'getRecentOrders']);
    Route::get('/admin/new-clients', [\App\Http\Controllers\AdminDashboardController::class, 'getNewClients']);
    Route::get('/admin/loyalty-points-usage', [\App\Http\Controllers\AdminDashboardController::class, 'getLoyaltyPointsUsage']);
    Route::get('/admin/top-clients', [\App\Http\Controllers\AdminDashboardController::class, 'getTopClients']);

    // Paramètres de l'application
    Route::get('/admin/settings', [\App\Http\Controllers\AdminDashboardController::class, 'getSettings']);
    Route::put('/admin/settings', [\App\Http\Controllers\AdminDashboardController::class, 'updateSettings']);
});

// Route publique pour les horaires d'ouverture
Route::get('/opening-hours', [\App\Http\Controllers\AdminDashboardController::class, 'getOpeningHours']);

