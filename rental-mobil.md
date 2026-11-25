# Product Requirements Document (PRD)
**Nama Project:** Sistem Informasi Penyewaan Mobil Berbasis Website Pada Bali Sentosa Rent Car
**Nama Website:** Bali Sentosa Rent Car
**Tanggal Dokumen:** 12 Agustus 2026
**Status:** Final / Aktif

---

## 1. Pendahuluan
### 1.1. Tujuan Dokumen
Dokumen ini bertujuan untuk mendefinisikan kebutuhan sistem, fitur, detail antarmuka, dan arsitektur untuk pengembangan "Sistem Informasi Penyewaan Mobil Berbasis Website Pada Bali Sentosa Rent Car". Dokumen ini akan menjadi panduan utama bagi tim pengembang (*developer*) dan desainer UI/UX.

### 1.2. Deskripsi Produk
Bali Sentosa Rent Car adalah platform berbasis *website* yang dirancang untuk memfasilitasi proses penyewaan mobil secara digital. Sistem ini mempertemukan penyewa dengan pihak admin melalui proses yang terotomatisasi, mulai dari pencarian mobil, pemesanan, pembayaran (*payment gateway*), hingga pelaporan operasional.

---

## 2. Spesifikasi Teknologi (Tech Stack)
* **Front-End:** HTML, CSS (Framework Bootstrap 5), JavaScript (Axios, Vite).
* **Back-End:** PHP (Framework Laravel 12).
* **Database:** MySQL (dikelola dengan phpMyAdmin).
* **Email Notifikasi:** SMTP (Laravel Mail) — dikirim otomatis pada setiap perubahan status pesanan & verifikasi pembayaran.
* **Penyimpanan:** Laravel Storage (public disk untuk gambar mobil, testimoni; private disk untuk bukti transfer, dokumen identitas, foto inspeksi, dokumen sopir).

---

## 3. Desain Antarmuka & Skema Warna (Color Scheme)
Mengingat lokasi bisnis berada di Bali (identik dengan wisata, laut, dan kenyamanan) serta membutuhkan kesan profesional dan tepercaya, skema warna sistem akan menggunakan *palette* berikut (dapat diimplementasikan dengan melakukan *override* pada variabel warna Bootstrap):

* **Warna Utama (Primary) - Ocean Blue (`#0056b3`):** Digunakan untuk *header*, tombol aksi utama (seperti tombol "Login", "Cari Mobil"), dan *link* aktif. Memberikan kesan tepercaya, aman, dan profesional.
* **Warna Aksi/Aksen (Secondary) - Sunset Orange (`#FF7F50`):** Digunakan untuk tombol *Call to Action* (CTA) penting seperti "Pesan Sekarang" atau "Bayar". Warna ini menarik perhatian dan memberi nuansa tropis/pariwisata.
* **Warna Latar Belakang (Background) - Light Gray/Off-White (`#F8F9FA`):** Digunakan sebagai warna *background* dasar *website* agar konten dan gambar mobil terlihat bersih dan menonjol.
* **Warna Teks (Text) - Dark Slate (`#343A40`):** Digunakan untuk teks utama agar mudah dibaca (kontras tinggi tanpa menggunakan warna hitam pekat).
* **Warna Status:** * Sukses/Tersedia: Hijau (`#28A745`)
  * Peringatan/Denda: Kuning/Oranye (`#FFC107`)
  * Batal/Tidak Tersedia: Merah (`#DC3545`)

---

## 4. Detail Konten Halaman (Page Content Details)

### 4.1. Halaman Penyewa (Area Penyewa)

| Nama Halaman | Detail Konten & Elemen UI |
| :--- | :--- |
| **Register** | **Form Input:** Nama Lengkap, Alamat Email, Nomor WhatsApp/Telepon, Alamat Domisili, Upload KTP/Identitas, Password, Konfirmasi Password.<br>**Tombol:** "Daftar Akun", Link "Sudah punya akun? Login". |
| **Login** | **Form Input:** Email, Password.<br>**Tombol:** "Masuk", Link "Lupa Password", Link "Belum punya akun? Daftar". |
| **Home** | **Hero Section:** Gambar *banner* mobil dengan pemandangan Bali, teks *headline* promosi, dan *widget* "Cari Mobil Cepat" (filter tgl ambil & kembali).<br>**Section:** Keunggulan kami (ikon: lepas kunci, asuransi, 24/7 support), Daftar 4-6 mobil terpopuler, Testimoni aktif (maks. 6).<br>**Footer:** Logo, *link* navigasi cepat, sosial media. |
| **About / Kontak** | **Informasi:** Alamat kantor (terintegrasi *embed* Google Maps), Nomor Telepon/WhatsApp, Email. Rute `/contact` diarahkan otomatis ke halaman ini. |
| **Mobil (Katalog)** | **Filter & Pencarian:** Filter berdasarkan harga, merek, tipe kendaraan, transmisi (AT/MT).<br>**Daftar Mobil (Grid):** Foto mobil, Nama & Merek, Ikon (kursi, bahan bakar, transmisi, tahun), Harga sewa per hari.<br>**Tombol:** "Detail" & "Pesan Sekarang". |
| **Persyaratan** | **Teks Statis:** Syarat & Ketentuan (S&K) penyewaan lepas kunci, S&K penyewaan dengan sopir, Kebijakan asuransi, Kebijakan pembatalan, dan Kebijakan denda keterlambatan. |
| **Pemesanan** | **Rincian Pesanan:** Ringkasan mobil yang dipilih & kondisi kendaraan (foto inspeksi untuk dikonfirmasi penyewa).<br>**Form Input:** Tanggal & Jam Ambil, Tanggal & Jam Kembali, Tipe Sewa (Harian/Per Jam), Opsi (Lepas Kunci / Dengan Sopir), Upload KTP/Identitas (jika Lepas Kunci), Pilih Sopir (jika Dengan Sopir), Lokasi Penjemputan, Tanggal Lahir, Catatan Tambahan.<br>**Rincian Biaya:** Subtotal durasi sewa, Biaya sopir (jika ada), Down Payment (30%), Sisa Pembayaran (70%), Total Akhir.<br>**Batas Waktu:** Countdown 1 jam untuk upload bukti DP; pesanan dibatalkan otomatis jika terlewat. |
| **Pembayaran (Upload Bukti)** | **Instruksi:** Ringkasan Total Tagihan & nomor rekening tujuan transfer.<br>**Upload Bukti DP:** Form upload gambar/PDF bukti transfer Down Payment (30%).<br>**Upload Bukti Pelunasan:** Form upload gambar/PDF bukti transfer sisa pembayaran (70%).<br>**Status:** Menunggu verifikasi admin / Diterima / Ditolak (disertai alasan). |
| **Riwayat Pesanan** | **Tabel/Daftar:** ID Pemesanan, Nama Mobil, Tanggal Sewa, Total Pembayaran, Status Pesanan (Pending, Active, Selesai, Dibatalkan), Status Pembayaran.<br>**Aksi:** Tombol "Upload Bukti DP" / "Upload Bukti Pelunasan", Tombol "Perpanjang Sewa" (jika status aktif), Tombol "Batalkan", Tombol "Beri Ulasan" (jika status selesai). |
| **Denda Saya** | **Daftar Tagihan Denda:** Jenis Denda, Deskripsi, Nominal, Status (Belum Dibayar / Menunggu Verifikasi / Dibayar / Ditolak).<br>**Aksi:** Tombol "Upload Bukti Bayar Denda" (jika denda belum lunas). |

### 4.2. Halaman Admin (Dashboard Administrator)

| Nama Halaman | Detail Konten & Elemen UI |
| :--- | :--- |
| **Login Admin** | **Form Input:** Email Admin, Password.<br>**Tombol:** "Login Administrator". |
| **Home Admin** | **Widget Angka (Cards):** Total Pesanan Bulan Ini, Total Pendapatan, Jumlah Mobil Tersedia, Jumlah Mobil Sedang Disewa.<br>**Grafik Pendapatan:** Hari ini / Minggu ini / Bulan ini.<br>**Tabel Ringkas:** Pengembalian Hari Ini, Status Ketersediaan Armada. |
| **Data Penyewa** | **Tabel Data:** Nama Pelanggan, Email, No HP, Alamat, File KTP, Status Akun.<br>**Aksi:** Lihat detail & riwayat pesanan penyewa, Kolom Pencarian. |
| **Data Mobil** | **Tabel Data:** Foto, Plat Nomor, Merek, Tipe, Transmisi, Tahun, Harga Sewa/Hari/Jam/Dengan Sopir, Status (Tersedia / Sedang Disewa / Maintenance).<br>**Form Tambah/Edit:** *Upload* gambar, *input* spesifikasi detail (nama, merek, tipe, tahun, warna, transmisi, kapasitas, tarif), ubah status. |
| **Data Sopir** | **Tabel Data:** Foto, Nama Sopir, No HP, Alamat, Status (Tersedia / Bertugas).<br>**Aksi:** Tambah, Edit, Hapus, Upload foto, SIM, dan KTP sopir. |
| **Kondisi Kendaraan** | **Daftar Sesi Inspeksi:** Per mobil, berisi galeri foto kondisi per kategori (Eksterior, Interior, Ban, Mesin) beserta catatan admin.<br>**Form Tambah/Edit:** Pilih mobil, upload foto per kategori, isi catatan per foto. |
| **Data Pemesanan** | **Tabel Transaksi:** ID Pesanan, Tanggal Transaksi, Nama Penyewa, Mobil, Tgl Sewa, Status Pembayaran, Status Sewa, Pihak Pembatal (jika dibatalkan).<br>**Aksi:** Verifikasi bukti transfer DP (Terima/Tolak+alasan), Verifikasi bukti pelunasan, Update status pesanan (Active/Completed/Cancelled), Lihat detail & dokumen inspeksi/pembayaran, Hapus pesanan. |
| **Manajemen Denda** | **Tabel Denda:** ID Pesanan, Jenis Denda (Keterlambatan, Kerusakan, Kebersihan, Kelengkapan), Deskripsi, Jam Keterlambatan, Nominal, Foto Bukti, Status Pembayaran.<br>**Aksi:** Tambah denda, Verifikasi bukti bayar denda dari penyewa (Terima/Tolak+alasan). |
| **Data Testimonial** | **Tabel Ulasan:** Nama Pemberi, Rating (1-5 Bintang), Isi Testimonial, Status Aktif.<br>**Aksi:** Toggle Aktif/Nonaktif (maks. 6 aktif tampil di homepage), Hapus ulasan/testimoni. |
| **Manajemen Admin** | **Tabel Akun:** Nama, Email, Role.<br>**Aksi:** Tambah akun admin baru, Edit, Hapus akun admin. |
| **Cetak Laporan** | **Jenis Laporan:** Pesanan, Pendapatan, Denda, Kendaraan, Kondisi Kendaraan.<br>**Filter Laporan:** Rentang Tanggal, Filter Status.<br>**Tampilan Laporan:** Tabel rekapitulasi data dan total.<br>**Tombol:** "Cetak" (print-friendly). |


## 5. Perancangan Sistem (System Design)
*(Diagram Konteks: Tersedia di file `diagram_konteks_bali_sentosa.drawio`)*
*(DFD Level 0: Tersedia di file `dfd_level_0_bali_sentosa.drawio`)*
*(ERD: Mengacu pada struktur database di README.md)*

## 6. Kebutuhan Non-Fungsional (Non-Functional Requirements)
* **Responsivitas:** Antarmuka harus responsif di perangkat mobile, tablet, dan desktop (Bootstrap 5 grid system).
* **Keamanan:**
  * Proteksi halaman admin via Middleware (`auth`, `admin`).
  * Berkas sensitif (bukti transfer, identitas, foto inspeksi, dokumen sopir) disimpan di *private storage* dan hanya dapat diakses oleh pihak berwenang (pemilik akun & admin).
  * Validasi input di sisi server (Laravel Validation).
* **Ketersediaan:** Sistem berjalan pada server XAMPP (localhost) untuk lingkungan pengembangan.
* **Otomatisasi:** Pembatalan pesanan otomatis oleh sistem jika batas waktu upload bukti DP (1 jam) terlewati.