<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan perubahan pada migrasi ini.
     * Seragamkan nilai kondisi menjadi 'baik' atau 'ada_catatan'.
     */
    public function up(): void
    {
        // Sesuaikan data lama terlebih dahulu agar memenuhi batasan nilai yang baru.
        DB::statement("UPDATE car_conditions SET exterior_condition = 'ada_catatan' WHERE exterior_condition NOT IN ('baik')");
        DB::statement("UPDATE car_conditions SET interior_condition = 'ada_catatan' WHERE interior_condition NOT IN ('baik')");
        DB::statement("UPDATE car_conditions SET tire_condition = 'ada_catatan' WHERE tire_condition NOT IN ('baik')");
        DB::statement("UPDATE car_conditions SET engine_condition = 'ada_catatan' WHERE engine_condition NOT IN ('baik')");

        // Batasi pilihan nilai setelah data lama selesai disesuaikan.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE car_conditions MODIFY exterior_condition ENUM('baik', 'ada_catatan') NOT NULL DEFAULT 'baik'");
            DB::statement("ALTER TABLE car_conditions MODIFY interior_condition ENUM('baik', 'ada_catatan') NOT NULL DEFAULT 'baik'");
            DB::statement("ALTER TABLE car_conditions MODIFY tire_condition ENUM('baik', 'ada_catatan') NOT NULL DEFAULT 'baik'");
            DB::statement("ALTER TABLE car_conditions MODIFY engine_condition ENUM('baik', 'ada_catatan') NOT NULL DEFAULT 'baik'");
        }
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement("ALTER TABLE car_conditions MODIFY exterior_condition ENUM('baik', 'lecet_ringan', 'rusak') NOT NULL DEFAULT 'baik'");
            DB::statement("ALTER TABLE car_conditions MODIFY interior_condition ENUM('baik', 'kotor_ringan', 'rusak') NOT NULL DEFAULT 'baik'");
            DB::statement("ALTER TABLE car_conditions MODIFY tire_condition ENUM('baik', 'aus_ringan', 'perlu_ganti') NOT NULL DEFAULT 'baik'");
            DB::statement("ALTER TABLE car_conditions MODIFY engine_condition ENUM('baik', 'ada_catatan', 'bermasalah') NOT NULL DEFAULT 'baik'");
        }
    }
};
