<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('production_date')->unique();
            $table->integer('max_box_capacity')->default(300);
            $table->integer('booked_boxes')->default(0);
            $table->integer('max_tumpeng_capacity')->default(10);
            $table->integer('booked_tumpeng')->default(0);
            $table->string('status', 40)->default('scheduled')->index();
            $table->text('kitchen_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('delivery_area_id')->nullable()->constrained('delivery_areas')->nullOnDelete();
            $table->string('customer_name', 150);
            $table->string('customer_whatsapp', 30)->index();
            $table->string('customer_email', 150)->nullable();
            $table->text('delivery_address');
            $table->string('delivery_area_name', 120)->default('Bojonegoro');
            $table->date('delivery_date')->index();
            $table->string('delivery_time', 20)->default('10:00');
            $table->integer('total_boxes')->default(0);
            $table->integer('total_tumpeng')->default(0);
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('shipping_fee', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('dp_percentage', 5, 2)->default(50.00);
            $table->decimal('dp_amount', 15, 2)->default(0);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('refunded_amount', 15, 2)->default(0);
            $table->decimal('remaining_amount', 15, 2)->default(0);
            $table->decimal('total_hpp_snapshot', 15, 2)->default(0);
            $table->string('status', 40)->default('menunggu_dp')->index();
            $table->string('payment_status', 40)->default('belum_bayar')->index();
            $table->text('notes')->nullable();
            $table->text('owner_notes')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('cancellation_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->restrictOnDelete();
            $table->string('product_name', 150);
            $table->string('unit', 40)->default('box');
            $table->boolean('counts_toward_box_capacity')->default(true);
            $table->integer('quantity');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('unit_hpp_snapshot', 15, 2)->default(0);
            $table->decimal('subtotal', 15, 2);
            $table->decimal('total_hpp_snapshot', 15, 2)->default(0);
            $table->json('recipe_snapshot')->nullable();
            $table->string('item_notes', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('order_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->string('status', 40)->index();
            $table->string('label', 120);
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_number', 40)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->timestamp('transaction_date')->useCurrent()->index();
            $table->decimal('amount', 15, 2);
            $table->string('transaction_type', 40)->default('dp')->index();
            $table->string('payment_method', 50)->default('transfer_bank');
            $table->string('sender_bank', 80)->nullable();
            $table->string('proof_path', 255)->nullable();
            $table->string('verification_status', 30)->default('pending')->index();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('refunds', function (Blueprint $table) {
            $table->id();
            $table->string('refund_number', 40)->unique();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->timestamp('cancelled_at')->useCurrent();
            $table->text('reason');
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->integer('days_before_delivery')->default(0);
            $table->decimal('dp_paid_amount', 15, 2)->default(0);
            $table->decimal('refund_percentage', 5, 2)->default(0);
            $table->decimal('refund_amount', 15, 2)->default(0);
            $table->string('status', 30)->default('pending')->index();
            $table->string('refund_method', 50)->nullable();
            $table->string('proof_path', 255)->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refunds');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_status_histories');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('production_schedules');
    }
};
