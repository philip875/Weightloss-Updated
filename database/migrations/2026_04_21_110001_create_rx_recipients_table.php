<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Configurable list of email addresses that receive a copy of every
 * prescription PDF at issue time. Maintained by super-admin — typical
 * setup is a single address (e.g. the central dispensing pharmacy) but
 * multiple are supported so billing, archive, or compliance mailboxes
 * can be added without code changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rx_recipients', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->string('label', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rx_recipients');
    }
};
