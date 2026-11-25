<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan perubahan pada migrasi ini.
     */
    public function up(): void
    {
        // 1. Ganti peran pengguna dari 'customer' menjadi 'penyewa'.
        DB::table('users')->where('role', 'customer')->update(['role' => 'penyewa']);

        // 2. Tetapkan 'penyewa' sebagai nilai bawaan kolom role.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('penyewa')->change();
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        // 1. Pulihkan peran 'customer' pada pengguna dengan peran 'penyewa'.
        DB::table('users')->where('role', 'penyewa')->update(['role' => 'customer']);

        // 2. Pulihkan nilai bawaan 'customer' pada kolom role.
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->change();
        });
    }
};
