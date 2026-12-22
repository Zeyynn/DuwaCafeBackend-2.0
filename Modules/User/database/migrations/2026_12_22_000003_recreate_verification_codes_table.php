<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Codes last ten minutes, so the old rows are not worth converting.
     */
    public function up(): void
    {
        Schema::dropIfExists('verification_codes');

        Schema::create('verification_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('channel', ['email', 'phone']);
            $table->string('code_hash');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'channel']);
        });
    }

    /**
     * One way: codes are now stored hashed.
     * To go back, check out the older code and run migrate:fresh.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back. Use migrate:fresh instead.');
    }
};
