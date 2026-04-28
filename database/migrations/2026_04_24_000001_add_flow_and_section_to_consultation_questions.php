<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds the new flow-aware columns to consultation_questions so the new
 * Weight Loss consultation (teal/navy redesign) can drive a multi-section
 * questionnaire without breaking the legacy `step` column.
 *
 * - `flow`: which service flow the question belongs to (weight_loss, trt, hrt)
 * - `section`: the redesign's section key (personal, body, medical, etc.)
 * - `meta`: JSON for conditional logic (show_if, validation hints, etc.)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('consultation_questions', function (Blueprint $table) {
            if (!Schema::hasColumn('consultation_questions', 'flow')) {
                $table->string('flow', 32)->default('weight_loss')->after('step');
            }
            if (!Schema::hasColumn('consultation_questions', 'section')) {
                $table->string('section', 64)->nullable()->after('flow');
            }
            if (!Schema::hasColumn('consultation_questions', 'meta')) {
                $table->json('meta')->nullable()->after('section');
            }

            $table->index(['flow', 'section'], 'consultation_questions_flow_section_idx');
        });
    }

    public function down(): void
    {
        Schema::table('consultation_questions', function (Blueprint $table) {
            $table->dropIndex('consultation_questions_flow_section_idx');
            $table->dropColumn(['flow', 'section', 'meta']);
        });
    }
};
