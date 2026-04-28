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
        Schema::create('gp_locations', function (Blueprint $table) {
            $table->id();
            $table->string('practice_code', 10)->unique()->index();
            $table->string('practice_name', 255)->index();
            $table->string('org_code', 10)->nullable();
            $table->string('sub_location_code', 10)->nullable();
            $table->string('building_name', 255)->nullable();
            $table->string('street', 255)->nullable();
            $table->string('city', 100)->nullable()->index();
            $table->string('county', 100)->nullable();
            $table->string('postcode', 10)->nullable()->index();
            $table->string('open_date', 20)->nullable();
            $table->string('close_date', 20)->nullable();
            $table->string('status_code', 5)->nullable();
            $table->string('org_sub_type_code', 5)->nullable();
            $table->string('parent_org_code', 10)->nullable();
            $table->string('join_parent_date', 20)->nullable();
            $table->string('left_parent_date', 20)->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('prescribing_setting', 5)->nullable();
            $table->string('ccg_code', 10)->nullable();
            $table->string('type', 5)->nullable();
            $table->string('gp_email', 255)->nullable()->index();
            $table->timestamps();
            $table->softDeletes();

            // Full-text search index for better performance
            $table->fullText(['practice_name', 'city', 'postcode', 'street'], 'gp_locations_search');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gp_locations');
    }
};

