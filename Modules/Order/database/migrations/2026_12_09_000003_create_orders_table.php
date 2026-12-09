<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Order\Enums\OrderStatus;
use Modules\Order\Enums\OrderType;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            // guests are users with is_guest = true, so user_id is always set
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('store_id')->constrained('stores')->restrictOnDelete();
            $table->unsignedBigInteger('cart_id')->nullable();
            $table->foreign('cart_id')->references('cart_id')->on('cart')->nullOnDelete();

            $table->enum('order_type', array_column(OrderType::cases(), 'value'));
            $table->enum('status', array_column(OrderStatus::cases(), 'value'))
                ->default(OrderStatus::Pending->value);

            // pickup window ("Today, 17 Mar 2024 04:00 AM to 04:30 PM")
            $table->timestamp('pickup_from')->nullable();
            $table->timestamp('pickup_until')->nullable();

            // delivery address snapshot
            $table->string('delivery_address')->nullable();
            $table->string('delivery_city')->nullable();
            $table->string('delivery_state')->nullable();
            $table->string('delivery_postcode', 10)->nullable();
            $table->string('contact_phone')->nullable();

            // money in RM
            $table->decimal('subtotal', 10, 2);
            $table->decimal('sst_rate', 5, 2)->default(0);
            $table->decimal('sst_amount', 10, 2)->default(0);
            $table->decimal('delivery_fee', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            $table->decimal('points_earned', 8, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['store_id', 'status']);
            $table->index('created_at'); // sales report by day
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->unsignedBigInteger('menu_id')->nullable();
            $table->foreign('menu_id')->references('menu_id')->on('menu')->nullOnDelete();
            // snapshot so history survives menu edits
            $table->string('name');
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('line_total', 10, 2);
            $table->string('notes')->nullable();
            $table->timestamps();

            $table->index('order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
