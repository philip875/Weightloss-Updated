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
        Schema::table('consultation_user_answers', function (Blueprint $table) {
            // Add order_id if it doesn't exist
            if (!Schema::hasColumn('consultation_user_answers', 'order_id')) {
                $table->unsignedBigInteger('order_id')->nullable()->after('user_id');
            }

            // Add consultation_type if it doesn't exist (VARCHAR for flexibility)
            if (!Schema::hasColumn('consultation_user_answers', 'consultation_type')) {
                $table->string('consultation_type', 50)
                      ->default('initial')
                      ->after('order_id');
            }

            // Add consultation_date if it doesn't exist
            if (!Schema::hasColumn('consultation_user_answers', 'consultation_date')) {
                $table->timestamp('consultation_date')->nullable()->after('consultation_type');
            }
        });

        // Add foreign key and index after columns are created
        $foreignKeys = DB::select("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'consultation_user_answers' AND CONSTRAINT_NAME = 'consultation_user_answers_order_id_foreign'");

        if (empty($foreignKeys)) {
            Schema::table('consultation_user_answers', function (Blueprint $table) {
                $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
            });
        }

        // Check if index exists
        $indexes = DB::select("SHOW INDEX FROM consultation_user_answers WHERE Key_name = 'cua_user_type_date_idx'");

        if (empty($indexes)) {
            Schema::table('consultation_user_answers', function (Blueprint $table) {
                $table->index(['user_id', 'consultation_type', 'consultation_date'], 'cua_user_type_date_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('consultation_user_answers', function (Blueprint $table) {
            $table->dropForeign(['order_id']);
            $table->dropIndex('cua_user_type_date_idx');
            $table->dropColumn(['order_id', 'consultation_type', 'consultation_date']);
        });
    }
};
