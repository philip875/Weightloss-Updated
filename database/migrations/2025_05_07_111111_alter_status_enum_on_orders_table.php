<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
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

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        DB::statement("ALTER TABLE orders MODIFY status ENUM(
            'pending',
            'approved',
            'shipped',
            'delivered',
            'cancelled',
            'shipping_failed',
            'rejected'
        ) DEFAULT 'pending'");
    }
};
