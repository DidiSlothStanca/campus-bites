<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_status')->default('unpaid')->after('payment_method');
            $table->string('payment_proof')->nullable()->after('payment_status');
            $table->timestamp('paid_at')->nullable()->after('payment_proof');
            $table->timestamp('completed_at')->nullable()->after('status');
            $table->timestamp('cancelled_at')->nullable()->after('completed_at');
            $table->string('cancelled_reason')->nullable()->after('cancelled_at');
            $table->timestamp('status_updated_at')->nullable()->after('cancelled_reason');

            $table->index('status');
            $table->index('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['payment_status']);
            $table->dropColumn([
                'payment_status',
                'payment_proof',
                'paid_at',
                'completed_at',
                'cancelled_at',
                'cancelled_reason',
                'status_updated_at',
            ]);
        });
    }
};
