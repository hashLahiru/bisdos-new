<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            // Drop existing foreign key if it exists
            $table->dropForeign(['user_id']);
            $table->dropColumn('remaining_count');
            $table->dropColumn('is_time_based');
            $table->dropColumn('start_date');
            $table->dropColumn('end_date');
            $table->dropColumn('used_count');
            $table->dropColumn('status');

            // Then modify the column and re-add the foreign key
            $table->foreignId('user_id')->change()->constrained('users')->cascadeOnDelete();

            $table->decimal('seller_rate', 8, 2)->nullable()->change();
            $table->decimal('buyer_rate', 8, 2)->nullable()->change();

            $table->integer('remaining_count')->nullable()->after('buyer_rate');
            $table->enum('is_time_based', ['yes', 'no'])->default('no')->after('remaining_count');
            $table->dateTime('start_date')->nullable()->after('is_time_based');
            $table->dateTime('end_date')->nullable()->after('start_date');
            $table->integer('used_count')->nullable()->after('end_date');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('ref_type');
        });
    }

    public function down(): void
    {
        Schema::table('referrals', function (Blueprint $table) {
            $table->dropColumn([
                'remaining_count',
                'is_time_based',
                'start_date',
                'end_date',
                'used_count',
                'status'
            ]);
        });
    }
};
