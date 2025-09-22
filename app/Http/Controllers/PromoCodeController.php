<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Referral;
use App\Models\Orders;

class PromoCodeController extends Controller
{
  public function check(Request $request)
  {
    $request->validate([
      'promo_code' => 'required|string|max:255',
      'order_id' => 'required|string|max:255', // make sure order_id is passed
    ]);

    $promo = Referral::where('referral_code', $request->promo_code)->first();

    if ($promo && $promo->status == 'active') {
      if ($promo->is_one_time === 'yes' && $promo->used_times >= 1) {
        return response()->json([
          'success' => false,
          'message' => 'This promo code has already been used.'
        ]);
      }

      // Set referral code in the related order
      $order = Orders::where('id', $request->order_id)->first();

      if ($order) {
        $order->used_referral_code = $promo->referral_code;
        $order->save();
      }

      return response()->json([
        'success' => true,
        'discount_value' => $promo->buyer_rate, // Assuming this is a field
        'message' => 'Promo code applied successfully!'
      ]);
    }

    return response()->json([
      'success' => false,
      'message' => 'Invalid promo code.'
    ]);
  }
}
