<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Modules\Engagement\Enums\ContactStatus;
use Modules\Engagement\Enums\ContactTopic;
use Modules\Engagement\Enums\PointTransactionType;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('full_name');
            $table->string('phone');
            $table->string('email');
            $table->enum('topic', array_column(ContactTopic::cases(), 'value'));
            $table->text('message');
            $table->enum('status', array_column(ContactStatus::cases(), 'value'))
                ->default(ContactStatus::New->value);
            $table->timestamps();

            $table->index(['status', 'created_at']);
        });

        // MyPoint ledger; users.points stays as the cached balance
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->enum('type', array_column(PointTransactionType::cases(), 'value'));
            $table->decimal('points', 8, 2);          // signed: negative for redeem
            $table->decimal('balance_after', 8, 2);
            $table->string('note')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
        Schema::dropIfExists('contact_messages');
    }
};
