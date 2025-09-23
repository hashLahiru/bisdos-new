<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PayhereController extends Controller
{
  public function generatePaymentData(Request $request)
  {
    $merchant_id = config('services.payhere.merchant_id');
    $merchant_secret = config('services.payhere.merchant_secret');

    $order_id = $request->input('order_id');
    $amount = number_format($request->input('amount'), 2, '.', '');
    $currency = 'LKR';

    $hash = strtoupper(
      md5($merchant_id . $order_id . $amount . $currency . strtoupper(md5($merchant_secret)))
    );

    return response()->json([
      'merchant_id' => $merchant_id,
      'hash' => $hash,
    ]);
  }
}
