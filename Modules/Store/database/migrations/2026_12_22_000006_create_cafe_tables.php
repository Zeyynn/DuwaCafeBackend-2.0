<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Always exactly one row, because there is only one cafe.
        Schema::create('cafe_settings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone', 25)->nullable();
            $table->string('email')->nullable();
            $table->string('address', 500);
            $table->boolean('is_accepting_orders')->default(true);
            $table->decimal('sst_rate', 5, 2)->default(6);
            $table->unsignedInteger('iced_extra_sen')->default(100);
            $table->unsignedInteger('earn_sen_per_point')->default(100);
            $table->unsignedInteger('redeem_points')->default(100);
            $table->unsignedInteger('redeem_value_sen')->default(500);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 1 = Monday to 7 = Sunday
        Schema::create('opening_hours', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('weekday')->unique();
            $table->time('opens_at')->nullable();
            $table->time('closes_at')->nullable();
            $table->boolean('is_closed')->default(false);
            $table->timestamps();
        });

        Schema::create('cafe_closures', function (Blueprint $table) {
            $table->id();
            $table->date('starts_on');
            $table->date('ends_on'); // same as starts_on for a single day
            $table->string('reason');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['starts_on', 'ends_on']);
        });

        Schema::create('dining_tables', function (Blueprint $table) {
            $table->id();
            $table->string('label', 20)->unique();
            $table->string('qr_token', 64)->unique(); // random, never the id or label
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Contact details as shown on the website's contact page.
        DB::table('cafe_settings')->insert([
            'name' => 'Duwa Delights',
            'phone' => '+60125673747',
            'email' => 'duwadelights@gmail.com',
            'address' => 'No 7, 0, Jalan 3/4c, Desa Melawati, 53100 Kuala Lumpur, Wilayah Persekutuan Kuala Lumpur',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // The hours stay empty until the superadmin fills them in.
        foreach (range(1, 7) as $weekday) {
            DB::table('opening_hours')->insert([
                'weekday' => $weekday,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        Schema::dropIfExists('stores');
    }

    /**
     * One way: cafe_settings replaces the stores table.
     * To go back, check out the older code and run migrate:fresh.
     */
    public function down(): void
    {
        throw new RuntimeException('This migration cannot be rolled back. Use migrate:fresh instead.');
    }
};
