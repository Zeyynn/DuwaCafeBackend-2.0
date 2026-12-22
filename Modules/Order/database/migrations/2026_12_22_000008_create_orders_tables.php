<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const STATUSES = ['pending', 'confirmed', 'preparing', 'ready', 'served', 'cancelled'];

    public function up(): void
    {
        // Everything on the receipt is copied here, so later menu or settings changes never alter it.
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique();
            // guests are users with is_guest = true, so user_id is always set
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('dining_table_id')->constrained('dining_tables')->restrictOnDelete();
            $table->string('table_label', 20);
            $table->enum('status', self::STATUSES)->default('pending');
            $table->unsignedInteger('subtotal_sen');
            $table->unsignedInteger('points_redeemed')->default(0);
            $table->unsignedInteger('points_discount_sen')->default(0);
            $table->unsignedInteger('total_sen');
            $table->decimal('sst_rate', 5, 2)->default(0);
            $table->unsignedInteger('sst_sen')->default(0); // already inside total_sen
            $table->unsignedInteger('points_earned')->default(0);
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable()->index();
            $table->timestamp('served_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('menu_item_id')->nullable()->constrained('menu_items')->nullOnDelete();
            $table->string('name');
            $table->enum('temperature', ['none', 'hot', 'iced'])->default('none');
            $table->unsignedInteger('unit_price_sen'); // iced extra already added
            $table->unsignedSmallInteger('quantity');
            $table->unsignedInteger('line_total_sen');
            $table->string('notes')->nullable();
            $table->timestamps();
        });

        // Rows are only ever added.
        Schema::create('order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->enum('from_status', self::STATUSES)->nullable();
            $table->enum('to_status', self::STATUSES);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('note')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_status_logs');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
