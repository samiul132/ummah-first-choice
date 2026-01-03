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

            // 🧾 Basic Info
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('short_description')->nullable();

            // 🖼 Images
            $table->string('main_image')->nullable();
            $table->json('gallery_images')->nullable(); // store as JSON array

            // 💰 Price & Stock
            $table->decimal('price', 10, 2)->default(0);
            $table->decimal('discount_price', 10, 2)->nullable();
            $table->integer('stock')->default(0);
            $table->string('sku')->unique();

            // 🎨 Variants / Attributes
            $table->string('size')->nullable();
            $table->string('color')->nullable();
            $table->string('material')->nullable();
            $table->string('gender')->nullable();

            // 🏷 Category & Relations
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('brand_id')->nullable();
            $table->string('tags')->nullable(); // or pivot table later

            // 🚚 Shipping & Misc
            $table->decimal('weight', 8, 2)->nullable();
            $table->string('dimensions')->nullable(); // e.g. "20x15x2"
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('featured')->default(false);

            $table->timestamps();

            // Foreign keys (optional)
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('set null');
            $table->foreign('brand_id')->references('id')->on('brands')->onDelete('set null');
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
