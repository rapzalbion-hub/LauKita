<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_schedule_id')->constrained('production_schedules')->cascadeOnDelete();
            $table->string('stage_code', 50);
            $table->string('stage_name', 120);
            $table->integer('sort_order')->default(1);
            $table->boolean('is_completed')->default(false)->index();
            $table->foreignId('completed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('completed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['production_schedule_id', 'stage_code']);
        });

        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->string('purchase_number', 40)->unique();
            $table->date('purchase_date')->index();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('purchased_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('payment_method', 50)->default('tunai');
            $table->string('receipt_photo_path', 255)->nullable();
            $table->string('payment_proof_path', 255)->nullable();
            $table->string('status', 30)->default('completed')->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('purchase_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->cascadeOnDelete();
            $table->foreignId('ingredient_id')->constrained('ingredients')->restrictOnDelete();
            $table->foreignId('ingredient_unit_id')->nullable()->constrained('ingredient_units')->nullOnDelete();
            $table->decimal('quantity', 15, 3);
            $table->decimal('unit_price', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->timestamps();
        });

        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $table->string('movement_type', 40)->index();
            $table->decimal('quantity', 15, 3);
            $table->decimal('stock_before', 15, 3)->default(0);
            $table->decimal('stock_after', 15, 3)->default(0);
            $table->decimal('unit_cost', 15, 2)->default(0);
            $table->string('reference_type', 120)->nullable();
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['reference_type', 'reference_id']);
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('expense_number', 40)->unique();
            $table->date('expense_date')->index();
            $table->string('category', 60)->index();
            $table->string('title', 150);
            $table->decimal('amount', 15, 2);
            $table->string('payment_method', 50)->default('tunai');
            $table->foreignId('purchase_id')->nullable()->constrained('purchases')->nullOnDelete();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('proof_path', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('employee_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('task_type', 50)->default('umum')->index();
            $table->foreignId('assigned_to')->constrained('users')->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->date('task_date')->index();
            $table->timestamp('deadline_at')->nullable();
            $table->string('priority', 30)->default('normal')->index();
            $table->string('status', 30)->default('pending')->index();
            $table->text('description')->nullable();
            $table->text('employee_notes')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('task_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_task_id')->constrained('employee_tasks')->cascadeOnDelete();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('file_path', 255);
            $table->string('file_name', 150)->nullable();
            $table->string('caption', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('daily_ingredient_checklists', function (Blueprint $table) {
            $table->id();
            $table->date('production_date')->index();
            $table->foreignId('ingredient_id')->constrained('ingredients')->cascadeOnDelete();
            $table->decimal('required_quantity', 15, 3)->default(0);
            $table->decimal('available_stock', 15, 3)->default(0);
            $table->decimal('shortage_quantity', 15, 3)->default(0);
            $table->boolean('is_checked')->default(false);
            $table->string('shopping_status', 40)->default('tersedia');
            $table->foreignId('assigned_buyer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['production_date', 'ingredient_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_ingredient_checklists');
        Schema::dropIfExists('task_attachments');
        Schema::dropIfExists('employee_tasks');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('purchase_items');
        Schema::dropIfExists('purchases');
        Schema::dropIfExists('production_tasks');
    }
};
