<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\CarCondition;
use App\Models\CarConditionPhoto;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CarConditionPhotoRequirementTest extends TestCase
{
    use RefreshDatabase;

    private Car $car;

    private const CATEGORIES = ['eksterior', 'interior', 'ban', 'mesin'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('local');
        $this->actingAs(User::factory()->create(['role' => 'admin']));
        $this->car = Car::create([
            'name' => 'Avanza Uji', 'plate_number' => 'DK 9001 UJI', 'brand' => 'Toyota',
            'year' => '2024', 'type' => 'MPV', 'transmission' => 'AT', 'capacity' => 7,
            'price_per_day' => 300000, 'price_per_hour' => 30000, 'price_with_driver' => 800000,
            'status' => 'available',
        ]);
    }

    private function uploads(): array
    {
        $photos = [];
        foreach (self::CATEGORIES as $category) {
            $photos[$category] = [UploadedFile::fake()->image("$category.jpg")];
        }

        return $photos;
    }

    private function condition(array $categories = self::CATEGORIES): CarCondition
    {
        $condition = CarCondition::create(['car_id' => $this->car->id]);
        foreach ($categories as $category) {
            $path = "car_conditions/{$condition->id}-$category.jpg";
            Storage::disk('local')->put($path, 'existing-image');
            $condition->photos()->create(['category' => $category, 'photo_path' => $path]);
        }

        return $condition;
    }

    public function test_empty_submission_does_not_create_a_condition_or_files(): void
    {
        $this->postJson('/admin/car-conditions', ['car_id' => $this->car->id])
            ->assertUnprocessable()->assertJsonValidationErrors(array_map(fn ($cat) => "photos.$cat", self::CATEGORIES));
        $this->assertDatabaseCount('car_conditions', 0);
        $this->assertDatabaseCount('car_condition_photos', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public static function categories(): array
    {
        return array_combine(self::CATEGORIES, array_map(fn ($cat) => [$cat], self::CATEGORIES));
    }

    #[DataProvider('categories')]
    public function test_each_category_is_required(string $missing): void
    {
        $photos = $this->uploads();
        unset($photos[$missing]);
        $this->postJson('/admin/car-conditions', ['car_id' => $this->car->id, 'photos' => $photos])
            ->assertUnprocessable()->assertJsonValidationErrors("photos.$missing");
        $this->assertDatabaseCount('car_conditions', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_complete_submission_accepts_optional_captions_and_empty_extra_rows(): void
    {
        $photos = $this->uploads();
        $photos['eksterior'][1] = UploadedFile::fake()->image('eksterior-tambahan.png');
        $photos['mesin'][1] = null;
        $this->post('/admin/car-conditions', ['car_id' => $this->car->id, 'photos' => $photos])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('car_conditions', 1);
        $this->assertDatabaseCount('car_condition_photos', 5);
        foreach (CarConditionPhoto::all() as $photo) {
            Storage::disk('local')->assertExists($photo->photo_path);
            $this->assertNull($photo->caption);
        }
    }

    public function test_invalid_format_and_oversize_are_rejected_before_saving(): void
    {
        foreach ([UploadedFile::fake()->create('mesin.pdf', 100, 'application/pdf'),
            UploadedFile::fake()->image('mesin.jpg')->size(6000)] as $invalid) {
            $photos = $this->uploads();
            $photos['mesin'] = [$invalid];
            $this->postJson('/admin/car-conditions', ['car_id' => $this->car->id, 'photos' => $photos])
                ->assertUnprocessable()->assertJsonValidationErrors('photos.mesin.0');
        }
        $this->assertDatabaseCount('car_conditions', 0);
        $this->assertSame([], Storage::disk('local')->allFiles());
    }

    public function test_malformed_category_does_not_cause_a_server_error(): void
    {
        $this->postJson('/admin/car-conditions', ['car_id' => $this->car->id, 'photos' => ['mesin' => 'invalid']])
            ->assertUnprocessable()->assertJsonValidationErrors('photos.mesin');
        $this->assertDatabaseCount('car_conditions', 0);
    }

    public function test_existing_photos_count_when_editing_without_new_uploads(): void
    {
        $condition = $this->condition();
        $photo = $condition->photos()->first();
        $this->put("/admin/car-conditions/$condition->id", ['existing_captions' => [$photo->id => 'Baret kecil']])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame('Baret kecil', $photo->fresh()->caption);
        $this->assertDatabaseCount('car_condition_photos', 4);
    }

    public function test_batch_removal_of_last_photo_is_rejected_without_other_changes(): void
    {
        $condition = $this->condition();
        $photo = $condition->photos()->where('category', 'mesin')->first();
        $this->putJson("/admin/car-conditions/$condition->id", [
            'delete_photos' => [$photo->id], 'existing_captions' => [$photo->id => 'Should not save'],
        ])->assertUnprocessable()->assertJsonValidationErrors('photos.mesin');
        $this->assertNull($photo->fresh()->caption);
        Storage::disk('local')->assertExists($photo->photo_path);
        $this->assertDatabaseCount('car_condition_photos', 4);
    }

    public function test_last_photo_can_be_replaced_in_one_update(): void
    {
        $condition = $this->condition();
        $old = $condition->photos()->where('category', 'mesin')->first();
        $this->put("/admin/car-conditions/$condition->id", [
            'delete_photos' => [$old->id], 'photos' => ['mesin' => [UploadedFile::fake()->image('mesin-baru.jpg')]],
        ])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseMissing('car_condition_photos', ['id' => $old->id]);
        Storage::disk('local')->assertMissing($old->photo_path);
        $new = $condition->photos()->where('category', 'mesin')->sole();
        Storage::disk('local')->assertExists($new->photo_path);
        $this->assertDatabaseCount('car_condition_photos', 4);
    }

    public function test_direct_delete_rejects_last_photo_with_actionable_message(): void
    {
        $condition = $this->condition();
        $photo = $condition->photos()->where('category', 'mesin')->first();
        $this->deleteJson("/admin/car-condition-photos/$photo->id")
            ->assertUnprocessable()->assertJsonValidationErrors('photos.mesin')
            ->assertJsonPath('message', 'Foto terakhir kategori Mesin tidak dapat dihapus. Unggah dan simpan foto pengganti terlebih dahulu.');
        Storage::disk('local')->assertExists($photo->photo_path);
        $this->assertDatabaseCount('car_condition_photos', 4);
    }

    public function test_extra_photo_can_be_deleted_after_replacement_has_been_saved(): void
    {
        $condition = $this->condition();
        $old = $condition->photos()->where('category', 'mesin')->first();
        $this->put("/admin/car-conditions/$condition->id", [
            'photos' => ['mesin' => [UploadedFile::fake()->image('mesin-baru.jpg')]],
        ])->assertSessionHasNoErrors();
        $this->deleteJson("/admin/car-condition-photos/$old->id")->assertOk()->assertJson(['success' => true]);
        Storage::disk('local')->assertMissing($old->photo_path);
        $this->assertSame(1, $condition->photos()->where('category', 'mesin')->count());
    }

    public function test_legacy_incomplete_condition_must_be_completed_on_save(): void
    {
        $condition = $this->condition(['eksterior']);
        $this->putJson("/admin/car-conditions/$condition->id", [])
            ->assertUnprocessable()->assertJsonValidationErrors(['photos.interior', 'photos.ban', 'photos.mesin']);
        $photos = $this->uploads();
        unset($photos['eksterior']);
        $this->put("/admin/car-conditions/$condition->id", ['photos' => $photos])
            ->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseCount('car_condition_photos', 4);
    }

    public function test_legacy_empty_categories_are_not_described_as_good_to_renter(): void
    {
        $condition = $this->condition([]);
        $renter = User::factory()->create(['role' => 'penyewa']);
        $this->actingAs($renter)->get('/orders/create?car_id='.$this->car->id)
            ->assertOk()->assertSee('Belum didokumentasikan')->assertDontSee('Kondisi baik (tidak ada foto catatan)');
        $order = Order::create([
            'user_id' => $renter->id, 'car_id' => $this->car->id, 'car_condition_id' => $condition->id,
            'start_date' => now()->addDay(), 'end_date' => now()->addDays(2),
            'total_price' => 300000, 'status' => 'pending', 'payment_status' => 'unpaid',
        ]);
        $this->get(route('orders.show', $order))->assertOk()->assertSee('Belum didokumentasikan')
            ->assertDontSee('Kondisi baik (tidak ada foto catatan)');
    }

    public function test_admin_forms_explain_the_requirement_and_missing_legacy_photos(): void
    {
        $this->get('/admin/car-conditions/create?car_id='.$this->car->id)->assertOk()
            ->assertSee('Wajib unggah minimal satu foto')->assertSee('data-condition-form', false);
        $condition = $this->condition([]);
        $this->get("/admin/car-conditions/$condition->id/edit")->assertOk()
            ->assertSee('Foto yang sudah tersimpan tetap dihitung');
        $this->get("/admin/car-conditions/$condition->id")->assertOk()->assertSee('Belum didokumentasikan');
    }

    public function test_renter_cannot_create_edit_or_delete_admin_condition_photos(): void
    {
        $condition = $this->condition();
        $photo = $condition->photos()->first();
        $this->actingAs(User::factory()->create(['role' => 'penyewa']));
        $this->postJson('/admin/car-conditions', ['car_id' => $this->car->id, 'photos' => $this->uploads()])->assertForbidden();
        $this->putJson("/admin/car-conditions/$condition->id", [])->assertForbidden();
        $this->deleteJson("/admin/car-condition-photos/$photo->id")->assertForbidden();
        $this->assertDatabaseCount('car_condition_photos', 4);
    }
}
