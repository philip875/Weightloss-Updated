<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prescriber signature:
 *  - doctors.signature_path        — image uploaded by super-admin on profile
 *  - doctors.title                 — e.g. "Dr", "Prof" for PDF header
 *  - prescriptions.doctor_signature_path_snapshot
 *                                  — copy of the image path at issue time so
 *                                    the PDF stays immutable even if the
 *                                    doctor later updates / deletes it.
 *  - prescriptions.doctor_title_snapshot
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->string('title', 20)->nullable()->after('name');
            $table->string('signature_path', 500)->nullable()->after('bio');
        });

        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('doctor_title_snapshot', 20)->nullable()->after('doctor_name_snapshot');
            $table->string('doctor_signature_path_snapshot', 500)->nullable()->after('doctor_license_snapshot');
        });
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropColumn(['doctor_title_snapshot', 'doctor_signature_path_snapshot']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['title', 'signature_path']);
        });
    }
};
