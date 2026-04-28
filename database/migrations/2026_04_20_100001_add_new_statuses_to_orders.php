<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Extend orders.status enum to cover the full clinical workflow:
 * pending -> approved -> prescribed -> (amended)? -> shipped -> delivered
 * plus awaiting_customer_info when the prescriber needs more from the patient.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM(
            'pending',
            'processing',
            'awaiting_customer_info',
            'approved',
            'prescribed',
            'amended',
            'shipped',
            'delivered',
            'cancelled',
            'shipping_failed',
            'rejected'
        ) DEFAULT 'pending'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM(
            'pending',
            'processing',
            'approved',
            'shipped',
            'delivered',
            'cancelled',
            'shipping_failed',
            'rejected'
        ) DEFAULT 'pending'");
    }
};
