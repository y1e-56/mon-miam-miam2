<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;

class StatsController extends Controller
{
    public function topCustomers(Request $request)
    {
        $period = $request->query('period', 'month'); // day|week|month

        switch ($period) {
            case 'day':
                $from = Carbon::now()->startOfDay();
                break;
            case 'week':
                $from = Carbon::now()->startOfWeek();
                break;
            case 'month':
            default:
                $from = Carbon::now()->startOfMonth();
                break;
        }

        $top = Order::selectRaw('user_id, COUNT(*) as orders_count')
            ->where('created_at', '>=', $from)
            ->groupBy('user_id')
            ->orderByDesc('orders_count')
            ->limit(10)
            ->get()
            ->map(function ($row) {
                $user = User::find($row->user_id);
                return [
                    'user_id' => $row->user_id,
                    'name' => $user?->name,
                    'email' => $user?->email,
                    'orders_count' => (int) $row->orders_count,
                ];
            });

        return response()->json(['period' => $period, 'from' => $from->toISOString(), 'top' => $top]);
    }
}


