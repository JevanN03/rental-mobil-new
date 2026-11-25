<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan perubahan pada migrasi ini.
     * Hapus kolom kondisi dan catatan lama karena dokumentasi kini disimpan
     * pada foto masing-masing kategori inspeksi.
     */
    public function up(): void
    {
        Schema::table('car_conditions', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('car_conditions', 'exterior_condition')) {
                $columnsToDrop[] = 'exterior_condition';
            }
            if (Schema::hasColumn('car_conditions', 'interior_condition')) {
                $columnsToDrop[] = 'interior_condition';
            }
            if (Schema::hasColumn('car_conditions', 'tire_condition')) {
                $columnsToDrop[] = 'tire_condition';
            }
            if (Schema::hasColumn('car_conditions', 'engine_condition')) {
                $columnsToDrop[] = 'engine_condition';
            }
            if (Schema::hasColumn('car_conditions', 'admin_notes')) {
                $columnsToDrop[] = 'admin_notes';
            }

            if (count($columnsToDrop) > 0) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('car_conditions', function (Blueprint $table) {
            $table->string('exterior_condition')->nullable();
            $table->string('interior_condition')->nullable();
            $table->string('tire_condition')->nullable();
            $table->string('engine_condition')->nullable();
            $table->text('admin_notes')->nullable();
        });
    }
};
