<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->boolean('is_reorder')->default(false)->after('status');
            $table->unsignedBigInteger('original_order_id')->nullable()->after('is_reorder');

            $table->foreign('original_order_id')->references('id')->on('orders')->onDelete('set null');
            $table->index('is_reorder');
            $table->index('original_order_id');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['original_order_id']);
            $table->dropIndex(['is_reorder']);
            $table->dropIndex(['original_order_id']);
            $table->dropColumn(['is_reorder', 'original_order_id']);
        });
    }
};
