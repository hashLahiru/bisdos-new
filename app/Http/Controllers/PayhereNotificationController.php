<?php

namespace App\Http\Controllers;

use App\Models\PayhereNotification;
use App\Models\Orders;
use App\Models\Referral;
use App\Http\Controllers\Controller;

class PayhereNotificationController extends Controller
{
    public function index()
    {
        $notifications = PayhereNotification::all();
        $orders = Orders::all();
        $referrals = Referral::all();

        // // You can return it as JSON or render a view
        // return view('payhere.notifications', compact('notifications'));

        // OR for quick API-like response, just return:
        return response()->json([
            'referrals' => $referrals,
            'notifications' => $notifications,
            'orders' => $orders
        ]);
    }
}
