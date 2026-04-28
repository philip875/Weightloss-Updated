<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration for orders table
return new class extends Migration
{
    public function up(): void
{
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->string('order_number')->unique();
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('doctor_id')->constrained('doctors')->comment('Doctor who placed the order');
        $table->foreignId('dispensary_id')->nullable()->constrained('dispensaries');
        $table->decimal('subtotal', 10, 2);
        $table->decimal('tax', 10, 2)->default(0);
        $table->decimal('shipping', 10, 2)->default(0);
        $table->decimal('discount', 10, 2)->default(0);
        $table->decimal('total', 10, 2);
        $table->enum('status', ['pending', 'approved', 'shipped', 'delivered', 'cancelled', 'shipping_failed', 'rejected'])->default('pending');
        $table->text('notes')->nullable();
        $table->timestamps();
        $table->softDeletes();
    });
}
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
