<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;

/**
 * Mengelola data akun pelanggan/penyewa oleh admin.
 * Mencakup daftar penyewa, detail profil, riwayat rental, edit data, dan hapus akun.
 */
class CustomerController extends Controller
{
    /**
     * Menampilkan daftar data penyewa dengan filter pencarian dan paginasi.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $customers = User::where('role', 'penyewa')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('phone', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%");
                });
            })
            ->latest()->paginate(10)->withQueryString();
        return view('admin.customers.index', compact('customers', 'search'));
    }

    /**
     * Menampilkan profil penyewa dan riwayat seluruh pesanan rentalnya.
     */
    public function show(User $customer)
    {
        abort_unless($customer->role === 'penyewa', 403, 'Halaman ini hanya untuk akun penyewa.');
        $orders = Order::where('user_id', $customer->id)->with('car', 'driver')->latest()->get();
        return view('admin.customers.show', compact('customer', 'orders'));
    }

    /**
     * Menampilkan form edit profil data penyewa.
     */
    public function edit(User $customer)
    {
        abort_unless($customer->role === 'penyewa', 403, 'Halaman ini hanya untuk akun penyewa.');
        return view('admin.customers.edit', compact('customer'));
    }

    /**
     * Memperbarui informasi profil data penyewa.
     */
    public function update(Request $request, User $customer)
    {
        abort_unless($customer->role === 'penyewa', 403, 'Halaman ini hanya untuk akun penyewa.');
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $customer->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:1000',
        ]);

        $customer->update($validated);

        return redirect()->route('admin.customers.index')->with('success', 'Data penyewa berhasil diperbarui.');
    }

    /**
     * Menghapus akun penyewa dari sistem.
     */
    public function destroy(User $customer)
    {
        abort_unless($customer->role === 'penyewa', 403, 'Halaman ini hanya untuk akun penyewa.');
        $customer->delete();
        return redirect()->route('admin.customers.index')->with('success', 'Data penyewa berhasil dihapus.');
    }
}
