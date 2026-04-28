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
        // Use raw SQL to modify the enum column
        DB::statement("ALTER TABLE consultation_questions MODIFY COLUMN type ENUM('text', 'textarea', 'select', 'radio', 'checkbox', 'number', 'date', 'text_date', 'info') DEFAULT 'text'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to original enum values
        DB::statement("ALTER TABLE consultation_questions MODIFY COLUMN type ENUM('text', 'textarea', 'select', 'radio', 'checkbox', 'number', 'date') DEFAULT 'text'");
    }
};
