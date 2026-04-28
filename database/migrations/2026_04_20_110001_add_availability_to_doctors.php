<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Availability fields used by the assignment service:
 *   is_available   — doctor's explicit toggle ("I'm taking orders" vs "off shift")
 *   last_seen_at   — heartbeat updated on each authenticated request
 *
 * A doctor is considered ONLINE (and eligible for new auto-assignments) when
 * is_available = true AND last_seen_at is within the configured freshness
 * window (default 30 min). See DoctorAvailabilityService.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->boolean('is_available')->default(true)->after('is_active');
            $table->timestamp('last_seen_at')->nullable()->after('is_available');
        });
    }

    public function down(): void
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['is_available', 'last_seen_at']);
        });
    }
};
