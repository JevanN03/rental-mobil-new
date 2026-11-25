<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_condition_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('car_condition_id')->constrained()->onDelete('cascade');
            $table->string('photo_path');
            $table->string('caption', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_condition_photos');
    }
};
