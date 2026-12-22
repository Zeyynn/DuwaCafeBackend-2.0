<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Check before changing anything, because MySQL cannot undo a half-finished table change.
        $tooLong = DB::table('users')
            ->whereRaw('LENGTH(phone_code) > 5')
            ->orWhereRaw('LENGTH(phone_number) > 20')
            ->pluck('id');

        if ($tooLong->isNotEmpty()) {
            throw new RuntimeException('Fix the phone_code (max 5) or phone_number (max 20) of these users first: '.$tooLong->implode(', '));
        }

        // One person can link several providers, so this moves out of users.
        Schema::create('user_social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('provider', ['google', 'facebook', 'apple']);
            $table->string('provider_user_id');
            $table->timestamps();

            $table->unique(['provider', 'provider_user_id']);
            $table->unique(['user_id', 'provider']);
        });

        DB::table('users')
            ->whereNotNull('social_provider')
            ->whereNotNull('social_id')
            ->orderBy('id')
            ->each(fn ($user) => DB::table('user_social_accounts')->insert([
                'user_id' => $user->id,
                'provider' => strtolower($user->social_provider),
                'provider_user_id' => $user->social_id,
                'created_at' => $user->created_at,
                'updated_at' => $user->updated_at,
            ]));

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['user', 'chef', 'superadmin'])->default('user')->after('password');
            $table->integer('points_balance')->default(0)->after('is_guest');
        });

        DB::table('users')->update(['points_balance' => DB::raw('ROUND(points)')]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['social_provider', 'social_id']);
            $table->dropUnique(['phone_number']);
            $table->dropIndex(['is_guest']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['points', 'social_provider', 'social_id']);
            $table->string('phone_code', 5)->nullable()->change();
            $table->string('phone_number', 20)->nullable()->change();

            // The same local number can exist in two countries.
            $table->unique(['phone_code', 'phone_number']);
            $table->index(['role', 'is_guest']);
        });
    }

    /**
     * One way: points are rounded to whole numbers.
     * To go back, check out the older code and run migrate:fresh.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back. Use migrate:fresh instead.');
    }
};
