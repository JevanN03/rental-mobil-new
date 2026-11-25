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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('license_number')->unique();
            $table->string('status')->default('available'); // available, booked
            $table->string('image_path')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
