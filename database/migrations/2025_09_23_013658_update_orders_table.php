<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('order_status', ['pending', 'paid', 'printed', 'shipped', 'delivered', 'completed', 'return'])
                ->default('pending')
                ->after('total');
            $table->string('profile_url')->nullable()->after('order_status');
            $table->integer('app_bisdos_id')->nullable()->after('profile_url');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['order_status', 'profile_url', 'app_bisdos_id']);
        });
    }
};
