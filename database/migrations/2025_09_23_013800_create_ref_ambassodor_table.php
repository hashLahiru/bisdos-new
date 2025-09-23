<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ref_ambassodor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ref_id')->constrained('referrals')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->decimal('order_amount', 10, 2);
            $table->decimal('commission', 10, 2);
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->text('payment_proof')->nullable();
            $table->timestamp('c_date')->useCurrent();
            $table->timestamp('paid_date')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ref_ambassodor');
    }
};
