<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('google_merchant_products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('google_product_id')->nullable()->unique();
            $table->string('google_title')->nullable(); // Product title from Google Merchant
            $table->string('google_sku')->nullable(); // SKU from Google Merchant
            $table->string('google_link', 500)->nullable(); // Product URL - increased length
            $table->text('google_image_link')->nullable(); // Product image URL - changed to TEXT for long URLs
            $table->enum('availability', ['in stock', 'out of stock', 'preorder', 'backorder'])->nullable();
            $table->enum('condition', ['new', 'used', 'refurbished'])->nullable();
            $table->enum('sync_status', ['pending', 'synced', 'error', 'disabled'])->default('pending');
            $table->text('sync_error_message')->nullable();
            $table->timestamp('last_synced_at')->nullable();
            $table->json('google_errors')->nullable(); // Google Merchant Center errors
            $table->json('google_warnings')->nullable(); // Google Merchant Center warnings
            $table->boolean('is_synced')->default(false);
            $table->timestamps();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
            $table->index(['sync_status', 'is_synced']);
            $table->index('product_id');
            $table->index('last_synced_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('google_merchant_products');
    }
};
