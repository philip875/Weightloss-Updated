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
        Schema::create('consultation_user_answers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('session_id')->nullable();
            $table->unsignedBigInteger('question_id');
            $table->text('question_text');
            $table->string('question_type');
            $table->json('answer_data');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->index(['user_id', 'session_id']);
            $table->index('question_id');
        });
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'consultation_step')) {
                $table->string('consultation_step')->nullable()->after('email_verified_at');
            }
            if (!Schema::hasColumn('users', 'consultation_completed_at')) {
                $table->timestamp('consultation_completed_at')->nullable()->after('consultation_step');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_user_answers');

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'consultation_step')) {
                $table->dropColumn('consultation_step');
            }
            if (Schema::hasColumn('users', 'consultation_completed_at')) {
                $table->dropColumn('consultation_completed_at');
            }
        });
    }
};