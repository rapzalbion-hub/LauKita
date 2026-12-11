<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_quality_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('checked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('quantity_matches')->default(false);
            $table->boolean('package_matches')->default(false);
            $table->boolean('food_complete')->default(false);
            $table->boolean('packaging_clean')->default(false);
            $table->boolean('no_damaged_or_missing_food')->default(false);
            $table->text('notes')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('order_quality_checks'); }
};
