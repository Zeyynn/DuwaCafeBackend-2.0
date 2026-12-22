<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The MyPoint ledger. Rows are only ever added; users.points_balance is a copy
     * of the latest balance_after.
     */
    public function up(): void
    {
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->restrictOnDelete();
            $table->enum('type', ['earn', 'redeem', 'earn_reversal', 'redeem_return', 'adjust']);
            $table->integer('points'); // signed: negative for redeem
            $table->integer('balance_after');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('note')->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['user_id', 'created_at']);
            $table->unique(['order_id', 'type']); // an order cannot earn or redeem twice
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
