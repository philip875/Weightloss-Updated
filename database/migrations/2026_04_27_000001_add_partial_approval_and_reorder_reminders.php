<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Phase 4 schema additions:
 *
 *   1. orders.partial_approval_metadata — JSON snapshot of what was kept /
 *      rejected when a prescriber partially approves (patient over-ordered).
 *
 *   2. prescription_items.duration_days — normalised integer for the
 *      "duration" text field (e.g. "4 weeks" → 28). Powers the reorder
 *      reminder scheduler without string-parsing at query time.
 *
 *   3. prescription_reorder_reminders — table keyed off prescription_item_id
 *      that tracks when the patient will run out + when to prompt repeat.
 *      Kept separate from the existing OrderReminder model (that one is the
 *      prescriber's manual follow-up reminder; this one is auto-generated
 *      dose-run-out reminder).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'partial_approval_metadata')) {
                $table->json('partial_approval_metadata')->nullable();
                $table->timestamp('partially_approved_at')->nullable();
            }
        });

        Schema::table('prescription_items', function (Blueprint $table) {
            if (!Schema::hasColumn('prescription_items', 'duration_days')) {
                $table->unsignedSmallInteger('duration_days')->nullable()
                    ->comment('Normalised duration for reminder scheduling — e.g. "4 weeks" → 28');
            }
        });

        if (!Schema::hasTable('prescription_reorder_reminders')) {
            Schema::create('prescription_reorder_reminders', function (Blueprint $table) {
                $table->id();

                // Who
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
                $table->foreignId('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
                $table->foreignId('prescription_item_id')->constrained('prescription_items')->cascadeOnDelete();
                $table->foreignId('product_id')->nullable()->constrained('products')->nullOnDelete();

                // What
                $table->string('medication_name');           // snapshot
                $table->unsignedSmallInteger('duration_days'); // e.g. 28

                // When
                $table->date('supply_started_at')
                    ->comment('Best-guess start of the supply: delivered_at → shipped_at → prescribed_at+2d');
                $table->date('expected_runout_at');
                $table->date('remind_at');                   // runout - lead_time_days
                $table->unsignedTinyInteger('lead_time_days')->default(7);

                // Lifecycle
                $table->enum('status', [
                    'pending', 'sent', 'dismissed', 'reordered', 'cancelled',
                ])->default('pending');
                $table->timestamp('sent_at')->nullable();
                $table->timestamp('dismissed_at')->nullable();
                $table->foreignId('spawned_repeat_order_id')->nullable()
                    ->constrained('orders')->nullOnDelete();

                $table->timestamps();

                $table->index(['status', 'remind_at']);
                $table->index(['user_id', 'status']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_reorder_reminders');

        Schema::table('prescription_items', function (Blueprint $table) {
            $table->dropColumn('duration_days');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['partial_approval_metadata', 'partially_approved_at']);
        });
    }
};
