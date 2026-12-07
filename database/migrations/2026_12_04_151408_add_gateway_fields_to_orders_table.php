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
                $table->string('payment_method', 30)->default('bank_transfer')->after('items');
            }
            if (!Schema::hasColumn('orders', 'payment_channel')) {
                $table->string('payment_channel', 50)->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('orders', 'payment_account')) {
                $table->string('payment_account', 120)->nullable()->after('payment_channel');
            }
            if (!Schema::hasColumn('orders', 'sender_name')) {
                $table->string('sender_name', 120)->nullable()->after('payment_account');
            }
            if (!Schema::hasColumn('orders', 'payment_reference')) {
                $table->string('payment_reference', 120)->nullable()->after('sender_name');
            }
            if (!Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable()->after('payment_reference');
            }
            if (!Schema::hasColumn('orders', 'payment_expires_at')) {
                $table->timestamp('payment_expires_at')->nullable()->after('paid_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach ([
                'payment_expires_at',
                'paid_at',
                'payment_reference',
                'sender_name',
                'payment_account',
                'payment_channel',
                'payment_method',
            ] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};