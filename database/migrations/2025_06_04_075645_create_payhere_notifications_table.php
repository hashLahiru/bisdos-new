<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payment_info', function (Blueprint $table) {
            $table->id();
            $table->string('merchant_id');
            $table->unsignedBigInteger('order_id');
            $table->string('payment_id')->nullable();
            $table->string('payhere_amount');
            $table->string('payhere_currency');
            $table->integer('status_code');
            $table->string('md5sig');
            $table->string('custom_1')->nullable();
            $table->string('custom_2')->nullable();
            $table->string('method')->nullable();
            $table->string('status_message')->nullable();
            $table->string('card_holder_name')->nullable();
            $table->string('card_no')->nullable();
            $table->string('card_expiry')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payhere_notifications');
    }
};
