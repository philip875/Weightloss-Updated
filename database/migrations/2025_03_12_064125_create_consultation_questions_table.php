<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('consultation_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('description')->nullable();
            $table->boolean('is_required')->default(false);
            $table->enum('type', ['text', 'textarea', 'select', 'radio', 'checkbox', 'number', 'date', 'text_date', 'info'])->default('text');
            $table->integer('order')->default(0);
            $table->integer('step')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('consultation_questions');
    }
};
