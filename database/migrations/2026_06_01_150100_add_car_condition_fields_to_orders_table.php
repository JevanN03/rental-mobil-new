<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom konfirmasi kondisi mobil ke tabel orders.
     * Data konfirmasi penyewa sekarang disimpan di sini, bukan di car_conditions.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('car_condition_id')->nullable()->after('address')
                  ->constrained('car_conditions')->nullOnDelete();
            $table->boolean('car_condition_confirmed')->default(false)->after('car_condition_id');
            $table->text('car_condition_notes')->nullable()->after('car_condition_confirmed');
            $table->timestamp('car_condition_confirmed_at')->nullable()->after('car_condition_notes');
        });
    }

    /**
     * Hapus kolom konfirmasi saat migrasi dibatalkan.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['car_condition_id']);
            $table->dropColumn([
                'car_condition_id',
                'car_condition_confirmed',
                'car_condition_notes',
                'car_condition_confirmed_at',
            ]);
        });
    }
};
