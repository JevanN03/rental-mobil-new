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
            $table->string('type')->default('keterlambatan')->after('order_id');
            $table->integer('delay_hours')->nullable()->change();
            $table->text('description')->nullable()->after('amount');
            $table->string('proof_image')->nullable()->after('description');
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('fines', function (Blueprint $table) {
            $table->dropColumn(['type', 'description', 'proof_image']);
            $table->integer('delay_hours')->change();
        });
    }
};
