<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('service_type')->default('lepas_kunci')->after('notes'); // lepas_kunci, dengan_sopir
            $table->string('rent_type')->default('harian')->after('service_type'); // harian, jam
            $table->text('pickup_location')->nullable()->after('rent_type');
            $table->string('identity_doc_path')->nullable()->after('pickup_location');
            $table->integer('age')->nullable()->after('identity_doc_path');
            $table->text('address')->nullable()->after('age');
            $table->decimal('down_payment', 10, 2)->default(0)->after('total_price');
            $table->decimal('remaining_payment', 10, 2)->default(0)->after('down_payment');
            $table->decimal('driver_cost', 10, 2)->default(0)->after('remaining_payment');
            $table->decimal('car_cost', 10, 2)->default(0)->after('driver_cost');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'service_type', 'rent_type', 'pickup_location',
                'identity_doc_path', 'age', 'address',
                'down_payment', 'remaining_payment', 'driver_cost', 'car_cost'
            ]);
        });
    }
};
