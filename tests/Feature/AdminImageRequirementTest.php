<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Fine;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminImageRequirementTest extends TestCase
{
    use RefreshDatabase;

    private string $testPublicPath;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Mail::fake();
        Storage::fake('public');
        $this->testPublicPath = storage_path('framework/testing/admin-images-' . uniqid());
        File::ensureDirectoryExists($this->testPublicPath . '/images/cars');
        $this->app->usePublicPath($this->testPublicPath);
        $this->actingAs(User::factory()->create(['role' => 'admin']));
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->testPublicPath);
        parent::tearDown();
    }

    private function carData(): array
    {
        return [
            'name' => 'Mobil Uji', 'brand' => 'Toyota', 'year' => '2024', 'type' => 'MPV',
            'plate_number' => 'DK 1234 TEST', 'transmission' => 'AT', 'fuel_type' => 'Bensin',
            'capacity' => 7, 'price_per_day' => 300000, 'status' => 'available',
        ];
    }

    private function fineData(): array
    {
        $car = Car::create($this->carData());
        $order = Order::create([
            'user_id' => User::factory()->create()->id, 'car_id' => $car->id,
            'start_date' => now()->toDateString(), 'end_date' => now()->addDay()->toDateString(),
            'total_price' => 300000, 'status' => 'completed', 'payment_status' => 'paid',
        ]);
        return ['order_id' => $order->id, 'type' => 'kerusakan', 'amount' => 50000,
            'description' => 'Bukti kondisi kendaraan', 'status' => 'unpaid'];
    }

    public function test_car_requires_photo_on_creation_and_when_missing_on_edit(): void
    {
        $this->postJson(route('admin.cars.store'), $this->carData())
            ->assertUnprocessable()->assertJsonValidationErrors('image')
            ->assertJsonPath('errors.image.0', 'Foto mobil wajib diunggah.');
        $this->assertDatabaseCount('cars', 0);
        $car = Car::create($this->carData());
        $this->putJson(route('admin.cars.update', $car), $this->carData())
            ->assertUnprocessable()->assertJsonValidationErrors('image');
        $this->put(route('admin.cars.update', $car), $this->carData() + [
            'image' => UploadedFile::fake()->image('mobil.png'),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.cars.index'));
        $this->assertFileExists(public_path($car->fresh()->image_path));
    }

    public function test_car_accepts_five_mb_and_preserves_existing_photo_on_edit(): void
    {
        $this->post(route('admin.cars.store'), $this->carData() + [
            'image' => UploadedFile::fake()->image('mobil.jpg')->size(5120),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.cars.index'));
        $car = Car::sole();
        $path = $car->image_path;
        $contents = file_get_contents(public_path($path));
        $this->put(route('admin.cars.update', $car), $this->carData() + ['image' => null])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.cars.index'));
        $this->assertSame($path, $car->fresh()->image_path);
        $this->assertSame($contents, file_get_contents(public_path($path)));
        $this->get(route('admin.cars.edit', $car))->assertOk()
            ->assertSee('Kosongkan jika tetap menggunakan foto mobil yang tersimpan.');
    }

    public function test_car_rejects_oversized_and_non_image_uploads_in_indonesian(): void
    {
        $cases = [
            [UploadedFile::fake()->image('besar.jpg')->size(5121), 'Ukuran foto mobil maksimal 5 MB.'],
            [UploadedFile::fake()->create('dokumen.txt', 1, 'text/plain'), 'Foto mobil harus berupa gambar.'],
        ];
        foreach ($cases as [$file, $message]) {
            $this->postJson(route('admin.cars.store'), $this->carData() + ['image' => $file])
                ->assertUnprocessable()->assertJsonPath('errors.image.0', $message);
        }
        $this->assertDatabaseCount('cars', 0);
    }

    public function test_each_physical_fine_category_requires_proof_on_creation_and_edit(): void
    {
        $data = $this->fineData();
        foreach (['kerusakan', 'kebersihan', 'kelengkapan'] as $type) {
            $data['type'] = $type;
            $this->postJson(route('admin.fines.store'), $data)
                ->assertUnprocessable()->assertJsonValidationErrors('proof_image');
        }
        $this->assertDatabaseCount('fines', 0);
        $fine = Fine::create($data);
        foreach (['kerusakan', 'kebersihan', 'kelengkapan'] as $type) {
            $data['type'] = $type;
            $this->putJson(route('admin.fines.update', $fine), $data)
                ->assertUnprocessable()->assertJsonValidationErrors('proof_image');
        }
        $this->put(route('admin.fines.update', $fine), $data + [
            'proof_image' => UploadedFile::fake()->image('bukti.png'),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        Storage::disk('public')->assertExists($fine->fresh()->proof_image);
    }

    public function test_fine_accepts_five_mb_and_preserves_proof_when_upload_is_empty(): void
    {
        $data = $this->fineData();
        $this->post(route('admin.fines.store'), $data + [
            'proof_image' => UploadedFile::fake()->image('bukti.jpg')->size(5120),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        $fine = Fine::sole();
        $path = $fine->proof_image;
        $this->put(route('admin.fines.update', $fine), $data + ['proof_image' => null])
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        $this->assertSame($path, $fine->fresh()->proof_image);
        Storage::disk('public')->assertExists($path);
        $this->get(route('admin.fines.edit', $fine))->assertOk()
            ->assertSee('Kosongkan jika tetap menggunakan foto bukti yang tersimpan.');
    }

    public function test_fine_rejects_oversized_and_non_image_uploads_in_indonesian(): void
    {
        $data = $this->fineData();
        $cases = [
            [UploadedFile::fake()->image('besar.jpg')->size(5121), 'Ukuran foto bukti denda maksimal 5 MB.'],
            [UploadedFile::fake()->create('dokumen.txt', 1, 'text/plain'), 'Foto bukti denda harus berupa gambar.'],
        ];
        foreach ($cases as [$file, $message]) {
            $this->postJson(route('admin.fines.store'), $data + ['proof_image' => $file])
                ->assertUnprocessable()->assertJsonPath('errors.proof_image.0', $message);
        }
        $this->assertDatabaseCount('fines', 0);
    }

    public function test_lateness_needs_no_photo_but_switching_to_damage_requires_one(): void
    {
        $data = $this->fineData();
        $data['type'] = 'keterlambatan';
        $data['delay_hours'] = 2;
        $this->post(route('admin.fines.store'), $data)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        $fine = Fine::sole();
        $this->assertNull($fine->proof_image);
        $this->put(route('admin.fines.update', $fine), $data)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        $data['type'] = 'kerusakan';
        $this->putJson(route('admin.fines.update', $fine), $data)
            ->assertUnprocessable()->assertJsonValidationErrors('proof_image');
        $this->put(route('admin.fines.update', $fine), $data + [
            'proof_image' => UploadedFile::fake()->image('kerusakan.jpg'),
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        $path = $fine->fresh()->proof_image;
        $data['type'] = 'keterlambatan';
        $this->put(route('admin.fines.update', $fine), $data)
            ->assertSessionHasNoErrors()->assertRedirect(route('admin.fines.index'));
        $this->assertNull($fine->fresh()->proof_image);
        Storage::disk('public')->assertMissing($path);
    }
}
