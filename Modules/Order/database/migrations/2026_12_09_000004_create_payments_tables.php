<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Order\Enums\PaymentMethod;
use Modules\Order\Enums\PaymentStatus;

return new class extends Migration
{
    public function up(): void
    {
        // "Save this card for later" - gateway token only, never PAN/CVV
        Schema::create('saved_cards', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('gateway');
            $table->string('gateway_token');
            $table->string('brand')->nullable();
            $table->string('last_four', 4);
            $table->unsignedTinyInteger('exp_month');
            $table->unsignedSmallInteger('exp_year');
            $table->string('holder_name')->nullable();
            $table->boolean('is_default')->default(false);
            $table->timestamps();

            $table->unique(['gateway', 'gateway_token']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->enum('method', array_column(PaymentMethod::cases(), 'value'));
            $table->string('bank_name')->nullable();          // e.g. MAYBANK
            $table->foreignId('saved_card_id')->nullable()->constrained('saved_cards')->nullOnDelete();
            $table->string('card_brand')->nullable();
            $table->string('card_last_four', 4)->nullable();
            $table->string('gateway')->nullable();
            $table->string('gateway_reference')->nullable()->unique();
            $table->decimal('amount', 10, 2);
            $table->enum('status', array_column(PaymentStatus::cases(), 'value'))
                ->default(PaymentStatus::Pending->value);
            $table->text('failure_reason')->nullable();
            $table->timestamp('paid_at')->nullable();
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
