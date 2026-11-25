<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarCondition;
use App\Models\CarConditionPhoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Mengelola inspeksi kondisi fisik mobil armada.
 * Mencakup pencatatan kondisi, unggah/hapus foto per kategori (eksterior, interior, ban, mesin),
 * serta catatan kondisi unit saat sebelum dan sesudah disewakan.
 */
class CarConditionController extends Controller
{
    private const PHOTO_CATEGORIES = [
        'eksterior' => 'Eksterior',
        'interior' => 'Interior',
        'ban' => 'Ban & Velg',
        'mesin' => 'Mesin',
    ];

    private function validatePhotos(Request $request, ?CarCondition $condition = null): void
    {
        $rules = [
            'photos' => 'nullable|array:eksterior,interior,ban,mesin',
            'photos.*' => 'nullable|array',
            'photos.*.*' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'captions' => 'nullable|array',
            'captions.*' => 'nullable|array',
            'captions.*.*' => 'nullable|string|max:500',
        ];
        if ($condition) {
            $rules['existing_captions'] = 'nullable|array';
            $rules['existing_captions.*'] = 'nullable|string|max:500';
            $rules['delete_photos'] = 'nullable|array';
            $rules['delete_photos.*'] = ['integer', Rule::exists('car_condition_photos', 'id')
                ->where('car_condition_id', $condition->id)];
        } else {
            $rules['car_id'] = 'required|exists:cars,id';
        }

        $validator = Validator::make($request->all(), $rules, [
            'photos.*.*.image' => 'Berkas foto harus berupa gambar JPG, JPEG, atau PNG.',
            'photos.*.*.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'photos.*.*.max' => 'Ukuran setiap foto maksimal 5.120 KB.',
        ]);
        $validator->after(function ($validator) use ($request, $condition) {
            // Hitung foto per kategori setelah bentuk data dan berkas lolos validasi.
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $deleteIds = $request->input('delete_photos', []) ?? [];
            $remaining = $condition
                ? $condition->photos()->whereNotIn('id', $deleteIds)->get()
                : collect();
            foreach (self::PHOTO_CATEGORIES as $category => $label) {
                $uploads = collect($request->file("photos.$category", []) ?? [])
                    ->filter(fn ($photo) => $photo && $photo->isValid());
                if ($remaining->where('category', $category)->count() + $uploads->count() < 1) {
                    $validator->errors()->add("photos.$category", "Foto $label wajib diisi minimal satu foto.");
                }
            }
        });
        $validator->validate();
    }

    /**
     * Form buat inspeksi kondisi mobil berdasarkan car_id.
     */
    public function create(Request $request)
    {
        $car = Car::findOrFail($request->car_id);

        // Tampilkan inspeksi terakhir jika mobil sudah memiliki catatan kondisi.
        $latestCondition = $car->latestCondition;
        if ($latestCondition) {
            return redirect()->route('admin.car-conditions.show', $latestCondition->id)
                ->with('info', 'Inspeksi kondisi terakhir sudah ada untuk mobil ini. Silakan lihat atau buat inspeksi baru.');
        }

        return view('admin.car-conditions.create', compact('car'));
    }

    /**
     * Simpan inspeksi kondisi mobil baru.
     */
    public function store(Request $request)
    {
        $this->validatePhotos($request);
        $newPaths = [];
        try {
            $condition = DB::transaction(function () use ($request, &$newPaths) {
                $condition = CarCondition::create(['car_id' => $request->car_id]);
                $this->storePhotos($request, $condition, $newPaths);

                return $condition;
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newPaths);
            throw $exception;
        }

        return redirect()->route('admin.car-conditions.show', $condition->id)
            ->with('success', 'Kondisi mobil berhasil disimpan.');
    }

    private function storePhotos(Request $request, CarCondition $condition, array &$newPaths): void
    {
        foreach (array_keys(self::PHOTO_CATEGORIES) as $category) {
            foreach ($request->file("photos.$category", []) ?? [] as $index => $photo) {
                if (! $photo) {
                    continue;
                }
                $path = $photo->store('car_conditions', 'local');
                if (! $path) {
                    throw new \RuntimeException('Foto kondisi mobil gagal disimpan.');
                }
                $newPaths[] = $path;
                $condition->photos()->create([
                    'category' => $category,
                    'photo_path' => $path,
                    'caption' => $request->input("captions.$category.$index"),
                ]);
            }
        }
    }

    /**
     * Detail inspeksi kondisi mobil.
     */
    public function show(CarCondition $car_condition)
    {
        $car_condition->load(['car', 'photos']);

        return view('admin.car-conditions.show', compact('car_condition'));
    }

    /**
     * Form edit inspeksi kondisi mobil.
     */
    public function edit(CarCondition $car_condition)
    {
        $car_condition->load(['car', 'photos']);

        return view('admin.car-conditions.edit', compact('car_condition'));
    }

    /**
     * Perbarui catatan inspeksi dan foto kondisi mobil.
     */
    public function update(Request $request, CarCondition $car_condition)
    {
        $newPaths = [];
        $oldPaths = [];
        try {
            $response = DB::transaction(function () use ($request, $car_condition, &$newPaths, &$oldPaths) {
                // Kunci catatan inspeksi agar perubahan bersamaan tidak menghapus foto terakhir dalam satu kategori.
                $car_condition = CarCondition::whereKey($car_condition->id)->lockForUpdate()->firstOrFail();
                $this->validatePhotos($request, $car_condition);
                // Simpan foto pengganti sebelum menghapus catatan dan berkas lama.
                $this->storePhotos($request, $car_condition, $newPaths);

                // Perbarui keterangan foto yang sudah tersimpan.
                if ($request->has('existing_captions')) {
                    foreach ($request->input('existing_captions', []) ?? [] as $photoId => $caption) {
                        CarConditionPhoto::where('id', $photoId)
                            ->where('car_condition_id', $car_condition->id)
                            ->update(['caption' => $caption]);
                    }
                }

                // Hapus foto yang dipilih
                $deletePhotos = $request->input('delete_photos', []);
                if (! empty($deletePhotos)) {
                    $deleteIds = is_array($deletePhotos) ? $deletePhotos : [$deletePhotos];
                    $photosToDelete = CarConditionPhoto::whereIn('id', $deleteIds)
                        ->where('car_condition_id', $car_condition->id)
                        ->get();

                    foreach ($photosToDelete as $photo) {
                        $oldPaths[] = $photo->photo_path;
                        $photo->delete();
                    }
                }

                // Tandai inspeksi sebagai diperbarui meskipun hanya fotonya yang berubah.
                $car_condition->touch();

                return redirect()->route('admin.car-conditions.show', $car_condition->id)
                    ->with('success', 'Data kondisi mobil berhasil diperbarui.');
            });
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($newPaths);
            throw $exception;
        }
        Storage::disk('local')->delete($oldPaths);

        return $response;
    }

    /**
     * Hapus satu foto secara langsung (AJAX/Form)
     */
    public function destroyPhoto(CarConditionPhoto $photo)
    {
        $path = null;
        $response = DB::transaction(function () use ($photo, &$path) {
            $carCondition = CarCondition::whereKey($photo->car_condition_id)->lockForUpdate()->firstOrFail();
            $photo = $carCondition->photos()->findOrFail($photo->id);
            if ($carCondition->photos()->where('category', $photo->category)->count() <= 1) {
                $label = self::PHOTO_CATEGORIES[$photo->category] ?? $photo->category;
                throw ValidationException::withMessages([
                    "photos.$photo->category" => "Foto terakhir kategori $label tidak dapat dihapus. Unggah dan simpan foto pengganti terlebih dahulu.",
                ]);
            }

            $path = $photo->photo_path;
            $photo->delete();

            if ($carCondition) {
                $carCondition->touch();
            }

            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => true, 'message' => 'Foto berhasil dihapus.']);
            }

            return back()->with('success', 'Foto berhasil dihapus.');
        });
        if ($path) {
            Storage::disk('local')->delete($path);
        }

        return $response;
    }
}
