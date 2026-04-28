<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->enum('payment_type', ['original', 'amendment_refund', 'amendment_additional'])
                ->default('original')->after('payment_method');
            $table->foreignId('related_payment_id')->nullable()->constrained('payments')->after('payment_type');
            $table->string('refund_id')->nullable()->after('payment_details');
            $table->enum('payment_flow_status', [
                'pending', 'paid', 'refunded',
                'amend_pending', 'amend_paid', 'amend_refunded',
                'to_be_paid', 'to_be_refunded'
            ])->nullable()->after('refund_id');
        });
    }
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['payment_type', 'related_payment_id', 'refund_id', 'payment_flow_status']);
        });
    }
};