<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Update status column (added 'amended')
            $table->enum('status', [
                'pending',
                'approved',
                'shipped',
                'delivered',
                'cancelled',
                'shipping_failed',
                'rejected',
                'amended'
            ])->default('pending')->change();
            $table->enum('amendment_status', ['original', 'amended'])
                ->default('original')
                ->after('status');

            $table->text('amendment_reason')
                ->nullable()
                ->after('amendment_status');

            $table->decimal('original_amount', 10, 2)
                ->nullable()
                ->after('amendment_reason');

            $table->decimal('amount_difference', 10, 2)
                ->nullable()
                ->after('original_amount');

            $table->boolean('is_prescribed')
                ->default(false)
                ->after('amount_difference');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Keep amended in rollback to avoid truncation errors
            $table->enum('status', [
                'pending',
                'approved',
                'shipped',
                'delivered',
                'cancelled',
                'shipping_failed',
                'rejected',
                'amended'
            ])->default('pending')->change();

             $table->dropColumn([
                'amendment_status',
                 'amendment_reason',
                'original_amount',
                'amount_difference',
                'is_prescribed',
            ]);
        });
    }
};