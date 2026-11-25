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
        Schema::table('fines', function (Blueprint $table) {
            $table->string('payment_proof')->nullable()->after('proof_image');
            $table->text('payment_rejected_reason')->nullable()->after('payment_proof');
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('fines', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'payment_rejected_reason']);
        });
    }
};
