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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_proof_dp')->nullable()->after('payment_status');
            $table->string('payment_proof_rest')->nullable()->after('payment_proof_dp');
            $table->text('payment_rejected_reason')->nullable()->after('payment_proof_rest');
            $table->dateTime('payment_deadline')->nullable()->after('payment_rejected_reason');

            $table->dropColumn(['snap_token_dp', 'snap_token_rest']);
        });
    }

    /**
     * Batalkan perubahan pada migrasi ini.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('snap_token_dp')->nullable();
            $table->string('snap_token_rest')->nullable();

            $table->dropColumn([
                'payment_proof_dp',
                'payment_proof_rest',
                'payment_rejected_reason',
                'payment_deadline',
            ]);
        });
    }
};
