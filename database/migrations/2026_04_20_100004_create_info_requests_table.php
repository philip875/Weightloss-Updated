<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prescriber "request more info" items raised against a specific order.
 * When any row is open, the order sits in status awaiting_customer_info.
 * The order returns to pending (for doctor re-review) once all rows are
 * resolved by the customer via email reply or in-app chat.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('info_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->text('question');
            $table->text('customer_response')->nullable();
            $table->enum('status', ['open', 'resolved', 'superseded'])->default('open');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('info_requests');
    }
};
