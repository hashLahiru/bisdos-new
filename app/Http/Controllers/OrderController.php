<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use App\Models\Orders;
use App\Models\PayhereNotification;
use App\Models\Referral;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;

use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
  public function submitOrderDetails(Request $request)
  {
    $validated =  $request->validate([
      'package' => 'required|string',
      'color' => 'required|string',
      'design_option' => 'nullable|string',
      'eco_design_option' => 'nullable|string',
      'package_type' => 'required|string',
      'name' => 'required|string',
      'role' => 'required|string',
      // 'company' => 'required|string', // Removed company validation
      'subtotal' => 'required|numeric',
      'total' => 'required|numeric',
      'black_card_fee' => 'required|numeric',
      'custom_design_fee' => 'required|numeric',
      'eco_design_fee' => 'required|numeric',
    ]);

    $validated['company'] = $request->input('company', null);

    if ($request->hasFile('design_file')) {
      $file = $request->file('design_file');
      $timestamp = Carbon::now()->timestamp;
      $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
      $extension = $file->getClientOriginalExtension();
      $filename = $originalName . '_' . $timestamp . '.' . $extension;

      $path = $file->storeAs('public/design_files', $filename);
      $url = Storage::url($path);

      $validated['design_file'] = $url;
    }

    $validated['is_paid'] = 'no';

    $order = Orders::create($validated);

    $prefix = 'ORD';
    $random = rand(1000, 9999);
    $customOrderId = "{$prefix}_1126_{$order->id}_{$random}";

    $order->custom_order_id = $customOrderId;
    $order->save();

    return redirect()->route('delivery-info', ['order' => $order->id]);

    // if ($request->hasFile('design_file')) {
    //   $file = $request->file('design_file');
    //   $timestamp = Carbon::now()->timestamp;
    //   $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
    //   $extension = $file->getClientOriginalExtension();
    //   $filename = $originalName . '_' . $timestamp . '.' . $extension;

    //   $path = $file->storeAs('public/design_files', $filename);
    //   $url = Storage::url($path);

    //   $validated['design_file'] = $url;
    // }

    // $validated['is_paid'] = 'no';

    // $order = Orders::create($validated);
    // return redirect()->route('delivery-info', ['order' => $order->id]);
  }

  public function updateDeliveryInfo(Request $request)
  {
    $validated = $request->validate([
      'id' => 'required|exists:orders,id',
      'del_first_name' => 'required|string|max:255',
      'del_last_name' => 'required|string|max:255',
      'del_email' => 'required|email|max:255',
      'del_mobile' => 'required|string|max:20',
      'del_city' => 'required|string|max:255',
      'del_postal_code' => 'required|string|max:20',
      'del_address_line' => 'required|string|max:255',
    ]);

    $order = Orders::findOrFail($validated['id']);

    $order->del_first_name = $validated['del_first_name'];
    $order->del_last_name = $validated['del_last_name'];
    $order->del_email = $validated['del_email'];
    $order->del_mobile = $validated['del_mobile'];
    $order->del_city = $validated['del_city'];
    $order->del_postal_code = $validated['del_postal_code'];
    $order->del_address_line = $validated['del_address_line'];
    $order->save();

    return redirect()->route('payment.info', ['order' => $order->id]);
  }

  public function updatePaymentSucceed(Request $request)
  {
    $validated = $request->validate([
      'order_id' => 'required|exists:orders,id',
    ]);

    $order_id = $validated['order_id'];

    return response()->json([
      'success' => true,
      'message' => 'Payment status updated successfully.',
    ]);
  }

  public function handlePaymentNotification(Request $request)
  {
    $rawInput = file_get_contents('php://input');
    Log::info('PayHere Raw Input:', ['input' => $rawInput]);

    $data = $request->all();
    Log::info('PayHere Notification Received:', $data);

    $logFilePath = public_path('payhere_notification_log.txt');
    $logContent = "=== PayHere Notification - " . now() . " ===\n";
    foreach ($data as $key => $value) {
      $logContent .= "$key => $value\n";
    }
    $logContent .= "==============================\n\n";
    file_put_contents($logFilePath, $logContent, FILE_APPEND);

    $requiredFields = [
      'merchant_id',
      'order_id',
      'payhere_amount',
      'payhere_currency',
      'status_code',
      'md5sig'
    ];

    foreach ($requiredFields as $field) {
      if (!isset($data[$field])) {
        Log::error("Missing required field: $field", $data);
        return response()->json(['error' => "Missing required field: $field"], 400);
      }
    }

    $merchant_secret = 'MjIzNzczMTg3OTQyNTkwNzc3NTgyMzU5NDUwOTc5MjgxNDkxNjkzMA==';
    $local_md5sig = strtoupper(md5(
      $data['merchant_id'] .
        $data['order_id'] .
        $data['payhere_amount'] .
        $data['payhere_currency'] .
        $data['status_code'] .
        strtoupper(md5($merchant_secret))
    ));

    if ($local_md5sig !== $data['md5sig']) {
      Log::error('MD5 signature mismatch', [
        'expected' => $local_md5sig,
        'received' => $data['md5sig'],
        'data' => $data
      ]);
      return response('Invalid Signature', 400);
    }

    $order = Orders::find($data['order_id']);
    if (!$order) {
      Log::error("Order not found: {$data['order_id']}", $data);
      return response('Order Not Found', 404);
    }

    switch ((int)$data['status_code']) {
      case 2:
        $order->is_paid = 'yes';
        $order->save();
        $referralCode = strtoupper(uniqid('BD'));
        if (strtolower($order->package_type) === 'premium') {
          $existingReferral = Referral::where('user_id', $order->id)->first();

          if (!$existingReferral) {
            Referral::create([
              'user_id' => $order->id,
              'referral_code' => $referralCode,
              'is_one_time' => 'no',
              'used_times' => 0,
              'seller_rate' => 100.00,
              'buyer_rate' => 10.00,
              'ref_type' => 'subscription',
              'status' => 'active',
            ]);
          }
        }

        $referral = Referral::where('referral_code', $order->used_referral_code)->first();
        if ($referral) {
          $referral->used_times = $referral->used_times + 1;
          $referral->save();
        }

        PayhereNotification::create([
          'merchant_id' => $data['merchant_id'],
          'order_id' => $data['order_id'],
          'payment_id' => $data['payment_id'] ?? null,
          'payhere_amount' => $data['payhere_amount'],
          'payhere_currency' => $data['payhere_currency'],
          'status_code' => $data['status_code'],
          'md5sig' => $data['md5sig'],
          'custom_1' => $data['custom_1'] ?? null,
          'custom_2' => $data['custom_2'] ?? null,
          'method' => $data['method'] ?? null,
          'status_message' => $data['status_message'] ?? null,
          'card_holder_name' => $data['card_holder_name'] ?? null,
          'card_no' => $data['card_no'] ?? null,
          'card_expiry' => $data['card_expiry'] ?? null,
        ]);

        $customOrderId = $order->custom_order_id ?? 'N/A';
        $customerEmail = $order->del_email;
        $siteOwnerEmail = 'info@bisdos.com';

        $emailData = [
          'custom_order_id' => $customOrderId,
          'amount' => $data['payhere_amount'],
          'currency' => $data['payhere_currency'],
          'status_message' => $data['status_message'] ?? 'Payment Successful',
          'customer_name' => $order->name ?? 'Customer',
          'package' => $order->package ?? 'NA',
          'color' => $order->color ?? 'NA',
          'design_option' => $order->design_option ?? 'NA',
          'eco_design_option' => $order->eco_design_option ?? 'NA',
          'package_type' => $order->package_type ?? 'NA',
          'name' => $order->name ?? 'NA',
          'role' => $order->role ?? 'NA',
          'del_first_name' => $order->del_first_name ?? 'NA',
          'del_last_name' => $order->del_last_name ?? 'NA',
          'del_email' => $order->del_email ?? 'NA',
          'del_city' => $order->del_city ?? 'NA',
          'del_postal_code' => $order->del_postal_code ?? 'NA',
          'del_address_line' => $order->del_address_line ?? 'NA',
          'ref_code' => $referralCode ?? 'NA',
        ];

        try {
          Mail::to($customerEmail)->send(new \App\Mail\OrderCustomerMail($emailData));
        } catch (\Exception $e) {
          Log::error('Failed to send customer email', ['error' => $e->getMessage()]);
        }

        try {
          Mail::to($siteOwnerEmail)->send(new \App\Mail\OrderOwnerMail($emailData));
        } catch (\Exception $e) {
          Log::error('Failed to send owner email', ['error' => $e->getMessage()]);
        }

        Log::info("Payment successful for order: {$data['order_id']}");
        break;
      case 0:
        Log::info("Payment pending for order: {$data['order_id']}");
        break;

      default:
        Log::warning("Payment failed for order: {$data['order_id']} with status: {$data['status_code']}");
        break;
    }

    return response('OK', 200);
  }

  public function getAllOrders()
  {
    try {
      $orders = Orders::all();

      return response()->json([
        'success' => true,
        'data' => $orders
      ]);
    } catch (\Exception $e) {
      Log::error('Error fetching orders:', ['error' => $e->getMessage()]);

      return response()->json([
        'success' => false,
        'message' => 'Failed to retrieve orders.'
      ], 500);
    }
  }
}
