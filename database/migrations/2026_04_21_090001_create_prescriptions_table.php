<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Formal prescription record — one row per Rx issued against an order.
 *
 * Immutable once written. If the prescriber needs to change anything after
 * issue they create an amendment (separate row) rather than edit the original.
 * The regulator audit trail depends on being able to show exactly what was
 * signed off at a given moment in time.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_number', 32)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();

            // Sig — the prescriber's overall directions to the patient.
            // Per-item dose/frequency live on prescription_items below, but
            // this free-text field captures the prescriber's clinical summary
            // (warnings, duration, advice) in their own words.
            $table->text('directions');

            // Snapshots so the Rx is self-contained even if source records
            // are later updated. Regulators want the exact state at signing.
            $table->string('doctor_name_snapshot');
            $table->string('doctor_license_snapshot')->nullable();
            $table->string('patient_name_snapshot');
            $table->date('patient_dob_snapshot')->nullable();
            $table->string('patient_address_snapshot', 500)->nullable();

            $table->timestamp('issued_at');
            $table->date('valid_until');

            $table->string('pdf_path', 500)->nullable();

            $table->timestamps();

            $table->index('order_id');
            $table->index(['doctor_id', 'issued_at']);
            $table->index('patient_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};
