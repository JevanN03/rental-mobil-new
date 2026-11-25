<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Car;
use App\Models\Order;
use App\Models\Fine;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FineManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        \Illuminate\Support\Facades\Mail::fake();
        \Illuminate\Support\Facades\Storage::fake('public');
    }

    public function test_admin_can_create_fine_with_new_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        $car = Car::create([
            'name' => 'Toyota Avanza',
            'brand' => 'Toyota',
            'type' => 'MPV',
            'year' => 2023,
            'transmission' => 'automatic',
            'capacity' => 7,
            'price_per_day' => 300000,
            'plate_number' => 'DK 1234 ABC',
            'status' => 'available',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'total_price' => 600000,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $response = $this->actingAs($admin)->post(route('admin.fines.store'), [
            'order_id' => $order->id,
            'type' => 'kerusakan',
            'amount' => 150000,
            'description' => 'Baret halus di pintu kiri sepanjang 10 cm',
            'status' => 'unpaid',
            'proof_image' => \Illuminate\Http\UploadedFile::fake()->image('bukti.jpg'),
        ]);

        $response->assertRedirect(route('admin.fines.index'));
        $this->assertDatabaseHas('fines', [
            'order_id' => $order->id,
            'type' => 'kerusakan',
            'delay_hours' => null,
            'amount' => 150000,
            'description' => 'Baret halus di pintu kiri sepanjang 10 cm',
            'status' => 'unpaid',
        ]);
    }

    public function test_user_can_view_own_fines(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $car = Car::create([
            'name' => 'Honda Brio',
            'brand' => 'Honda',
            'type' => 'Hatchback',
            'year' => 2022,
            'transmission' => 'automatic',
            'capacity' => 5,
            'price_per_day' => 250000,
            'plate_number' => 'DK 9999 XYZ',
            'status' => 'available',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(1)->toDateString(),
            'total_price' => 250000,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $fine = Fine::create([
            'order_id' => $order->id,
            'type' => 'kebersihan',
            'amount' => 50000,
            'description' => 'Jok kotor sisa makanan',
            'status' => 'unpaid',
        ]);

        $response = $this->actingAs($user)->get(route('fines.index'));
        $response->assertStatus(200);
        $response->assertSee('Denda Penyewaan');
        $response->assertSee('Kebersihan');
        $response->assertSee('Jok kotor sisa makanan');
        $response->assertSee('50.000');
    }

    public function test_renter_can_upload_fine_payment_proof_and_admin_can_verify(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        $car = Car::create([
            'name' => 'Suzuki Ertiga',
            'brand' => 'Suzuki',
            'type' => 'MPV',
            'year' => 2021,
            'transmission' => 'manual',
            'capacity' => 7,
            'price_per_day' => 275000,
            'plate_number' => 'DK 7777 EFG',
            'status' => 'available',
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addDays(1)->toDateString(),
            'total_price' => 275000,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        $fine = Fine::create([
            'order_id' => $order->id,
            'type' => 'kebersihan',
            'amount' => 75000,
            'description' => 'Permukaan karpet berlumpur',
            'status' => 'unpaid',
        ]);

        // Penyewa mengunggah bukti pembayaran denda.
        $file = \Illuminate\Http\UploadedFile::fake()->image('transfer_proof.jpg');
        $uploadResponse = $this->actingAs($user)->post(route('fines.uploadPaymentProof', $fine), [
            'payment_proof' => $file,
        ]);

        $uploadResponse->assertRedirect(route('fines.index'));
        $fine->refresh();
        $this->assertEquals('payment_uploaded', $fine->status);
        $this->assertNotNull($fine->payment_proof);

        // Admin memverifikasi bukti transfer.
        $verifyResponse = $this->actingAs($admin)->post(route('admin.fines.verify-payment', $fine), [
            'action' => 'verify',
        ]);

        $verifyResponse->assertRedirect();
        $fine->refresh();
        $this->assertEquals('paid', $fine->status);
        $this->assertNull($fine->payment_rejected_reason);
    }
}
