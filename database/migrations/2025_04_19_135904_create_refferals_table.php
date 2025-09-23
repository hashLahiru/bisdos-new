<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('referrals', function (Blueprint $table) {
      $table->id();
      $table->integer('user_id');
      $table->string('referral_code');
      $table->enum('is_one_time', ['yes', 'no'])->default('no')->nullable();
      $table->integer('used_times')->default(0);
      $table->decimal('seller_rate', 5, 2)->nullable();
      $table->decimal('buyer_rate', 5, 2)->nullable();
      $table->enum('status', ['active', 'inactive']);
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('referrals');
  }
};
