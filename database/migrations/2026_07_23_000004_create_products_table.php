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
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();

            // Foreign keys
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('material_id')->nullable()->constrained()->nullOnDelete();

            // Pricing
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('promo_price', 12, 2)->nullable();

            // Descriptions
            $table->string('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->json('specifications')->nullable();   // JSON: {"Finishing": "...", "Garansi": "...", ...}

            // Physical attributes
            $table->string('dimensions')->nullable();     // e.g. "120 x 60 x 75 cm"
            $table->decimal('weight', 8, 2)->nullable();  // in kg

            // Media
            $table->string('thumbnail')->nullable();      // path to main image

            // Flags
            $table->boolean('status')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_best_seller')->default(false);

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('status');
            $table->index('is_featured');
            $table->index('is_best_seller');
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
