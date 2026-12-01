<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Restrukturisasi tabel car_conditions:
     * - Hapus relasi ke orders (order_id)
     * - Tambah relasi ke cars (car_id) — satu mobil bisa punya banyak catatan kondisi
     * - Hapus kolom approval yang dipindah ke tabel orders
     */
    public function up(): void
    {
        // 1. Bersihkan sisa-sisa kegagalan migrasi sebelumnya jika ada
        if (Schema::hasColumn('car_conditions', 'car_id')) {
            try {
                Schema::table('car_conditions', function (Blueprint $table) {
                    $table->dropForeign(['car_id']);
                });
            } catch (\Exception $e) {}
            try {
                Schema::table('car_conditions', function (Blueprint $table) {
                    $table->dropColumn('car_id');
                });
            } catch (\Exception $e) {}
        }

        // 2. Izinkan car_id kosong hingga data mobil dari pesanan lama selesai disalin.
        Schema::table('car_conditions', function (Blueprint $table) {
            $table->foreignId('car_id')->nullable()->after('id')->constrained('cars')->onDelete('cascade');
        });

        // 3. Pindahkan data dan hapus order_id hanya jika kolom tersebut masih tersedia.
        if (Schema::hasColumn('car_conditions', 'order_id')) {
            // Salin data car_id dari tabel orders berdasarkan relasi order_id yang ada
            if (DB::getDriverName() === 'sqlite') {
                $conditions = DB::table('car_conditions')->whereNotNull('order_id')->get();
                foreach ($conditions as $cond) {
                    $order = DB::table('orders')->where('id', $cond->order_id)->first();
                    if ($order && isset($order->car_id)) {
                        DB::table('car_conditions')->where('id', $cond->id)->update(['car_id' => $order->car_id]);
                    }
                }
            } else {
                DB::table('car_conditions')
                    ->join('orders', 'car_conditions.order_id', '=', 'orders.id')
                    ->update(['car_conditions.car_id' => DB::raw('orders.car_id')]);
            }

            // Hapus kunci asing terlebih dahulu sebelum indeks unik dan kolom order_id.
            try {
                Schema::table('car_conditions', function (Blueprint $table) {
                    $table->dropForeign(['order_id']);
                });
            } catch (\Throwable $e) {}

            try {
                Schema::table('car_conditions', function (Blueprint $table) {
                    $table->dropUnique(['order_id']);
                });
            } catch (\Throwable $e) {}

            Schema::table('car_conditions', function (Blueprint $table) {
                $table->dropColumn('order_id');
            });
        }

        // 4. Bersihkan kolom approval jika masih ada
        Schema::table('car_conditions', function (Blueprint $table) {
            $columnsToDrop = [];
            if (Schema::hasColumn('car_conditions', 'approval_status')) {
                $columnsToDrop[] = 'approval_status';
            }
            if (Schema::hasColumn('car_conditions', 'renter_notes')) {
                $columnsToDrop[] = 'renter_notes';
            }
            if (Schema::hasColumn('car_conditions', 'approved_at')) {
                $columnsToDrop[] = 'approved_at';
            }
            if (count($columnsToDrop) > 0) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }

    /**
     * Pulihkan struktur tabel sebelumnya.
     */
    public function down(): void
    {
        Schema::table('car_conditions', function (Blueprint $table) {
            // Kembalikan kolom approval
            $table->string('approval_status')->default('pending_approval')->after('admin_notes');
            $table->text('renter_notes')->nullable()->after('approval_status');
            $table->timestamp('approved_at')->nullable()->after('renter_notes');

            // Kembalikan order_id sebagai nullable dulu
            $table->foreignId('order_id')->nullable()->after('id')->constrained('orders')->onDelete('cascade');
        });

        // Salin kembali data order_id dari tabel orders
        if (DB::getDriverName() === 'sqlite') {
            $conditions = DB::table('car_conditions')->get();
            foreach ($conditions as $cond) {
                $order = DB::table('orders')->where('car_condition_id', $cond->id)->first();
                if ($order) {
                    DB::table('car_conditions')->where('id', $cond->id)->update(['order_id' => $order->id]);
                }
            }
        } else {
            DB::table('car_conditions')
                ->join('orders', 'orders.car_condition_id', '=', 'car_conditions.id')
                ->update(['car_conditions.order_id' => DB::raw('orders.id')]);
        }

        Schema::table('car_conditions', function (Blueprint $table) {
            // Hapus car_id
            $table->dropForeign(['car_id']);
            $table->dropColumn('car_id');
        });
    }
};
