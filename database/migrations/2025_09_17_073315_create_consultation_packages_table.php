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
        Schema::create('consultation_packages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->string('treatment_type', 50);
            $table->string('dosage', 50);
            $table->integer('month_number');
            $table->string('package_name');
            $table->string('duration', 100);
            $table->text('description')->nullable();
            $table->json('features')->nullable();
            $table->boolean('is_maintenance')->default(false);
            $table->integer('display_order')->default(0);
            $table->timestamps();
            $table->index('product_id');
            $table->index('treatment_type');
            $table->index('month_number');
            $table->index('display_order');
            $table->index(['treatment_type', 'month_number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_packages');
    }
};
