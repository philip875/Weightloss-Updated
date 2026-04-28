<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Line items on a prescription — one row per medicine with the
 * per-item dose details the dispensary needs to pack and label.
 *
 * product_id is kept for reference but name + strength are snapshotted so
 * the prescription PDF is immutable even if the product catalogue changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();

            $table->string('medication_name');          // snapshot
            $table->string('strength', 100)->nullable(); // e.g. "2.5mg/0.5ml"
            $table->unsignedInteger('quantity');         // number of units to dispense

            // Structured sig fields so the dispensary label is consistent
            $table->string('dose', 100)->nullable();      // e.g. "0.25mg"
            $table->string('frequency', 100)->nullable(); // e.g. "once weekly"
            $table->string('route', 50)->nullable();      // e.g. "subcutaneous"
            $table->string('duration', 100)->nullable();  // e.g. "4 weeks"

            $table->text('notes')->nullable();            // any per-item caveats
            $table->timestamps();

            $table->index('prescription_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
    }
};
