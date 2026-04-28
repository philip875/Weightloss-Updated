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
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->string('title')->nullable();
            $table->string('SKU')->nullable();
            $table->string('barcode')->nullable();
            $table->decimal('price', 10, 2)->nullable();  
            $table->decimal('cut_price', 10, 2)->nullable();  
            $table->string('stock')->nullable();
            $table->string('stock_status', 10)->default('IN');
            $table->string('weight')->nullable();
            $table->boolean('is_default')->default(false);  
            $table->boolean('is_active')->default(true);
            $table->json('options')->nullable(); 
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('product_id')->references('id')->on('products')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
