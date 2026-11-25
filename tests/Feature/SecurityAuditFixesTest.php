<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarCondition;
use App\Models\CarConditionPhoto;
use App\Models\Driver;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_cannot_be_mass_assigned_on_user_model(): void
    {
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $user->refresh();
        $this->assertNotEquals('admin', $user->role);
    }

    public function test_payment_proof_idor_is_blocked_for_other_customers_but_allowed_for_owner_and_admin(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('payment_proofs/proof_dp.jpg', 'fake-image-bytes');

        $owner = User::factory()->create(['role' => 'penyewa']);
        $otherUser = User::factory()->create(['role' => 'penyewa']);
        $admin = User::factory()->create(['role' => 'admin']);

        $car = Car::create([
            'name' => 'Toyota Avanza',
            'brand' => 'Toyota',
            'type' => 'MPV',
            'year' => '2024',
            'transmission' => 'AT',
            'fuel_type' => 'Bensin',
            'capacity' => 7,
            'price_per_day' => 350000,
            'plate_number' => 'DK 1111 AA',
            'status' => 'available',
        ]);

        $order = Order::create([
            'user_id' => $owner->id,
            'car_id' => $car->id,
            'start_date' => now(),
            'end_date' => now()->addDay(),
            'total_price' => 350000,
            'status' => 'pending',
            'payment_status' => 'dp_uploaded',
            'payment_proof_dp' => 'payment_proofs/proof_dp.jpg',
        ]);

        // Penyewa lain tidak berhak melihat berkas ini.
        $this->actingAs($otherUser)
            ->get(route('payment-proof.show', [$order->id, 'dp']))
            ->assertStatus(403);

        // Pemilik pesanan dapat melihat berkas.
        $this->actingAs($owner)
            ->get(route('payment-proof.show', [$order->id, 'dp']))
            ->assertStatus(200);

        // Admin dapat melihat berkas untuk verifikasi.
        $this->actingAs($admin)
            ->get(route('payment-proof.show', [$order->id, 'dp']))
            ->assertStatus(200);
    }

    public function test_car_condition_photo_allows_latest_condition_and_own_order_but_blocks_unauthorized_old_condition(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('car_conditions/old.jpg', 'old-bytes');
        Storage::disk('local')->put('car_conditions/latest.jpg', 'latest-bytes');

        $userA = User::factory()->create(['role' => 'penyewa']);
        $userB = User::factory()->create(['role' => 'penyewa']);

        $car = Car::create([
            'name' => 'Honda Brio',
            'brand' => 'Honda',
            'type' => 'Hatchback',
            'year' => '2023',
            'transmission' => 'AT',
            'fuel_type' => 'Bensin',
            'capacity' => 5,
            'price_per_day' => 250000,
            'plate_number' => 'DK 2222 BB',
            'status' => 'available',
        ]);

        $oldCondition = CarCondition::create(['car_id' => $car->id]);
        $oldPhoto = CarConditionPhoto::create([
            'car_condition_id' => $oldCondition->id,
            'category' => 'eksterior',
            'photo_path' => 'car_conditions/old.jpg',
        ]);

        $latestCondition = CarCondition::create(['car_id' => $car->id]);
        $latestPhoto = CarConditionPhoto::create([
            'car_condition_id' => $latestCondition->id,
            'category' => 'eksterior',
            'photo_path' => 'car_conditions/latest.jpg',
        ]);

        // Pesanan lama milik penyewa B mengacu pada inspeksi sebelumnya.
        Order::create([
            'user_id' => $userB->id,
            'car_id' => $car->id,
            'car_condition_id' => $oldCondition->id,
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDays(4),
            'total_price' => 250000,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        // Penyewa A tidak berhak mengakses foto inspeksi lama milik penyewa B.
        $this->actingAs($userA)
            ->get(route('car-condition-photo.show', $oldPhoto->id))
            ->assertStatus(403);

        // Penyewa B dapat membuka foto inspeksi yang terkait dengan pesanannya sendiri.
        $this->actingAs($userB)
            ->get(route('car-condition-photo.show', $oldPhoto->id))
            ->assertStatus(200);

        // Penyewa A dapat melihat inspeksi terbaru saat memilih mobil.
        $this->actingAs($userA)
            ->get(route('car-condition-photo.show', $latestPhoto->id))
            ->assertStatus(200);
    }

    public function test_review_content_max_length_is_enforced(): void
    {
        $user = User::factory()->create(['role' => 'penyewa']);

        $response = $this->actingAs($user)->post(route('reviews.store'), [
            'rating' => 5,
            'content' => str_repeat('A', 2005),
        ]);

        $response->assertSessionHasErrors('content');
    }

    public function test_driver_sim_and_ktp_are_stored_in_private_storage_and_protected(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $this->app->usePublicPath(Storage::disk('public')->path(''));
        $this->withoutVite();

        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'penyewa']);

        $response = $this->actingAs($admin)->post(route('admin.drivers.store'), [
            'name' => 'Sopir Baru',
            'phone' => '08123456789',
            'address' => 'Denpasar',
            'status' => 'available',
            'image_path' => UploadedFile::fake()->image('foto.jpg'),
            'sim_path' => UploadedFile::fake()->image('sim.jpg'),
            'ktp_path' => UploadedFile::fake()->image('ktp.jpg'),
        ]);

        $response->assertRedirect(route('admin.drivers.index'));

        $driver = Driver::first();
        $this->assertNotNull($driver);
        $this->assertStringStartsWith('driver_docs/', $driver->sim_path);
        $this->assertStringStartsWith('driver_docs/', $driver->ktp_path);

        // Rute dokumen sopir hanya tersedia untuk admin.
        $this->actingAs($customer)
            ->get(route('admin.driver-doc.show', [$driver->id, 'sim']))
            ->assertStatus(403);

        // Admin dapat membuka SIM untuk verifikasi.
        $this->actingAs($admin)
            ->get(route('admin.driver-doc.show', [$driver->id, 'sim']))
            ->assertStatus(200);
    }
}
