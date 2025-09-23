<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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
    'remaining_count',
    'is_time_based',
    'start_date',
    'end_date',
    'used_count',
    'ref_type',
    'status',
  ];

  public function user(): BelongsTo
  {
    return $this->belongsTo(User::class, 'user_id', 'id');
  }

  public function ambassadorRecords(): HasMany
  {
    return $this->hasMany(RefAmbassador::class, 'ref_id', 'id');
  }
}
