<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'user_type',
        'app_bisdos_id',
        'acc_bank',
        'acc_branch',
        'acc_account_name',
        'acc_account_no',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function referrals(): HasMany
    {
        return $this->hasMany(Referral::class, 'user_id', 'id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Orders::class, 'user_id', 'id');
    }
}
