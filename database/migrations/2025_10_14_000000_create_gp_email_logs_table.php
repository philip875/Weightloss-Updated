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
        Schema::create('gp_email_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('customer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('gp_location_id')->nullable()->constrained()->onDelete('set null');

            // Email details
            $table->string('recipient_email');
            $table->string('from_email');
            $table->string('subject');

            // GP Practice details
            $table->string('gp_practice_name')->nullable();
            $table->string('gp_practice_code')->nullable();

            // Patient details (for quick reference)
            $table->string('patient_name');
            $table->string('patient_email');

            // Email content reference
            $table->text('email_content_preview')->nullable(); // First 500 chars
            $table->json('order_items')->nullable(); // JSON of order items

            // Delivery tracking
            $table->enum('status', ['pending', 'sent', 'failed', 'bounced'])->default('pending');
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('opened_at')->nullable();
            $table->string('message_id')->nullable(); // Email service message ID

            // Error tracking
            $table->text('error_message')->nullable();
            $table->integer('retry_count')->default(0);
            $table->timestamp('last_retry_at')->nullable();

            // Audit trail
            $table->ipAddress('sent_from_ip')->nullable();
            $table->string('sent_by_user_agent')->nullable();

            $table->timestamps();

            // Indexes for performance
            $table->index(['order_id', 'status']);
            $table->index(['doctor_id', 'sent_at']);
            $table->index(['recipient_email', 'sent_at']);
            $table->index(['gp_location_id', 'sent_at']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gp_email_logs');
    }
};

