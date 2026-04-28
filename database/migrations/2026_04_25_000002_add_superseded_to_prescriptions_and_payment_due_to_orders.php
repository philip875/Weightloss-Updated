<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds supersession tracking to prescriptions so an amendment creates a new
 * immutable Rx row that points back at the one it replaces — regulators can
 * see the full chain of clinical decisions.
 *
 * Also adds payment_due_at to orders so the amendment-reminder scheduler
 * knows when to nudge the customer. Both columns are additive — nothing
 * in the existing app reads them today.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            if (!Schema::hasColumn('prescriptions', 'superseded_by_id')) {
                $table->unsignedBigInteger('superseded_by_id')->nullable()->after('pdf_path');
                $table->timestamp('superseded_at')->nullable()->after('superseded_by_id');
                $table->string('supersede_reason', 500)->nullable()->after('superseded_at');

                $table->foreign('superseded_by_id')
                    ->references('id')->on('prescriptions')
                    ->nullOnDelete();
                $table->index('superseded_by_id');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'payment_due_at')) {
                $table->timestamp('payment_due_at')->nullable();
                $table->unsignedTinyInteger('amendment_reminder_count')->default(0);
                $table->timestamp('last_amendment_reminder_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['superseded_by_id']);
            $table->dropColumn(['superseded_by_id', 'superseded_at', 'supersede_reason']);
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_due_at',
                'amendment_reminder_count',
                'last_amendment_reminder_at',
            ]);
        });
    }
};
