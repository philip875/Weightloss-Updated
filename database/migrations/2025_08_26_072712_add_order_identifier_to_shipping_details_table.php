<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('shipping_details', function (Blueprint $table) {
            $table->string('order_identifier')->nullable()->after('tracking_number');
        });
    }

    public function down(): void
    {
        Schema::table('shipping_details', function (Blueprint $table) {
            $table->dropColumn('order_identifier');
        });
    }
};
