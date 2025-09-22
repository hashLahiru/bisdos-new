<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Referral extends Model
{
  protected $table = 'referrals';
  protected $fillable = [
    'user_id',
    'referral_code',
    'is_one_time',
    'used_times',
    'seller_rate',
    'buyer_rate',
    'status',
    'ref_type',
  ];

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_id', 'id');
  }
}
