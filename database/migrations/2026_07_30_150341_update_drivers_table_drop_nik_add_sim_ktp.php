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
        if (Schema::hasColumn('drivers', 'nik')) {
            foreach (['drivers_license_number_unique', 'drivers_nik_unique'] as $indexName) {
                try {
                    Schema::table('drivers', function (Blueprint $table) use ($indexName) {
                        $table->dropUnique($indexName);
                    });
                } catch (\Throwable $e) {
                    // Lanjutkan jika operasi ini tidak diperlukan pada skema yang ada.
                }
            }

            Schema::table('drivers', function (Blueprint $table) {
                $table->dropColumn('nik');
            });
        }

        Schema::table('drivers', function (Blueprint $table) {
            $table->string('sim_path')->nullable()->after('image_path');
            $table->string('ktp_path')->nullable()->after('sim_path');
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('nik')->nullable();
            $table->dropColumn(['sim_path', 'ktp_path']);
        });
    }
};
