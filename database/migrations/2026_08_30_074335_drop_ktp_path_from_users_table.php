<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom ktp_path yang tidak digunakan pada tabel users.
     * Dokumen identitas penyewa disimpan per-transaksi di orders.identity_doc_path.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('ktp_path');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('ktp_path')->nullable()->after('address');
        });
    }
};
