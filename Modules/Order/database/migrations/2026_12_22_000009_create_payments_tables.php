<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // "Save this card for later": gateway token only, never the card number or CVV
        Schema::create('saved_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('gateway', 50);
            $table->text('gateway_token'); // encrypted
            $table->char('gateway_token_hash', 64); // finds the same card again; the encrypted text differs every time
            $table->string('brand', 30)->nullable();
            $table->char('last_four', 4);
            $table->unsignedTinyInteger('exp_month');
            $table->unsignedSmallInteger('exp_year');
            $table->string('holder_name')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['gateway', 'gateway_token_hash']);
        });

        // One row per attempt
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->enum('method', ['card', 'online_banking', 'points']);
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->unsignedInteger('amount_sen');
            $table->foreignId('saved_card_id')->nullable()->constrained('saved_cards')->nullOnDelete();
            $table->string('bank_name', 100)->nullable();
            $table->string('card_brand', 30)->nullable();
            $table->char('card_last_four', 4)->nullable();
            $table->string('gateway', 50)->nullable();
            $table->string('gateway_reference')->nullable()->unique(); // a repeated webhook cannot pay twice
            $table->text('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('refunded_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('saved_cards');
    }
};
