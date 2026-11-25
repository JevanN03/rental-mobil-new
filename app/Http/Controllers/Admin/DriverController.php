<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Driver;

/**
 * Mengelola data sopir untuk admin.
 * Mengelola data sopir, foto profil, dokumen identitas, dan status ketersediaan.
 */
class DriverController extends Controller
{
    /**
     * Menampilkan daftar sopir dengan filter pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $drivers = Driver::when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
            })
            ->latest()->paginate(10)->withQueryString();
        return view('admin.drivers.index', compact('drivers', 'search'));
    }

    /**
     * Menampilkan form pendaftaran sopir baru.
     */
    public function create()
    {
        return view('admin.drivers.create');
    }

    /**
     * Menyimpan data sopir baru ke basis data beserta file berkas pendukung (foto, SIM, KTP).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:available,booked,on_duty,inactive',
            'image_path' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'sim_path' => 'required|image|mimes:jpeg,png,jpg|max:5120',
            'ktp_path' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ], $this->uploadMessages());

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $fileName = time() . '_photo.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/drivers'), $fileName);
            $validated['image_path'] = 'images/drivers/' . $fileName;
        }

        foreach (['sim_path', 'ktp_path'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $fileName = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
                $file->storeAs('driver_docs', $fileName, 'local');
                $validated[$field] = 'driver_docs/' . $fileName;
            }
        }

        Driver::create($validated);

        return redirect()->route('admin.drivers.index')->with('success', 'Data sopir berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail profil dan berkas identitas sopir.
     */
    public function show(Driver $driver)
    {
        return view('admin.drivers.show', compact('driver'));
    }

    /**
     * Menampilkan form edit profil data sopir.
     */
    public function edit(Driver $driver)
    {
        return view('admin.drivers.edit', compact('driver'));
    }

    /**
     * Memperbarui data sopir dan mengganti berkas lampiran jika ada unggahan baru.
     */
    public function update(Request $request, Driver $driver)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
            'status' => 'required|in:available,booked,on_duty,inactive',
            'image_path' => ($driver->image_path ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg|max:5120',
            'sim_path' => ($driver->sim_path ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg|max:5120',
            'ktp_path' => ($driver->ktp_path ? 'nullable' : 'required') . '|image|mimes:jpeg,png,jpg|max:5120',
        ], $this->uploadMessages());

        // Kolom unggahan kosong tidak boleh menghapus referensi berkas yang sudah tersimpan.
        foreach (['image_path', 'sim_path', 'ktp_path'] as $field) {
            if (!$request->hasFile($field)) {
                unset($validated[$field]);
            }
        }

        if ($request->hasFile('image_path')) {
            $file = $request->file('image_path');
            $fileName = time() . '_photo.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/drivers'), $fileName);
            $validated['image_path'] = 'images/drivers/' . $fileName;

            if ($driver->image_path) {
                if (str_starts_with($driver->image_path, 'driver_docs/')) {
                    \Illuminate\Support\Facades\Storage::disk('local')->delete($driver->image_path);
                } elseif (file_exists(public_path($driver->image_path))) {
                    unlink(public_path($driver->image_path));
                }
            }
        }

        foreach (['sim_path', 'ktp_path'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $fileName = time() . '_' . $field . '.' . $file->getClientOriginalExtension();
                $file->storeAs('driver_docs', $fileName, 'local');
                $validated[$field] = 'driver_docs/' . $fileName;

                // Hapus berkas gambar lama dari penyimpanan jika diganti
                if ($driver->$field) {
                    if (str_starts_with($driver->$field, 'driver_docs/')) {
                        \Illuminate\Support\Facades\Storage::disk('local')->delete($driver->$field);
                    } elseif (file_exists(public_path($driver->$field))) {
                        unlink(public_path($driver->$field));
                    }
                }
            }
        }

        $driver->update($validated);

        return redirect()->route('admin.drivers.index')->with('success', 'Data sopir berhasil diperbarui.');
    }

    private function uploadMessages(): array
    {
        $messages = [];
        foreach (['image_path' => 'Foto sopir', 'sim_path' => 'Foto SIM', 'ktp_path' => 'Foto KTP'] as $field => $label) {
            $messages[$field . '.required'] = $label . ' wajib diunggah.';
            $messages[$field . '.image'] = $label . ' harus berupa gambar.';
            $messages[$field . '.mimes'] = $label . ' harus berformat JPG, JPEG, atau PNG.';
            $messages[$field . '.max'] = 'Ukuran ' . $label . ' maksimal 5 MB.';
            $messages[$field . '.uploaded'] = $label . ' gagal diunggah. Pastikan ukuran gambar maksimal 5 MB, lalu coba lagi.';
        }

        return $messages;
    }

    /**
     * Menghapus data sopir beserta berkas gambar fisik terkait dari sistem.
     */
    public function destroy(Driver $driver)
    {
        foreach (['image_path', 'sim_path', 'ktp_path'] as $field) {
            if ($driver->$field) {
                if (str_starts_with($driver->$field, 'driver_docs/')) {
                    \Illuminate\Support\Facades\Storage::disk('local')->delete($driver->$field);
                } elseif (file_exists(public_path($driver->$field))) {
                    unlink(public_path($driver->$field));
                }
            }
        }
        $driver->delete();

        return redirect()->route('admin.drivers.index')->with('success', 'Data sopir berhasil dihapus.');
    }
}
