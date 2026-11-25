<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Hapus kolom car_condition_notes dari tabel orders.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('car_condition_notes');
        });
    }

    /**
     * Batalkan perubahan skema pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->text('car_condition_notes')->nullable()->after('car_condition_confirmed');
        });
    }
};
