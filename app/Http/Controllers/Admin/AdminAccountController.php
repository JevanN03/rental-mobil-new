<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

/**
 * Mengelola akun administrator sistem.
 * Mengelola akun admin dan mencegah admin menghapus akunnya sendiri.
 */
class AdminAccountController extends Controller
{
    /**
     * Tampilkan daftar semua akun admin.
     */
    public function index()
    {
        $admins = User::where('role', 'admin')->latest()->get();
        return view('admin.admins.index', compact('admins'));
    }

    /**
     * Tampilkan form tambah akun admin baru.
     */
    public function create()
    {
        return view('admin.admins.create');
    }

    /**
     * Simpan akun admin baru ke basis data.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                  => 'required|string|max:255',
            'email'                 => 'required|email|unique:users,email|max:255',
            'phone'                 => 'nullable|string|max:20',
            'address'               => 'nullable|string|max:1000',
            'password'              => ['required', 'confirmed', Password::min(8)],
        ], [
            'name.required'         => 'Nama wajib diisi.',
            'email.required'        => 'Email wajib diisi.',
            'email.email'           => 'Format email tidak valid.',
            'email.unique'          => 'Email sudah digunakan oleh akun lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'password.min'          => 'Password minimal 8 karakter.',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $admin = new User($validated);
        $admin->role = 'admin';
        $admin->save();

        return redirect()->route('admin.admins.index')
            ->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit akun admin.
     */
    public function edit(User $admin)
    {
        return view('admin.admins.edit', compact('admin'));
    }

    /**
     * Perbarui data akun admin.
     */
    public function update(Request $request, User $admin)
    {
        $validated = $request->validate([
            'name'              => 'required|string|max:255',
            'email'             => 'required|email|max:255|unique:users,email,' . $admin->id,
            'phone'             => 'nullable|string|max:20',
            'address'           => 'nullable|string|max:1000',
            'password'          => ['nullable', 'confirmed', Password::min(8)],
        ], [
            'name.required'     => 'Nama wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.unique'      => 'Email sudah digunakan oleh akun lain.',
            'password.confirmed'=> 'Konfirmasi password tidak cocok.',
            'password.min'      => 'Password minimal 8 karakter.',
        ]);

        // Perbarui kata sandi hanya jika admin mengisi kolomnya.
        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $admin->update($validated);

        return redirect()->route('admin.admins.index')
            ->with('success', 'Data akun admin berhasil diperbarui.');
    }

    /**
     * Hapus akun admin.
     * Admin tidak bisa menghapus akunnya sendiri.
     */
    public function destroy(User $admin)
    {
        // Cegah admin menghapus akunnya sendiri
        if ($admin->id === auth()->id()) {
            return redirect()->route('admin.admins.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $admin->delete();

        return redirect()->route('admin.admins.index')
            ->with('success', 'Akun admin berhasil dihapus.');
    }
}
