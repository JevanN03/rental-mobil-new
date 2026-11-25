<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Car;
use Illuminate\Support\Str;

/**
 * Mengelola data armada mobil rental oleh admin.
 * Mencakup pencarian armada, pengunggahan foto mobil,
 * dan pengaturan tarif sewa harian/per jam serta opsi layanan sopir.
 */
class CarController extends Controller
{
    /**
     * Menampilkan daftar armada mobil dengan fitur pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $cars = Car::with('latestCondition')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('brand', 'like', "%{$search}%")
                      ->orWhere('year', 'like', "%{$search}%")
                      ->orWhere('plate_number', 'like', "%{$search}%");
            })
            ->latest()->paginate(10)->withQueryString();
        return view('admin.cars.index', compact('cars', 'search'));
    }

    /**
     * Menampilkan form penambahan armada mobil baru.
     */
    public function create()
    {
        return view('admin.cars.create');
    }

    /**
     * Menyimpan data mobil baru ke basis data.
     */
    public function store(Request $request)
    {
        // Hilangkan pemisah ribuan (titik) pada input nominal harga
        $request->merge([
            'price_per_day' => str_replace('.', '', $request->price_per_day ?? ''),
            'price_per_hour' => $request->filled('price_per_hour') ? str_replace('.', '', $request->price_per_hour) : null,
            'price_with_driver' => $request->filled('price_with_driver') ? str_replace('.', '', $request->price_with_driver) : null,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'year' => 'required|string|max:10',
            'type' => 'required|string|max:50|in:SUV,MPV,Sedan,Crossover,Hatchback,LCGC,Pickup',
            'color' => 'nullable|string|max:50',
            'plate_number' => 'required|string|max:30|unique:cars',
            'transmission' => 'required|string|max:20|in:AT,MT,automatic,manual',
            'fuel_type' => 'required|string|max:30|in:Bensin,Diesel,Hybrid,Listrik',
            'capacity' => 'required|integer|min:1|max:20',
            'price_per_day' => 'required|numeric|min:0',
            'price_per_hour' => 'nullable|numeric|min:0',
            'price_with_driver' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:20|in:available,rented,maintenance,inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120'
        ], $this->imageMessages());

        $car = new Car();
        $car->name = $request->name;
        $car->brand = $request->brand;
        $car->year = $request->year;
        $car->type = $request->type;
        $car->color = $request->color;
        $car->plate_number = $request->plate_number;
        $car->transmission = $request->transmission;
        $car->fuel_type = $request->fuel_type;
        $car->capacity = $request->capacity;
        $car->price_per_day = $request->price_per_day;
        $car->price_per_hour = $request->price_per_hour;
        $car->price_with_driver = $request->price_with_driver;
        $car->status = $request->status;

        // Simpan foto katalog setelah unggahan lolos validasi.
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . Str::slug($request->plate_number) . '.' . $request->image->extension();
            $request->image->move(public_path('images/cars'), $imageName);
            $car->image_path = 'images/cars/' . $imageName;
        }

        $car->save();

        return redirect()->route('admin.cars.index')
            ->with('success', 'Data mobil berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit data mobil.
     */
    public function edit(Car $car)
    {
        return view('admin.cars.edit', compact('car'));
    }

    /**
     * Memperbarui data mobil di database.
     */
    public function update(Request $request, Car $car)
    {
        // Hilangkan pemisah ribuan (titik) pada input nominal harga
        $request->merge([
            'price_per_day' => str_replace('.', '', $request->price_per_day ?? ''),
            'price_per_hour' => $request->filled('price_per_hour') ? str_replace('.', '', $request->price_per_hour) : null,
            'price_with_driver' => $request->filled('price_with_driver') ? str_replace('.', '', $request->price_with_driver) : null,
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'brand' => 'required|string|max:100',
            'year' => 'required|string|max:10',
            'type' => 'required|string|max:50|in:SUV,MPV,Sedan,Crossover,Hatchback,LCGC,Pickup',
            'color' => 'nullable|string|max:50',
            'plate_number' => 'required|string|max:30|unique:cars,plate_number,' . $car->id,
            'transmission' => 'required|string|max:20|in:AT,MT,automatic,manual',
            'fuel_type' => 'required|string|max:30|in:Bensin,Diesel,Hybrid,Listrik',
            'capacity' => 'required|integer|min:1|max:20',
            'price_per_day' => 'required|numeric|min:0',
            'price_per_hour' => 'nullable|numeric|min:0',
            'price_with_driver' => 'nullable|numeric|min:0',
            'status' => 'required|string|max:20|in:available,rented,maintenance,inactive',
            'image' => ($car->image_path ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg,gif|max:5120'
        ], $this->imageMessages());

        $car->name = $request->name;
        $car->brand = $request->brand;
        $car->year = $request->year;
        $car->type = $request->type;
        $car->color = $request->color;
        $car->plate_number = $request->plate_number;
        $car->transmission = $request->transmission;
        $car->fuel_type = $request->fuel_type;
        $car->capacity = $request->capacity;
        $car->price_per_day = $request->price_per_day;
        $car->price_per_hour = $request->price_per_hour;
        $car->price_with_driver = $request->price_with_driver;
        $car->status = $request->status;

        // Ganti gambar mobil jika ada file gambar baru
        if ($request->hasFile('image')) {
            if ($car->image_path && file_exists(public_path($car->image_path))) {
                unlink(public_path($car->image_path));
            }
            $imageName = time() . '_' . Str::slug($request->plate_number) . '.' . $request->image->extension();
            $request->image->move(public_path('images/cars'), $imageName);
            $car->image_path = 'images/cars/' . $imageName;
        }

        $car->save();

        return redirect()->route('admin.cars.index')
            ->with('success', 'Data mobil berhasil diperbarui.');
    }

    private function imageMessages(): array
    {
        return [
            'image.required' => 'Foto mobil wajib diunggah.',
            'image.image' => 'Foto mobil harus berupa gambar.',
            'image.mimes' => 'Format foto mobil harus JPG, JPEG, PNG, atau GIF.',
            'image.max' => 'Ukuran foto mobil maksimal 5 MB.',
            'image.uploaded' => 'Foto mobil gagal diunggah. Pastikan ukuran berkas maksimal 5 MB.',
        ];
    }

    /**
     * Menghapus data mobil beserta file gambar fisiknya dari sistem.
     */
    public function destroy(Car $car)
    {
        if ($car->image_path && file_exists(public_path($car->image_path))) {
            unlink(public_path($car->image_path));
        }
        $car->delete();

        return redirect()->route('admin.cars.index')
            ->with('success', 'Data mobil berhasil dihapus.');
    }
}
