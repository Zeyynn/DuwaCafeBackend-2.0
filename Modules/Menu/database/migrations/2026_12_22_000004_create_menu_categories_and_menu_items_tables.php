<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * The old fixed menu types, as rows the superadmin can rename, reorder or add to.
     * The slugs are the old menu_type values.
     */
    private const CATEGORIES = [
        'pizza' => 'Sourdough Pizza',
        'pasta' => 'Pasta',
        'toast' => 'Toast',
        'all_day' => 'All Day',
        'bites' => 'Bites',
        'dessert' => 'Dessert',
        'etcetera' => 'Et Cetera',
        'soup' => 'Soup',
        'drink' => 'Drink',
        'espresso' => 'Espresso',
        'frappe' => 'Frappe',
        'non-coffee' => 'Non-Coffee',
    ];

    public function up(): void
    {
        Schema::create('menu_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->smallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('menu_categories')->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('temperature_option', ['none', 'hot_only', 'iced_only', 'hot_or_iced'])->default('none');
            // SST included. For hot_or_iced this is the hot price; iced adds cafe_settings.iced_extra_sen.
            $table->unsignedInteger('price_sen');
            $table->boolean('contains_nut')->default(false);
            $table->boolean('is_available')->default(true); // the chef's switch
            $table->enum('status', ['active', 'inactive'])->default('inactive');
            $table->smallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status', 'sort_order']);
        });

        $order = 0;
        foreach (self::CATEGORIES as $slug => $name) {
            DB::table('menu_categories')->insert([
                'name' => $name,
                'slug' => $slug,
                'sort_order' => ++$order,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $categoryIds = DB::table('menu_categories')->pluck('id', 'slug');

        // Ids stay the same, so the photos in the media table stay attached.
        DB::table('menu')->orderBy('menu_id')->each(fn ($item) => DB::table('menu_items')->insert([
            'id' => $item->menu_id,
            'category_id' => $categoryIds[$item->menu_type],
            'name' => $item->menu_name,
            'slug' => $item->menu_slug,
            'description' => $item->menu_description,
            'price_sen' => (int) round($item->menu_price_cents), // already held sen
            'contains_nut' => $item->contains_nut,
            'status' => $item->menu_status,
            'created_at' => $item->created_at,
            'updated_at' => $item->updated_at,
        ]));

        Schema::drop('menu');
    }

    /**
     * One way: the menu table is converted and dropped.
     * To go back, check out the older code and run migrate:fresh.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back. Use migrate:fresh instead.');
    }
};
