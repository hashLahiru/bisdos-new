<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
  {
    Schema::create('orders', function (Blueprint $table) {
      $table->id();
      $table->string('package');
      $table->string('color');
      $table->string('design_option')->nullable();
      $table->string('eco_design_option')->nullable();
      $table->string('package_type');
      $table->string('name');
      $table->string('role');
      $table->string('company');
      $table->string('design_file')->nullable();
      $table->decimal('subtotal', 10, 2);
      $table->decimal('total', 10, 2);
      $table->decimal('black_card_fee', 10, 2)->nullable();
      $table->decimal('custom_design_fee', 10, 2)->nullable();
      $table->decimal('eco_design_fee', 10, 2)->nullable();
      $table->string('del_first_name')->nullable();
      $table->string('del_last_name')->nullable();
      $table->string('del_email')->nullable();
      $table->string('del_mobile')->nullable();
      $table->string('del_city')->nullable();
      $table->string('del_postal_code')->nullable();
      $table->string('del_address_line')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('orders');
  }
};
