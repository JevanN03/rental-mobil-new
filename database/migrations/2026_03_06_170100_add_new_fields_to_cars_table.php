<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan perubahan pada migrasi ini.
     */
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->string('name')->nullable()->after('id');
            $table->string('model')->nullable()->after('brand');
            $table->string('color')->nullable()->after('type');
            $table->string('fuel_type')->default('Bensin')->after('transmission');
            $table->integer('capacity')->default(5)->after('fuel_type');
            $table->decimal('price_per_hour', 10, 2)->nullable()->after('price_per_day');
            $table->dropColumn('year');
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->integer('year')->after('transmission');
            $table->dropColumn(['name', 'model', 'color', 'fuel_type', 'capacity', 'price_per_hour']);
        });
    }
};
