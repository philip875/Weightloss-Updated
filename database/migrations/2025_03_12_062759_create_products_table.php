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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->nullable()->unique();
            $table->text('short_desc')->nullable();
            $table->text('desc');
            $table->decimal('price', 10, 2); // Increased precision
            $table->string('stock')->nullable();
            $table->string('low_limit')->default('5');
            $table->string('stock_status', 10)->default('IN');
            $table->string('weight')->default('0');
            $table->string('product_type')->nullable();
            $table->json('tags')->nullable();
            $table->string('min_buy')->nullable();
            $table->string('max_buy')->nullable();
            $table->string('high_risk')->default('1');
            $table->string('leaflet_link')->nullable();
            $table->string('comb_variants')->nullable();
            $table->string('SKU')->nullable();
            $table->string('barcode')->nullable();
            $table->decimal('cut_price', 10, 2)->nullable(); // Sale/discounted price
            $table->unsignedBigInteger('category_id');
            $table->integer('sub_category')->nullable();
            $table->integer('child_category')->nullable();
            $table->integer('product_template');
            $table->string('question_risk')->default('1')->comment('Low_risk, High_risk');
            $table->text('question_category')->nullable();
            $table->json('meta_data')->nullable(); // For SEO meta information
            $table->json('additional_info')->nullable(); // For any additional product specifications
            $table->json('ingredients')->nullable(); // For medical/weight loss products
            $table->json('usage_instructions')->nullable(); // For medical/weight loss products
            $table->string('status')->default('1');
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_bestseller')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('category_id')->references('id')->on('categories');
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
