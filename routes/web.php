<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PromoCodeController;

use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ReferralController as AdminReferralController;

use Illuminate\Http\Request;
use App\Models\Orders;

Route::get('/', function () {
    return view('home');
});

Route::get('/teams', function () {
    return view('teams');
});

Route::get('/faqs', function () {
    return view('faq');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/termsandconditions', function () {
    return view('terms');
});

Route::get('/refund-policy', function () {
    return view('refund-policy');
});

Route::get('/privacy-policy', function () {
    return view('privacy-policy');
});

Route::get('/order-info', function () {
    return view('order-info');
});

Route::get('/delivery-info', function () {
    return view('delivery-info');
})->name('delivery-info');

Route::get('/thank-you', function (Request $request) {
    $orderId = $request->query('order_id');
    $order = Orders::find($orderId);

    if (!$order) {
        abort(404, 'Order not found');
    } else {
        return view('thank-you', compact('order'));
    }
});

Route::get('/cancel-payment', function () {
    return view('cancel-payment');
});

Route::post('/order-info-submit', [OrderController::class, 'submitOrderDetails'])->name('order-info.submit');

Route::get('/delivery-info/{order}', function ($orderId) {
    return view('delivery-info', ['orderId' => $orderId]);
})->name('delivery.info');

Route::post('/delivery-info', [OrderController::class, 'updateDeliveryInfo'])->name('delivery-info.submit');

Route::get('/payment', function () {
    return view('payment-info');
})->name('payment.info');

Route::post('/promo-code-check', [PromoCodeController::class, 'check'])->name('promo-code.check');

Route::post('/preorder-submit', [ContactController::class, 'preorderSubmit'])->name('preorder.submit');
Route::post('/team-card-submit', [ContactController::class, 'teamCardSubmit'])->name('teamcard.submit');
Route::post('/cta-submit', [ContactController::class, 'contactUsSubmit'])->name('contactus.submit');

Route::get('/payment-success', [OrderController::class, 'updatePaymentSucceed'])->name('payment.success');


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/admin/orders', [AdminOrderController::class, 'index'])->name('admin.orderlist');
    Route::get('/admin/referral-users', [AdminReferralController::class, 'userRefs'])->name('admin.referrallist.users');
    Route::get('/admin/referral-ambassador', [AdminReferralController::class, 'ambassadorRefs'])->name('admin.referrallist.ambassador');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

require __DIR__ . '/auth.php';
