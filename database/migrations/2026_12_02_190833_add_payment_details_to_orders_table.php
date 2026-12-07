<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method', 30)->default('bank_transfer');
            }
            if (!Schema::hasColumn('orders', 'payment_channel')) {
                $table->string('payment_channel', 50)->nullable();
            }
            if (!Schema::hasColumn('orders', 'payment_account')) {
                $table->string('payment_account', 100)->nullable();
            }
            if (!Schema::hasColumn('orders', 'payment_reference')) {
                $table->string('payment_reference', 120)->nullable();
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
            if (!Schema::hasColumn('orders', 'status')) {
                $table->string('status', 30)->default('pending_payment');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['payment_method', 'payment_channel', 'payment_account', 'payment_reference', 'paid_at', 'status'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};