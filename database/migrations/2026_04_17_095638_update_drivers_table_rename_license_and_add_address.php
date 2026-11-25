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
        Schema::table('drivers', function (Blueprint $table) {
            $table->renameColumn('license_number', 'nik');
            $table->text('address')->nullable()->after('phone');
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->renameColumn('nik', 'license_number');
            $table->dropColumn('address');
        });
    }
};
