<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Clears the way for the new structure. The cart, order, payment and points
     * tables are created again by the later 2026_12_22 migrations.
     */
    public function up(): void
    {
        // Test carts are fine to lose; orders, payments and points are not.
        foreach (['orders', 'payments', 'saved_cards', 'point_transactions'] as $table) {
            if (Schema::hasTable($table) && DB::table($table)->exists()) {
                throw new RuntimeException("The {$table} table has rows. Nothing was changed: move or clear them before running this migration.");
            }
        }

        Schema::dropIfExists('point_transactions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('saved_cards');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('cart_menu');
        Schema::dropIfExists('cart');

        // users.role replaces the spatie/laravel-permission tables, which no code uses.
        Schema::dropIfExists('role_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permissions');
    }

    /**
     * One way: the old tables are replaced, not kept.
     * To go back, check out the older code and run migrate:fresh.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back. Use migrate:fresh instead.');
    }
};
