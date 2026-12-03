@extends('layouts.app')

@section('title', 'Syarat & Ketentuan')

@section('content')
<!-- Judul halaman -->
<div class="bg-light py-5 text-center">
    <div class="container py-4">
        <h1 class="fw-bold mb-3" style="color: #1a1d20;">Syarat & Ketentuan</h1>
        <p class="text-muted mx-auto" style="max-width: 800px;">
            Selamat datang di Bali Sentosa Rent Car. Demi kenyamanan dan keamanan bersama, mohon luangkan waktu sejenak untuk membaca syarat dan ketentuan berikut sebelum melakukan penyewaan.
        </p>
    </div>
</div>

<div class="container py-5">

    <!-- Susunan kartu informasi -->
    <div class="row g-4 mb-5">
        
        <!-- 1. Persyaratan Administrasi -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-2 mb-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-person-badge text-primary fs-5"></i>
                </div>
                <h5 class="fw-bold mb-3">Persyaratan Administrasi</h5>
                <p class="text-muted small fw-bold mb-2">Dokumen Identitas (Wajib Diunggah):</p>
                <ul class="text-muted small ps-3 mb-3">
                    <li class="mb-1">SIM A / KTP / Paspor / SIM Internasional asli.</li>
                    <li class="mb-1">Format dokumen berupa gambar (JPG, JPEG, PNG).</li>
                    <li class="mb-1">Ukuran maksimal file dokumen adalah 5MB.</li>
                    <li class="mb-1">Wajib mengisi tanggal lahir (minimal berusia 17 tahun).</li>
                </ul>
            </div>
        </div>

        <!-- 2. Ketentuan Lepas Kunci -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-2 mb-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-key text-primary fs-5"></i>
                </div>
                <h5 class="fw-bold mb-3">Ketentuan Lepas Kunci</h5>
                <ul class="text-muted small ps-3 mb-0">
                    <li class="mb-2"><strong>Usia Minimum:</strong> 17 tahun dengan melampirkan SIM A yang masih aktif.</li>
                    <li class="mb-2"><strong>Titik Lokasi:</strong> Pengambilan dan pengembalian unit dilakukan di Bali Sentosa Rent Car (Jl. Kusuma Bangsa No. 53 X, Denpasar).</li>
                    <li class="mb-2"><strong>Durasi Sewa:</strong> Tersedia pilihan sewa Harian maupun Per Jam.</li>
                    <li class="mb-2"><strong>Lalu Lintas:</strong> Penyewa wajib mengikuti peraturan lalu lintas demi keselamatan bersama.</li>
                    <li><strong>Biaya Tambahan:</strong> Harga tidak termasuk biaya tol, parkir dan tiket masuk ke objek wisata.</li>
                </ul>
            </div>
        </div>

        <!-- 3. Ketentuan Dengan Sopir -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-2 mb-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-person-fill-check text-primary fs-5"></i>
                </div>
                <h5 class="fw-bold mb-3">Ketentuan Dengan Sopir</h5>
                <ul class="text-muted small ps-3 mb-0">
                    <li class="mb-2"><strong>Pilihan Sopir:</strong> Penyewa dapat memilih sopir berpengalaman dan memiliki lisensi yang sesuai.</li>
                    <li class="mb-2"><strong>Lokasi Penjemputan:</strong> Menentukan titik jemput yang jelas (contoh: Alamat Lengkap atau Link Google Maps).</li>
                    <li class="mb-2"><strong>Durasi & Biaya:</strong> Hanya menyediakan tipe sewa <strong>Per Hari</strong>. Harga paket sewa harian sudah mencakup mobil + jasa sopir + BBM yang ditentukan oleh Bali Sentosa Rent Car.</li>
                    <li class="mb-2"><strong>Akomodasi:</strong> Harga tidak termasuk biaya makan dan akomodasi pengemudi.</li>
                    <li><strong>Biaya Tambahan:</strong> Harga tidak termasuk biaya tol, parkir dan tiket masuk ke objek wisata.</li>
                </ul>
            </div>
        </div>

        <!-- 4. Pembayaran & Pembatalan -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-2 mb-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-wallet2 text-primary fs-5"></i>
                </div>
                <h5 class="fw-bold mb-3">Pembayaran & Pembatalan</h5>
                <ul class="text-muted small ps-3 mb-0">
                    <li class="mb-2"><strong>Uang Muka (DP):</strong> Wajib membayar DP 30% dari total biaya sewa via transfer bank yang sudah tertera pada halaman pembayaran maksimal 1 jam setelah membuat penyewaan, lewat daripada itu akan dibatalkan otomatis oleh sistem.</li>
                    <li class="mb-2"><strong>Sisa Pembayaran:</strong> Pelunasan sisa 70% dapat diselesaikan sebelum waktu penyewaan via transfer bank atau tunai saat pengambilan unit kendaraan bagi sewa lepas kunci. Sedangkan bagi sewa dengan sopir dapat diselesaikan juga via transfer atau tunai melalui sopir yang sedang bertugas.</li>
                    <li class="mb-2"><strong>Pembatalan kurang dari 24 jam sebelum keberangkatan:</strong> Tidak ada pengembalian dana.</li>
                    <li class="mb-2"><strong>No-show (penyewa tidak hadir tanpa pemberitahuan):</strong> Tidak ada pengembalian dana.</li>
                    <li class="mb-2"><strong>Pembatalan 24-48 jam sebelum keberangkatan:</strong> Pengembalian dana 50% dari total biaya sewa.</li>
                    <li class="mb-2"><strong>Pembatalan lebih dari 48 jam sebelum jadwal keberangkatan:</strong> Pengembalian dana 100%.</li>
                    <li class="mb-2"><strong>Pembatalan oleh Bali Sentosa Rent Car:</strong> Jika pembatalan dilakukan oleh pihak kami karena alasan tertentu (misalnya kendaraan rusak atau force majeure), penyewa berhak mendapatkan refund 100% atau penggantian layanan dengan kendaraan setara.</li>
                    <li><strong>Pengembalian dana:</strong> Proses ini akan dilakukan oleh admin dan penyewa akan dihubungi melalui nomor atau email yang tertera pada data kami.</li>
                </ul>
            </div>
        </div>

        <!-- 5. Tanggung Jawab & Denda -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-inline-flex align-items-center justify-content-center bg-primary bg-opacity-10 rounded-2 mb-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-shield-check text-primary fs-5"></i>
                </div>
                <h5 class="fw-bold mb-3">Tanggung Jawab & Denda</h5>
                <ul class="text-muted small ps-3 mb-0">
                    <li class="mb-2"><strong>Kerusakan pada kendaraan:</strong> Penyewa bertanggung jawab atas kerusakan parah, kehilangan unit atau biaya kompensasi operasional perbaikan.</li>
                    <li class="mb-2"><strong>Barang Pribadi:</strong> Kehilangan barang pribadi selama penyewaan bukan tanggung jawab kami.</li>
                    <li class="mb-2"><strong>Force majeure:</strong> Kami tidak bertanggung jawab atas keterlambatan akibat kejadian di luar kendali, seperti cuaca buruk, bencana alam, kemacetan ekstrem atau keputusan pihak berwenang.</li>
                    <li class="mb-2"><strong>Pembayaran Denda:</strong> Jika penyewa terkena denda akan diinformasikan melalui email dan pembayaran denda dapat dilakukan pada halaman Denda Penyewaan.</li>
                    <li class="mb-2"><strong>Jenis denda:</strong> Untuk denda keterlambatan (overtime) akan dikenakan 10% per-jam. Untuk jenis denda yang lain, seperti kerusakan kendaraan, kebersihan dan kelengkapan mobil penyewa dapat melihat selengkapnya pada halaman Denda Penyewaan.</li>
                    <li class="mb-2"><strong>Kebersihan kendaraan:</strong> Penyewa diharapkan tetap menjaga kebersihan didalam mobil.</li>
                    <li class="mb-2">Kami berhak mengubah ketentuan ini sewaktu-waktu tanpa pemberitahuan sebelumnya.</li>
                    <li>Dengan melakukan penyewaan, penyewa dianggap telah membaca dan menyetujui semua syarat & ketentuan ini.</li>
                </ul>
            </div>
        </div>

        <!-- 6. Larangan Keras -->
        <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light-subtle shadow-sm rounded-3 p-4 bg-white">
                <div class="d-inline-flex align-items-center justify-content-center bg-danger bg-opacity-10 rounded-2 mb-3" style="width: 45px; height: 45px;">
                    <i class="bi bi-exclamation-octagon text-danger fs-5"></i>
                </div>
                <h5 class="fw-bold mb-3">Larangan Keras</h5>
                <ul class="text-muted small ps-3 mb-0">
                    <li class="mb-2">Dilarang menggunakan kendaraan untuk tindakan kriminal, kejahatan atau balapan liar.</li>
                    <li class="mb-2">Dilarang membawa barang yang ilegal seperti zat terlarang (narkoba).</li>
                    <li class="mb-2">Dilarang membawa senjata tajam.</li>
                    <li class="mb-2">Dilarang membawa hewan peliharaan.</li>
                    <li class="mb-2">Dilarang merokok di dalam kabin kendaraan.</li>
                    <li>Dilarang memindah-tangankan atau menyewakan kembali mobil ke pihak lain.</li>
                </ul>
            </div>
        </div>

    </div>

    <!-- Ajakan untuk melakukan pemesanan -->
    <div class="bg-primary rounded-3 p-4 p-md-5 text-center text-white shadow-sm">
        <h3 class="fw-bold mb-3">Setuju dengan Syarat Kami?</h3>
        <p class="mb-4 text-white-50">Segera sewa mobil impian Anda dan nikmati perjalanan aman di Bali.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
            <a href="{{ route('cars.index') }}" class="btn btn-light text-primary fw-bold rounded-3 px-5 py-2 shadow-sm">Sewa Sekarang</a>
        </div>
    </div>

</div>


@endsection
