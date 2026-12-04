<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('contact_person', 120)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email', 150)->nullable();
            $table->text('address')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ingredient_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('ingredient_units', function (Blueprint $table) {
            $table->id();
            $table->string('name', 60)->unique();
            $table->string('symbol', 20)->unique();
            $table->boolean('is_decimal')->default(true);
            $table->timestamps();
        });

        Schema::create('unit_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_unit_id')->constrained('ingredient_units')->cascadeOnDelete();
            $table->foreignId('to_unit_id')->constrained('ingredient_units')->cascadeOnDelete();
            $table->decimal('multiplier', 16, 6);
            $table->timestamps();

            $table->unique(['from_unit_id', 'to_unit_id']);
        });

        Schema::create('ingredients', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique();
            $table->string('name', 150)->index();
            $table->foreignId('ingredient_category_id')->nullable()->constrained('ingredient_categories')->nullOnDelete();
            $table->foreignId('ingredient_unit_id')->constrained('ingredient_units')->restrictOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->decimal('unit_price', 15, 2)->default(0);
            $table->decimal('average_price', 15, 2)->default(0);
            $table->decimal('current_stock', 15, 3)->default(0);
            $table->decimal('minimum_stock', 15, 3)->default(0);
            $table->boolean('is_packaging')->default(false);
            $table->boolean('is_active')->default(true)->index();
            $table->date('last_purchased_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->unique()->constrained('ingredients')->cascadeOnDelete();
            $table->decimal('current_stock', 15, 3)->default(0);
            $table->decimal('minimum_stock', 15, 3)->default(0);
            $table->decimal('average_price', 15, 2)->default(0);
            $table->date('last_purchased_at')->nullable();
            $table->timestamp('last_opname_at')->nullable();
            $table->timestamps();
        });

        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120)->unique();
            $table->string('slug', 120)->unique();
            $table->boolean('counts_toward_box_capacity')->default(true);
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_category_id')->constrained('product_categories')->restrictOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name', 150)->index();
            $table->string('slug', 150)->unique();
            $table->decimal('price', 15, 2);
            $table->text('description')->nullable();
            $table->json('contents_list')->nullable();
            $table->string('photo_path', 255)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->integer('min_order')->default(20);
            $table->string('unit', 40)->default('box');
            $table->integer('capacity_people')->nullable();
            $table->boolean('counts_toward_box_capacity')->default(true);
            $table->boolean('uses_rice')->default(true);
            $table->decimal('packaging_cost', 15, 2)->default(0);
            $table->decimal('additional_cost', 15, 2)->default(0);
            $table->decimal('estimated_hpp', 15, 2)->default(0);
            $table->decimal('estimated_profit', 15, 2)->default(0);
            $table->integer('custom_lead_time_days')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('product_recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->foreignId('ingredient_unit_id')->nullable()->constrained('ingredient_units')->nullOnDelete();
            $table->decimal('quantity', 15, 4);
            $table->decimal('snapshot_unit_price', 15, 2)->default(0);
            $table->decimal('subtotal_cost', 15, 2)->default(0);
            $table->string('notes', 255)->nullable();
            $table->timestamps();

            $table->unique(['product_id', 'ingredient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_recipes');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
        Schema::dropIfExists('inventory');
        Schema::dropIfExists('ingredients');
        Schema::dropIfExists('unit_conversions');
        Schema::dropIfExists('ingredient_units');
        Schema::dropIfExists('ingredient_categories');
        Schema::dropIfExists('suppliers');
    }
};
