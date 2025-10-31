<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Complaint;
use App\Models\Notification;
use App\Events\OrderStatusUpdated;
use App\Events\NewOrderCreated;
use App\Events\PaymentStatusUpdated;

class NotificationController extends Controller
{
    /**
     * Envoyer une notification personnalisée
     */
    public function sendNotification(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'type' => 'required|in:order_update,payment_update,custom',
            'title' => 'required|string',
            'message' => 'required|string',
            'data' => 'nullable|array'
        ]);

        $user = User::findOrFail($request->user_id);

        // Ici, vous pourriez intégrer avec un service de notifications push
        // comme Firebase, OneSignal, etc.

        return response()->json([
            'message' => 'Notification envoyée',
            'user' => $user->name,
            'type' => $request->type
        ]);
    }

    /**
     * Obtenir les notifications non lues d'un utilisateur
     */
    public function getUnreadNotifications(Request $request)
    {
        $user = $request->user();

        $notifications = Notification::where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $notifications->whereNull('read_at')->count()
        ]);
    }

    /**
     * Marquer une notification comme lue
     */
    public function markAsRead(Request $request, $id)
    {
        $notification = Notification::where('id', $id)
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json([
            'message' => 'Notification marquée comme lue',
            'notification_id' => $id
        ]);
    }

    /**
     * Marquer toutes les notifications comme lues
     */
    public function markAllAsRead(Request $request)
    {
        $user = $request->user();

        Notification::where('user_id', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json([
            'message' => 'Toutes les notifications marquées comme lues'
        ]);
    }

    /**
     * Obtenir les statistiques de notifications pour les admins
     */
    public function getNotificationStats(Request $request)
    {
        $stats = [
            'total_notifications_sent' => 0, // À implémenter avec un modèle Notification
            'unread_notifications' => 0,
            'notifications_by_type' => [
                'order_update' => 0,
                'payment_update' => 0,
                'custom' => 0
            ],
            'last_24h' => 0
        ];

        return response()->json($stats);
    }

    /**
     * Test d'envoi de notification temps réel
     */
    public function testRealtimeNotification(Request $request)
    {
        $request->validate([
            'type' => 'required|in:order,payment',
            'user_id' => 'required|exists:users,id'
        ]);

        $user = User::findOrFail($request->user_id);

        if ($request->type === 'order') {
            // Simuler une mise à jour de commande
            $order = Order::where('user_id', $user->id)->first();
            if ($order) {
                event(new OrderStatusUpdated($order, $user->id));
            }
        } elseif ($request->type === 'payment') {
            // Simuler une mise à jour de paiement
            $order = Order::where('user_id', $user->id)->first();
            if ($order && $order->payments()->exists()) {
                $payment = $order->payments()->first();
                event(new PaymentStatusUpdated($payment, $user->id));
            }
        }

        return response()->json([
            'message' => 'Notification temps réel envoyée',
            'type' => $request->type,
            'user' => $user->name
        ]);
    }
}
