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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('plate_number')->unique();
            $table->string('brand');
            $table->string('type');
            $table->string('transmission'); // AT, MT
            $table->integer('year');
            $table->decimal('price_per_day', 10, 2);
            $table->string('status')->default('available'); // available, booked, rented, maintenance
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
