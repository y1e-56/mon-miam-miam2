<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class LoyaltyController extends Controller
{
    public function points(Request $request)
    {
        $user = $request->user();
        return response()->json(['loyalty_points' => $user->loyalty_points ?? 0]);
    }

    public function history(Request $request)
    {
        // Placeholder: requires a dedicated points transactions table to be fully implemented
        // For now return referrals and orders that yielded points
        $user = $request->user();
        $referrals = $user->referralsSent()->get();
        $orders = $user->orders()->get();
        return response()->json(['referrals' => $referrals, 'orders' => $orders]);
    }
}
