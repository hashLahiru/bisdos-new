<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Referral;

class ReferralSeeder extends Seeder
{
  public function run(): void
  {
    for ($i = 0; $i < 20; $i++) {
      Referral::create([
        'user_id' => rand(1, 50), // Assuming you have users with IDs 1-50
        'referral_code' => strtoupper(Str::random(8)), // Random 8 character code
        'is_one_time' => rand(0, 1) ? 'yes' : 'no',
        'used_times' => rand(0, 10),
        'seller_rate' => rand(1, 20),  // Assuming rate is in percentage or similar
        'buyer_rate' => rand(1, 20),
        'status' => rand(0, 1) ? 'active' : 'inactive',
      ]);
    }
  }
}
