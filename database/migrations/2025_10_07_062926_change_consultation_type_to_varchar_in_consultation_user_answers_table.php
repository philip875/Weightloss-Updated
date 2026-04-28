<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Change consultation_type from ENUM to VARCHAR for flexibility
        DB::statement("ALTER TABLE consultation_user_answers MODIFY COLUMN consultation_type VARCHAR(50) DEFAULT 'initial'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to ENUM
        DB::statement("ALTER TABLE consultation_user_answers MODIFY COLUMN consultation_type ENUM('initial', 'reorder', 'quarterly_review', 'annual_review', 'other') DEFAULT 'initial'");
    }
};
