<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayhereNotification extends Model
{
    protected $table = 'payment_info';

    protected $fillable = [
        'merchant_id',
        'order_id',
        'payment_id',
        'payhere_amount',
        'payhere_currency',
        'status_code',
        'md5sig',
        'custom_1',
        'custom_2',
        'method',
        'status_message',
        'card_holder_name',
        'card_no',
        'card_expiry',
    ];
}
