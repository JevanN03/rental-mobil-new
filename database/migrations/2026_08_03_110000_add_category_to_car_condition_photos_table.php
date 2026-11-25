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
        Schema::table('car_condition_photos', function (Blueprint $table) {
            if (!Schema::hasColumn('car_condition_photos', 'category')) {
                $table->enum('category', ['eksterior', 'interior', 'ban', 'mesin'])->default('eksterior')->after('car_condition_id');
            }
        });

        // Gunakan tipe teks agar keterangan tiap foto dapat memuat catatan inspeksi yang rinci.
        Schema::table('car_condition_photos', function (Blueprint $table) {
            $table->text('caption')->nullable()->change();
        });

        // Izinkan kolom daftar periksa lama dikosongkan.
        Schema::table('car_conditions', function (Blueprint $table) {
            $table->string('exterior_condition')->nullable()->change();
            $table->string('interior_condition')->nullable()->change();
            $table->string('tire_condition')->nullable()->change();
            $table->string('engine_condition')->nullable()->change();
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('car_condition_photos', function (Blueprint $table) {
            if (Schema::hasColumn('car_condition_photos', 'category')) {
                $table->dropColumn('category');
            }
        });

        Schema::table('car_condition_photos', function (Blueprint $table) {
            $table->string('caption', 100)->nullable()->change();
        });

        Schema::table('car_conditions', function (Blueprint $table) {
            $table->string('exterior_condition')->default('baik')->change();
            $table->string('interior_condition')->default('baik')->change();
            $table->string('tire_condition')->default('baik')->change();
            $table->string('engine_condition')->default('baik')->change();
        });
    }
};
