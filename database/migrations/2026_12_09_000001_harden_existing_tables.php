<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Cart\Providers\OrderStatus as CartStatus;
use Modules\Menu\Providers\Enums\MenuType;

return new class extends Migration
{
    public function up(): void
    {
        // users: guest checkout + social login (Figma: "Continue as Guest", Facebook/Google/Apple)
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_guest')->default(false)->after('password')->index();
            $table->string('social_provider')->nullable()->after('is_guest');
            $table->string('social_id')->nullable()->after('social_provider');
            $table->unique(['social_provider', 'social_id']);
            $table->string('email')->nullable()->change();
            $table->string('phone_code')->nullable()->change();
            $table->string('phone_number')->nullable()->change();
            $table->string('password')->nullable()->change();
        });

        // menu: Figma shows "*Contains nut", plus Dessert/Drink categories
        Schema::table('menu', function (Blueprint $table) {
            $table->boolean('contains_nut')->default(false)->after('menu_description');
            $table->enum('menu_type', array_column(MenuType::cases(), 'value'))->change();
            $table->index('menu_type');
            $table->index('menu_status');
        });

        // cart: missing FKs / not-null quantity, add checked_out state
        DB::table('cart_menu')->whereNull('quantity')->update(['quantity' => 1]);

        Schema::table('cart', function (Blueprint $table) {
            $table->enum('cart_status', array_column(CartStatus::cases(), 'value'))
                ->default(CartStatus::ACTIVE->value)->change();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
        });

        Schema::table('cart_menu', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(1)->change();
            $table->foreign('cart_id')->references('cart_id')->on('cart')->cascadeOnDelete();
            $table->foreign('menu_id')->references('menu_id')->on('menu')->cascadeOnDelete();
        });

        // role/user_role duplicate spatie/laravel-permission tables, unused, no FKs/PK
        Schema::dropIfExists('user_role');
        Schema::dropIfExists('role');
    }

    public function down(): void
    {
        Schema::create('role', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('user_role', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('role_id');
            $table->timestamps();
        });

        Schema::table('cart_menu', function (Blueprint $table) {
            $table->dropForeign(['cart_id']);
            $table->dropForeign(['menu_id']);
            $table->integer('quantity')->nullable()->change();
        });

        Schema::table('cart', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });

        Schema::table('menu', function (Blueprint $table) {
            $table->dropIndex(['menu_type']);
            $table->dropIndex(['menu_status']);
            $table->dropColumn('contains_nut');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['social_provider', 'social_id']);
            $table->dropIndex(['is_guest']);
            $table->dropColumn(['is_guest', 'social_provider', 'social_id']);
        });
    }
};
