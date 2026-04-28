<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds:
 *   - parent_order_id  — FK to the original order when this row is a repeat
 *   - is_repeat        — quick flag so lists/queries don't have to probe the FK
 *   - repeat_number    — 1 for first repeat, 2 for repeat-of-repeat, etc.
 *   - ai_summary       — concise clinical summary of the consultation answers,
 *                         generated async and stored on the order for prescribers.
 *   - ai_summary_generated_at / ai_summary_provider — provenance for the summary
 *
 * All nullable. Purely additive — existing orders are unaffected.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'parent_order_id')) {
                $table->unsignedBigInteger('parent_order_id')->nullable()->after('id');
                $table->boolean('is_repeat')->default(false)->after('parent_order_id');
                $table->unsignedSmallInteger('repeat_number')->default(0)->after('is_repeat');

                $table->foreign('parent_order_id')
                    ->references('id')->on('orders')
                    ->nullOnDelete();
                $table->index(['parent_order_id', 'is_repeat']);
            }

            if (!Schema::hasColumn('orders', 'ai_summary')) {
                $table->longText('ai_summary')->nullable();
                $table->timestamp('ai_summary_generated_at')->nullable();
                $table->string('ai_summary_provider', 32)->nullable();
                $table->string('ai_summary_model', 64)->nullable();
                $table->unsignedInteger('ai_summary_tokens')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['parent_order_id']);
            $table->dropColumn([
                'parent_order_id', 'is_repeat', 'repeat_number',
                'ai_summary', 'ai_summary_generated_at', 'ai_summary_provider',
                'ai_summary_model', 'ai_summary_tokens',
            ]);
        });
    }
};
