<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('recipe_is_active')->default(false)->index();
        });

        Schema::create('product_recipe_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version_number');
            $table->json('snapshot');
            $table->string('status', 20)->default('active')->index();
            $table->text('change_reason')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->unique(['product_id', 'version_number']);
            $table->index(['product_id', 'status']);
        });

        Schema::create('recipe_change_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('based_on_version_id')->nullable()->constrained('product_recipe_versions')->nullOnDelete();
            $table->json('proposed_items');
            $table->decimal('proposed_additional_cost', 15, 2)->default(0);
            $table->text('reason');
            $table->string('status', 20)->default('pending')->index();
            $table->text('review_notes')->nullable();
            $table->foreignId('submitted_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['product_id', 'status']);
        });

        foreach (DB::table('products')->orderBy('id')->get() as $product) {
            $items = DB::table('product_recipes')->where('product_id', $product->id)->orderBy('ingredient_id')->get()->map(fn ($item) => [
                'ingredient_id' => (int) $item->ingredient_id,
                'ingredient_unit_id' => $item->ingredient_unit_id ? (int) $item->ingredient_unit_id : null,
                'quantity' => (float) $item->quantity,
                'snapshot_unit_price' => (float) $item->snapshot_unit_price,
                'subtotal_cost' => (float) $item->subtotal_cost,
                'notes' => $item->notes,
            ])->values()->all();

            if ($items === []) {
                DB::table('products')->where('id', $product->id)->update(['recipe_is_active' => false]);

                continue;
            }

            DB::table('product_recipe_versions')->insert([
                'product_id' => $product->id,
                'version_number' => 1,
                'snapshot' => json_encode(['additional_cost' => (float) $product->additional_cost, 'items' => $items], JSON_THROW_ON_ERROR),
                'status' => 'active',
                'change_reason' => 'Versi awal saat sistem versioning resep diterapkan.',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            DB::table('products')->where('id', $product->id)->update(['recipe_is_active' => true]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_change_proposals');
        Schema::dropIfExists('product_recipe_versions');
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['recipe_is_active']);
            $table->dropColumn('recipe_is_active');
        });
    }
};
