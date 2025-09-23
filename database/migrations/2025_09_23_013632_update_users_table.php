<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 10)->nullable()->after('remember_token');
            $table->enum('user_type', ['pro_user', 'st_user', 'admin', 'ambassodor'])->default('st_user')->after('phone');
            $table->integer('app_bisdos_id')->nullable()->after('user_type');
            $table->string('acc_bank')->nullable()->after('app_bisdos_id');
            $table->string('acc_branch')->nullable()->after('acc_bank');
            $table->string('acc_account_name')->nullable()->after('acc_branch');
            $table->string('acc_account_no')->nullable()->after('acc_account_name');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('acc_account_no');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'user_type',
                'app_bisdos_id',
                'acc_bank',
                'acc_branch',
                'acc_account_name',
                'acc_account_no',
                'status'
            ]);
        });
    }
};
