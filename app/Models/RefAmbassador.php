<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefAmbassador extends Model
{
    protected $table = 'ref_ambassador';

    protected $fillable = [
        'ref_id',
        'user_id',
        'order_id',
        'order_amount',
        'commission',
        'status',
        'payment_proof',
        'c_date',
        'paid_date',
    ];

    public function referral(): BelongsTo
    {
        return $this->belongsTo(Referral::class, 'ref_id', 'id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Orders::class, 'order_id', 'id');
    }
}
