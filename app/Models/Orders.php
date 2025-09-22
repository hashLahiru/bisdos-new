<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
  protected $table = 'orders';
  protected $fillable = [
    'package',
    'color',
    'design_option',
    'eco_design_option',
    'package_type',
    'name',
    'role',
    'company',
    'design_file',
    'subtotal',
    'total',
    'black_card_fee',
    'custom_design_fee',
    'eco_design_fee',
    'del_first_name',
    'del_last_name',
    'del_email',
    'del_phone',
    'del_mobile',
    'del_city',
    'del_postal_code',
    'del_address_line',
    'is_paid',
    'custom_order_id',
    'used_referral_code',
  ];
}
