<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_conditions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->onDelete('cascade');
            $table->enum('exterior_condition', ['baik', 'lecet_ringan', 'rusak'])->default('baik');
            $table->enum('interior_condition', ['baik', 'kotor_ringan', 'rusak'])->default('baik');
            $table->enum('tire_condition', ['baik', 'aus_ringan', 'perlu_ganti'])->default('baik');
            $table->enum('engine_condition', ['baik', 'ada_catatan', 'bermasalah'])->default('baik');
            $table->text('admin_notes')->nullable();
            $table->enum('approval_status', ['pending_approval', 'approved', 'approved_with_notes'])->default('pending_approval');
            $table->text('renter_notes')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_conditions');
    }
};
