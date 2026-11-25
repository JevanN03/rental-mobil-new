<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Driver;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_install_seeds_without_local_uploads_or_shared_passwords(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $customer = User::where('email', 'customer@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertNotEmpty($admin->password);
        $this->assertNotSame($admin->password, $customer->password);
        $this->assertFalse(Hash::check('password', $admin->password));
        $this->assertSame(3, Car::count());
        $this->assertSame(1, Driver::count());
        $this->assertGreaterThan(0, Order::count());
        $this->assertFalse(Car::whereNotNull('image_path')->exists());
        $this->assertFalse(Driver::whereNotNull('image_path')->exists());
        $this->assertFalse(Order::whereNotNull('identity_doc_path')->exists());
        $this->assertFalse(Order::whereNotNull('payment_proof_dp')->exists());
        $this->assertFalse(Order::whereNotNull('payment_proof_rest')->exists());

        $this->withoutVite()->get('/')->assertOk();
    }

    public function test_reseeding_preserves_an_existing_users_password(): void
    {
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $admin->password = 'local-test-password';
        $admin->save();
        $passwordHash = $admin->password;

        $this->seed(DatabaseSeeder::class);

        $this->assertSame($passwordHash, $admin->fresh()->password);
        $this->assertDatabaseCount('users', 2);
    }
}
