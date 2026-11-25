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
        Illuminate\Support\Facades\DB::table('car_conditions')->update(['admin_notes' => null]);
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        // Isi catatan yang telah dihapus tidak dapat dipulihkan saat migrasi dibatalkan.
    }
};
