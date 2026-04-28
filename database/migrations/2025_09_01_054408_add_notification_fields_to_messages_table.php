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
        Schema::table('messages', function (Blueprint $table) {
            $table->timestamp('email_notification_sent_at')
                  ->nullable()
                  ->after('is_read');

            $table->json('notification_intervals_sent')
                  ->nullable()
                  ->after('email_notification_sent_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->dropColumn(['email_notification_sent_at', 'notification_intervals_sent']);
        });
    }
};