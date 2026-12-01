<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\MySqlConnection;
use Illuminate\Database\Schema\Grammars\MySqlGrammar;
use Illuminate\Database\Schema\MySqlBuilder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;
use Tests\TestCase;

class DeploymentReadinessFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_restructure_car_conditions_migration_drops_foreign_key_before_unique_index_on_mysql(): void
    {
        $executedSql = [];

        $fakeConnection = new class(static fn () => new PDO('sqlite::memory:'), 'rental_mobil', '', ['driver' => 'mysql'], $executedSql) extends MySqlConnection {
            public array $log;

            public function __construct($pdo, $database, $tablePrefix, array $config, array &$log)
            {
                parent::__construct($pdo, $database, $tablePrefix, $config);
                $this->log = &$log;
                $this->setSchemaGrammar(new MySqlGrammar($this));
            }

            public function getSchemaBuilder(): MySqlBuilder
            {
                return new class($this) extends MySqlBuilder {
                    public function hasColumn($table, $column): bool
                    {
                        return $table === 'car_conditions' && $column === 'order_id';
                    }
                };
            }

            public function statement($query, $bindings = []): bool
            {
                $this->log[] = $query;
                return true;
            }

            public function affectingStatement($query, $bindings = []): int
            {
                $this->log[] = $query;
                return 0;
            }
        };

        $defaultConnection = DB::getDefaultConnection();
        DB::purge('mysql_migration_test');
        app('db')->extend('mysql_migration_test', static fn () => $fakeConnection);
        config(['database.connections.mysql_migration_test' => ['driver' => 'mysql_migration_test']]);
        DB::setDefaultConnection('mysql_migration_test');
        Schema::clearResolvedInstances();

        try {
            $migration = require database_path('migrations/2026_06_01_150000_restructure_car_conditions_table.php');
            $migration->up();
        } finally {
            DB::setDefaultConnection($defaultConnection);
            Schema::clearResolvedInstances();
        }

        $dropFkPos = null;
        $dropUniquePos = null;
        $dropColPos = null;

        foreach ($executedSql as $index => $sql) {
            if (str_contains($sql, 'drop foreign key `car_conditions_order_id_foreign`')) {
                $dropFkPos = $index;
            }
            if (str_contains($sql, 'drop index `car_conditions_order_id_unique`')) {
                $dropUniquePos = $index;
            }
            if (str_contains($sql, 'drop `order_id`')) {
                $dropColPos = $index;
            }
        }

        $this->assertNotNull($dropFkPos, 'Perintah drop foreign key order_id harus dieksekusi.');
        $this->assertNotNull($dropUniquePos, 'Perintah drop unique index order_id harus dieksekusi.');
        $this->assertNotNull($dropColPos, 'Perintah drop kolom order_id harus dieksekusi.');
        $this->assertLessThan($dropUniquePos, $dropFkPos, 'Foreign key harus dihapus sebelum unique index pada MySQL/MariaDB.');
        $this->assertLessThan($dropColPos, $dropUniquePos, 'Unique index harus dihapus sebelum kolom order_id.');
    }

    public function test_admin_dashboard_loads_and_orders_fleet_statuses_correctly(): void
    {
        $this->withoutVite();

        $admin = User::factory()->create(['role' => 'admin']);

        $statuses = [
            'inactive' => 'DK 1004 DD',
            'maintenance' => 'DK 1003 CC',
            'rented' => 'DK 1002 BB',
            'available' => 'DK 1001 AA',
        ];

        foreach ($statuses as $status => $plate) {
            Car::create([
                'name' => 'Unit ' . ucfirst($status),
                'brand' => 'Toyota',
                'type' => 'MPV',
                'year' => '2024',
                'transmission' => 'AT',
                'fuel_type' => 'Bensin',
                'capacity' => 7,
                'price_per_day' => 350000,
                'plate_number' => $plate,
                'status' => $status,
            ]);
        }

        $response = $this->actingAs($admin)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertViewHas('carsStatus', function ($cars) {
            return $cars->pluck('status')->all() === ['available', 'rented', 'maintenance', 'inactive'];
        });
    }

    public function test_trusted_proxies_honors_private_proxy_headers_and_blocks_public_spoofing_by_default(): void
    {
        $this->withoutVite();

        // 1. Reverse proxy internal (mis. Nginx/Coolify/Load Balancer VPC) diteruskan sebagai HTTPS dan IP asli klien.
        $this->withServerVariables([
            'REMOTE_ADDR' => '10.0.0.5',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.42',
        ])->get('http://localhost/terms')->assertOk();

        $this->assertTrue(request()->isSecure());
        $this->assertSame('203.0.113.42', request()->ip());

        // 2. Klien publik langsung tidak dapat memalsukan header X-Forwarded-* saat TRUSTED_PROXIES bawaan digunakan.
        $this->withServerVariables([
            'REMOTE_ADDR' => '198.51.100.99',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.42',
        ])->get('http://localhost/terms')->assertOk();

        $this->assertFalse(request()->isSecure());
        $this->assertSame('198.51.100.99', request()->ip());

        // 3. Jika TRUSTED_PROXIES=* diaktifkan (mis. di balik Cloudflare), proxy publik dipercaya.
        config(['trustedproxy.proxies' => '*']);

        $this->withServerVariables([
            'REMOTE_ADDR' => '198.51.100.99',
            'HTTP_X_FORWARDED_PROTO' => 'https',
            'HTTP_X_FORWARDED_FOR' => '203.0.113.42',
        ])->get('http://localhost/terms')->assertOk();

        $this->assertTrue(request()->isSecure());
        $this->assertSame('203.0.113.42', request()->ip());
    }
}
