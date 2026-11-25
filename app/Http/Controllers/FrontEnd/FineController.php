<?php

namespace App\Http\Controllers\FrontEnd;

use App\Http\Controllers\Controller;
use App\Models\Fine;
use Illuminate\Http\Request;

/**
 * Mengelola tagihan denda di sisi penyewa (pelanggan).
 * Menyediakan daftar riwayat denda, rincian denda belum dibayar, serta upload bukti transfer pembayaran denda.
 */
class FineController extends Controller
{
    /**
     * Menampilkan daftar tagihan denda milik pelanggan yang sedang login.
     */
    public function index(Request $request)
    {
        $userId = auth()->id();

        $fines = Fine::with(['order.car'])
            ->whereHas('order', function ($query) use ($userId) {
                $query->where('user_id', $userId);
            })
            ->latest()
            ->paginate(10);

        $totalFines = Fine::whereHas('order', fn($q) => $q->where('user_id', $userId))->count();
        $unpaidCount = Fine::whereHas('order', fn($q) => $q->where('user_id', $userId))->where('status', 'unpaid')->count();
        $unpaidAmount = Fine::whereHas('order', fn($q) => $q->where('user_id', $userId))->where('status', 'unpaid')->sum('amount');
        $paidCount = Fine::whereHas('order', fn($q) => $q->where('user_id', $userId))->where('status', 'paid')->count();

        return view('frontend.fines.index', compact('fines', 'totalFines', 'unpaidCount', 'unpaidAmount', 'paidCount'));
    }

    /**
     * Menangani pengunggahan berkas bukti transfer pelunasan denda oleh penyewa.
     */
    public function uploadPaymentProof(Request $request, Fine $fine)
    {
        if ($fine->order->user_id !== auth()->id()) {
            abort(403);
        }

        if (!in_array($fine->status, ['unpaid', 'payment_rejected'], true)) {
            return redirect()->route('fines.index')->with('error', 'Bukti denda hanya dapat diunggah untuk denda belum dibayar atau bukti yang ditolak.');
        }

        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:5120',
        ], [
            'payment_proof.required' => 'Bukti transfer wajib diunggah.',
            'payment_proof.image' => 'Bukti transfer harus berupa gambar.',
            'payment_proof.mimes' => 'Format gambar bukti transfer harus JPG, JPEG, atau PNG.',
            'payment_proof.max' => 'Ukuran gambar bukti transfer maksimal 5 MB.',
            'payment_proof.uploaded' => 'Bukti transfer gagal diunggah. Pastikan ukuran gambar maksimal 5 MB, lalu coba lagi.',
        ]);

        $file = $request->file('payment_proof');
        $fileName = time() . '_fine_proof_' . $fine->id . '.' . $file->getClientOriginalExtension();
        $file->storeAs('fine_payment_proofs', $fileName, 'local');
        $filePath = 'fine_payment_proofs/' . $fileName;

        $fine->payment_proof = $filePath;
        $fine->status = 'payment_uploaded';
        $fine->payment_rejected_reason = null;
        $fine->save();

        return redirect()->route('fines.index')->with('success', 'Bukti transfer denda berhasil diupload! Menunggu verifikasi admin.');
    }
}
