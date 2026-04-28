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
        Schema::create('seo404_suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('url', 500);
            $table->string('referer', 500)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->enum('status', ['pending', 'resolved', 'ignored'])->default('pending');
            $table->timestamp('resolved_at')->nullable();
            $table->unsignedBigInteger('resolved_by')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();

            // Foreign key constraint
            $table->foreign('resolved_by')->references('id')->on('seos')->onDelete('set null');
            // Indexes for performance
            $table->unique('url'); // Ensure URL uniqueness
            $table->index('status');
            $table->index('last_seen_at');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seo404_suggestions');
    }
};
