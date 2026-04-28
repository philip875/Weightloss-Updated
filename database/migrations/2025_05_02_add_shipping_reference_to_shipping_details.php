<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipping_details', function (Blueprint $table) {
             $table->string('shipping_reference')->nullable()->after('tracking_number');
             $table->string('royal_mail_order_id')->nullable()->after('shipping_reference');
            $table->string('label_url')->nullable()->after('shipping_carrier');
        });
    }

    public function down(): void
    {
        Schema::table('shipping_details', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_reference',
                'royal_mail_order_id',
                'label_url'
            ]);
        });
    }
};