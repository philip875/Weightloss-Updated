<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('gp_details', function (Blueprint $table) {
            $table->foreignId('gp_location_id')->nullable()->after('user_id')->constrained('gp_locations')->onDelete('set null');
            $table->index('gp_location_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('gp_details', function (Blueprint $table) {
            $table->dropForeign(['gp_location_id']);
            $table->dropColumn('gp_location_id');
        });
    }
};

