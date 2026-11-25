# 🚗 Bali Sentosa Rent Car — Sistem Informasi Penyewaan Mobil

Aplikasi web **Sistem Informasi Penyewaan Mobil Berbasis Website** untuk **Bali Sentosa Rent Car**. Dibangun menggunakan **Laravel 12**, **Bootstrap 5**, dan **Sistem Verifikasi Transfer Pembayaran (Upload Bukti)** untuk mengelola seluruh proses rental mobil — mulai dari pencarian kendaraan, pemesanan, verifikasi pembayaran, hingga pelaporan operasional.

---

## 📋 Daftar Isi

- [Tentang Project](#-tentang-project)
- [Fitur Utama](#-fitur-utama)
- [Teknologi yang Digunakan](#-teknologi-yang-digunakan)
- [Struktur Database](#-struktur-database)
- [Alur Penggunaan](#-alur-penggunaan)
- [Instalasi & Setup](#-instalasi--setup)
- [Struktur Folder](#-struktur-folder)
- [Akun Default](#-akun-default)

---

## 📖 Tentang Project

**Bali Sentosa Rent Car** adalah platform penyewaan mobil online yang menghubungkan pelanggan dengan admin rental. Aplikasi ini mendukung dua peran pengguna:

- **Penyewa** — Mencari mobil, membuat pesanan, memilih jenis layanan (lepas kunci / dengan sopir), melakukan pembayaran via transfer bank (upload bukti), memberikan review, melihat denda, dan memperpanjang masa sewa.
- **Admin** — Mengelola data mobil, sopir, pesanan, verifikasi pembayaran, denda, laporan keuangan, kondisi kendaraan, testimonial, dan akun admin.

Sistem pembayaran menggunakan skema **Transfer Bank Manual** dengan verifikasi oleh Admin: **Down Payment 30%** + **Pelunasan Sisa 70%**, sehingga memberikan fleksibilitas bagi pelanggan dan keamanan bagi pemilik rental.

---

## ✨ Fitur Utama

### 🔐 Autentikasi & Otorisasi
- Registrasi dan Login pengguna (Laravel UI)
- Verifikasi email
- Reset password
- Middleware admin untuk proteksi halaman administrasi
- Dua role: `admin` dan `penyewa`

### 🚘 Manajemen Mobil (Admin)
- CRUD lengkap untuk data mobil
- Upload gambar mobil
- Pencarian berdasarkan nama, merek, tipe, dan plat nomor
- Informasi lengkap: merek, tipe, tahun, warna, transmisi, bahan bakar, kapasitas, harga per hari, per jam & dengan sopir
- Status mobil: `available` / `rented` / `maintenance`

### 🧑‍✈️ Manajemen Sopir (Admin)
- CRUD lengkap untuk data sopir
- Pencarian berdasarkan nama, nomor telepon, alamat
- Upload foto sopir, file SIM, dan file KTP
- Status sopir otomatis: `available` / `on_duty`

### 📝 Sistem Pemesanan (Order)
- **Dua jenis layanan:**
  - 🔑 **Lepas Kunci** — Sewa tanpa sopir (wajib upload dokumen identitas)
  - 🧑‍✈️ **Dengan Sopir** — Sewa dengan sopir (pilih sopir & lokasi penjemputan)
- **Dua tipe sewa:**
  - 📅 **Harian** — Berdasarkan jumlah hari
  - ⏰ **Per Jam** — Berdasarkan jumlah jam
- Perhitungan otomatis: biaya mobil + biaya sopir = total harga
- Down payment otomatis 30% dari total harga
- Batas waktu pembayaran DP: **1 jam** (pembatalan otomatis oleh sistem jika terlewat)
- Konfirmasi kondisi kendaraan (foto inspeksi) sebelum penyewaan
- Perpanjangan masa sewa untuk rental aktif
- Pembatalan pesanan oleh penyewa atau oleh sistem (otomatis)
- Status pesanan: `pending` → `active` → `completed` / `cancelled`

### 💳 Sistem Pembayaran & Verifikasi Transfer
- Skema pembayaran transfer bank dengan upload bukti transfer:
  1. **Down Payment (DP)** — 30% dari total tagihan (wajib dibayar dalam 1 jam setelah pemesanan)
  2. **Pelunasan (Sisa Pembayaran)** — Sisa 70% dibayarkan sebelum/saat serah terima kendaraan
- Verifikasi pembayaran oleh Admin (Terima / Tolak beserta alasan penolakan)
- Notifikasi email otomatis untuk setiap perubahan status pesanan & verifikasi pembayaran
- Status pembayaran: `unpaid` → `dp_uploaded` / `partially_paid` → `rest_uploaded` / `paid`
- Berkas bukti transfer tersimpan di **private storage** (hanya dapat diakses pemilik & admin)

### 🔍 Inspeksi Kondisi Kendaraan (Admin)
- Pencatatan kondisi per sesi inspeksi, terhubung ke unit mobil
- Upload foto kondisi kendaraan per kategori: **Eksterior, Interior, Ban, Mesin**
- Riwayat kondisi per mobil (satu mobil bisa memiliki banyak catatan inspeksi)
- Pelanggan mengkonfirmasi kondisi (foto inspeksi) saat booking
- Foto inspeksi tersimpan di **private storage**

### 💸 Manajemen Denda (Admin & Penyewa)
- Jenis denda: **Keterlambatan**, **Kerusakan Kendaraan**, **Kebersihan**, **Kelengkapan Mobil**
- Input jam keterlambatan, nominal denda, deskripsi, dan upload foto bukti denda
- Penyewa dapat melihat & upload bukti pembayaran denda via halaman "Denda Saya"
- Verifikasi pembayaran denda oleh admin (Terima / Tolak)
- Status denda: `unpaid` → `payment_uploaded` → `paid` / `payment_rejected`

### 📊 Dashboard Admin
- **Statistik ringkasan:**
  - Jumlah pesanan bulan ini
  - Total pendapatan (revenue)
  - Total mobil & mobil tersedia
  - Mobil sedang disewa
- **Grafik pendapatan** (hari ini / minggu ini / bulan ini)
- Daftar pengembalian hari ini
- Status ketersediaan armada

### ⭐ Review & Testimonial
- Pelanggan dapat mengirim review setelah sewa selesai
- Review dari pelanggan masuk sebagai testimonial tidak aktif (perlu persetujuan admin)
- Admin mengelola testimonial pelanggan (moderasi review, toggle aktif/nonaktif untuk tampil di homepage, dan hapus testimoni)
- Rating bintang (1-5)

### 👤 Manajemen Akun Admin
- Admin dapat membuat, mengedit, dan menghapus akun admin lain
- Proteksi halaman admin via middleware

### 📈 Laporan & Cetak (Admin)
- Jenis laporan:
  - 📋 Laporan Pesanan
  - 💰 Laporan Pendapatan
  - 💸 Laporan Denda
  - 🚗 Laporan Kendaraan
  - 🔧 Laporan Kondisi Kendaraan
- Filter berdasarkan rentang tanggal dan status
- Halaman cetak (print-friendly)

### 🌐 Halaman Publik
- Homepage dengan mobil unggulan dan testimonial aktif
- Katalog mobil dengan pencarian & filter (merek, tipe, transmisi, rentang harga)
- Halaman syarat & ketentuan
- Halaman tentang kami / kontak (diarahkan ke halaman about)

---

## 🛠 Teknologi yang Digunakan

### Backend
| Teknologi | Versi | Deskripsi |
|---|---|---|
| **PHP** | ^8.2 | Bahasa pemrograman server-side |
| **Laravel** | ^12.0 | Framework PHP utama |
| **Laravel UI** | ^4.6 | Scaffolding autentikasi (login, register, password reset) |
| **MySQL** | - | Database relasional (via XAMPP/phpMyAdmin) |

### Frontend
| Teknologi | Versi | Deskripsi |
|---|---|---|
| **Blade** | - | Template engine bawaan Laravel |
| **Bootstrap** | ^5.2.3 | CSS framework responsive |
| **Popper.js** | ^2.11.6 | Library untuk tooltip & popover Bootstrap |
| **Vite** | ^7.0.7 | Build tool dan dev server modern |
| **Axios** | ^1.11.0 | HTTP client untuk request AJAX |

### Development Tools
| Tool | Deskripsi |
|---|---|
| **Laravel Pint** | Code style fixer untuk PHP |
| **Laravel Pail** | Real-time log viewer |
| **Laravel Sail** | Docker development environment |
| **PHPUnit** | Framework testing PHP |
| **Faker** | Library untuk generate data dummy |

---

## 🗄 Struktur Database

### Tabel `users`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama pengguna |
| `email` | string | Email (unique) |
| `phone` | string | Nomor telepon |
| `address` | text | Alamat |
| `password` | string | Password terenkripsi |
| `role` | string | `admin` / `penyewa` (default: penyewa) |
| `ktp_path` | string | Path dokumen KTP |
| `timestamps` | - | created_at, updated_at |

### Tabel `cars`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama mobil |
| `plate_number` | string | Plat nomor (unique) |
| `brand` | string | Merek |
| `year` | string | Tahun kendaraan |
| `type` | string | Tipe kendaraan |
| `color` | string | Warna |
| `transmission` | string | Transmisi |
| `fuel_type` | string | Jenis bahan bakar (default: Bensin) |
| `capacity` | integer | Kapasitas penumpang (default: 5) |
| `price_per_day` | decimal(10,2) | Harga sewa per hari |
| `price_per_hour` | decimal(10,2) | Harga sewa per jam |
| `price_with_driver` | decimal(10,2) | Harga sewa dengan sopir (nullable) |
| `status` | string | `available` / `rented` / `maintenance` |
| `image_path` | string | Path gambar mobil |
| `timestamps` | - | created_at, updated_at |

### Tabel `drivers`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama sopir |
| `phone` | string | Nomor telepon |
| `address` | text | Alamat |
| `status` | string | `available` / `on_duty` (default: available) |
| `image_path` | string | Foto sopir (nullable) |
| `sim_path` | string | File SIM (nullable) |
| `ktp_path` | string | File KTP (nullable) |
| `timestamps` | - | created_at, updated_at |

### Tabel `orders`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `user_id` | FK → users | ID penyewa |
| `car_id` | FK → cars | ID mobil |
| `driver_id` | FK → drivers | ID sopir (nullable) |
| `extended_from_order_id` | FK → orders | ID pesanan induk jika ini perpanjangan (nullable) |
| `service_type` | string | `lepas_kunci` / `dengan_sopir` |
| `rent_type` | string | `harian` / `jam` |
| `start_date` | datetime | Tanggal mulai sewa |
| `end_date` | datetime | Tanggal selesai sewa |
| `car_cost` | decimal(10,2) | Biaya sewa mobil |
| `driver_cost` | decimal(10,2) | Biaya sopir |
| `total_price` | decimal(10,2) | Total harga keseluruhan |
| `down_payment` | decimal(10,2) | Uang muka (30%) |
| `remaining_payment` | decimal(10,2) | Sisa pembayaran |
| `status` | string | `pending` / `active` / `completed` / `cancelled` |
| `payment_status` | string | `unpaid` / `partially_paid` / `paid` |
| `cancelled_by` | string | Pihak pembatal: `user` / `admin` / `system` (nullable) |
| `pickup_location` | string | Lokasi penjemputan |
| `identity_doc_path` | string | Dokumen identitas (untuk lepas kunci, private storage) |
| `age` | integer | Usia penyewa |
| `birth_date` | date | Tanggal lahir penyewa |
| `address` | text | Alamat penyewa |
| `notes` | text | Catatan tambahan |
| `payment_proof_dp` | string | Bukti transfer DP (private storage) |
| `payment_proof_rest` | string | Bukti transfer pelunasan (private storage) |
| `payment_rejected_reason` | string | Alasan penolakan bukti transfer (nullable) |
| `payment_deadline` | datetime | Batas waktu pembayaran DP (1 jam setelah pesan) |
| `car_condition_id` | FK → car_conditions | Kondisi kendaraan saat booking |
| `car_condition_confirmed` | boolean | Status konfirmasi kondisi oleh penyewa |
| `car_condition_notes` | text | Catatan kondisi dari penyewa |
| `car_condition_confirmed_at` | timestamp | Waktu konfirmasi kondisi |
| `timestamps` | - | created_at, updated_at |

### Tabel `car_conditions`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `car_id` | FK → cars | ID mobil yang diinspeksi |
| `timestamps` | - | created_at, updated_at |

> **Catatan:** Kondisi fisik (eksterior, interior, ban, mesin) kini didokumentasikan melalui **foto per kategori** di tabel `car_condition_photos`, bukan kolom teks per aspek.

### Tabel `car_condition_photos`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `car_condition_id` | FK → car_conditions | ID sesi inspeksi kendaraan |
| `category` | enum | Kategori foto: `eksterior` / `interior` / `ban` / `mesin` |
| `photo_path` | string | Path foto (private storage) |
| `caption` | text | Keterangan / catatan admin untuk foto ini |
| `timestamps` | - | created_at, updated_at |

### Tabel `fines`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `order_id` | FK → orders | ID pesanan (cascade) |
| `type` | string | Jenis denda: `keterlambatan` / `kerusakan` / `kebersihan` / `kelengkapan` (default: keterlambatan) |
| `delay_hours` | integer | Jam keterlambatan (nullable) |
| `amount` | decimal(10,2) | Nominal denda |
| `description` | text | Deskripsi denda (nullable) |
| `proof_image` | string | Foto bukti denda (public storage, nullable) |
| `payment_proof` | string | Bukti transfer pembayaran denda dari penyewa (private storage) |
| `payment_rejected_reason` | string | Alasan penolakan bukti bayar denda (nullable) |
| `status` | string | `unpaid` / `payment_uploaded` / `payment_rejected` / `paid` |
| `timestamps` | - | created_at, updated_at |

### Tabel `testimonials`
| Kolom | Tipe | Deskripsi |
|---|---|---|
| `id` | bigint | Primary key |
| `name` | string | Nama pemberi testimoni |
| `rating` | integer | Rating 1-5 (default: 5) |
| `content` | text | Isi testimonial |
| `is_active` | boolean | Status aktif (default: true) |
| `timestamps` | - | created_at, updated_at |

### Diagram Relasi (ERD)

```
┌──────────┐       ┌──────────┐       ┌──────────┐
│  Users   │──1:N──│  Orders  │──N:1──│   Cars   │
└──────────┘       └──────────┘       └──────────┘
                        │                   │
                       N:1                 1:N
                        │                   │
                   ┌──────────┐      ┌───────────────┐
                   │  Fines   │      │ CarConditions │
                   └──────────┘      └───────────────┘
                                            │
                   ┌──────────┐            1:N
                   │ Drivers  │             │
                   └──────────┘   ┌──────────────────────┐
                        │         │ CarConditionPhotos   │
                       N:1        │ (category: eksterior/│
                        │         │  interior/ban/mesin) │
                   ┌──────────┐   └──────────────────────┘
                   │  Orders  │
                   └──────────┘

Orders ──N:1──► CarConditions (car_condition_id)
Orders ──N:1──► Orders (extended_from_order_id / perpanjangan)
```

---

## 🔄 Alur Penggunaan

### Alur Penyewa

```
1. Registrasi / Login
        │
        ▼
2. Lihat Katalog Mobil
   (cari & filter: merek, tipe, transmisi, harga)
        │
        ▼
3. Pilih Mobil & Lihat Detail
        │
        ▼
4. Buat Pesanan
   ├── Pilih jenis layanan: Lepas Kunci / Dengan Sopir
   ├── Pilih tipe sewa: Harian / Per Jam
   ├── Tentukan tanggal & waktu sewa
   ├── Upload dokumen identitas (jika lepas kunci)
   ├── Pilih sopir (jika dengan sopir)
   └── Konfirmasi kondisi kendaraan (foto inspeksi)
        │
        ▼
5. Upload Bukti Transfer Down Payment (30%)
   (batas waktu: 1 jam dari pemesanan)
        │
        ▼
6. Admin Verifikasi DP → Status Active
   (mobil berubah → rented, email notifikasi terkirim)
        │
        ▼
7. Gunakan Mobil
   (bisa perpanjang sewa jika diperlukan)
        │
        ▼
8. Upload Bukti Transfer Pelunasan (70%)
        │
        ▼
9. Admin Verifikasi Pelunasan
        │
        ▼
10. Pengembalian → Selesai
    │
    ├──► (Opsional) Kirim Review / Testimoni
    └──► (Jika ada denda) Lihat & Bayar Denda
```

### Alur Admin

```
1. Login sebagai Admin
        │
        ▼
2. Dashboard
   ├── Lihat statistik & grafik pendapatan
   ├── Cek pengembalian hari ini
   └── Pantau ketersediaan armada
        │
        ├──► Kelola Mobil (CRUD + upload gambar)
        │
        ├──► Kelola Sopir (CRUD + upload foto/SIM/KTP)
        │
        ├──► Kelola Pesanan
        │    ├── Update status pesanan
        │    ├── Verifikasi bukti transfer DP & Pelunasan
        │    └── Detail & hapus pesanan
        │
        ├──► Catat Kondisi Kendaraan
        │    (inspeksi per kategori: eksterior/interior/ban/mesin + foto)
        │
        ├──► Kelola Denda
        │    (input denda, verifikasi bukti bayar denda penyewa)
        │
        ├──► Kelola Testimonial (approve/reject review penyewa)
        │
        ├──► Kelola Customer (lihat data & riwayat pesanan)
        │
        ├──► Kelola Akun Admin (CRUD akun administrator)
        │
        └──► Cetak Laporan
             (pesanan, pendapatan, denda, kendaraan, kondisi)
```

---

## 🚀 Instalasi & Setup

### Prasyarat
- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL (disarankan via XAMPP)
- Akun Midtrans (untuk payment gateway)

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repository-url> rental-mobil-new
cd rental-mobil-new

# 2. Install dependensi PHP
composer install

# 3. Install dependensi JavaScript
npm install

# 4. Salin file environment
cp .env.example .env

# 5. Generate application key
php artisan key:generate

# 6. Konfigurasi database di file .env
#    Sesuaikan nilai berikut:
#    DB_CONNECTION=mysql
#    DB_DATABASE=rental_mobil
#    DB_USERNAME=root
#    DB_PASSWORD=

# 7. Konfigurasi pengiriman email di file .env (untuk notifikasi)
#    MAIL_MAILER=smtp
#    MAIL_HOST=smtp.example.com
#    MAIL_PORT=587
#    MAIL_USERNAME=your-email
#    MAIL_PASSWORD=your-password
#    MAIL_FROM_ADDRESS=noreply@balisentosa.com

# 8. Jalankan migrasi database
php artisan migrate

# 9. (Opsional) Jalankan seeder untuk data awal
php artisan db:seed

# 10. Buat symbolic link untuk storage
php artisan storage:link

# 11. Jalankan development server
php artisan serve

# 12. Di terminal terpisah, jalankan Vite
npm run dev
```

Akses aplikasi di: `http://localhost:8000`

---

## 📁 Struktur Folder

```
rental-mobil-new/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/                         # Controller halaman admin
│   │   │   │   ├── AdminAccountController     # CRUD akun administrator
│   │   │   │   ├── CarConditionController     # Inspeksi kondisi kendaraan & foto
│   │   │   │   ├── CarController              # CRUD mobil
│   │   │   │   ├── CustomerController         # Manajemen pelanggan/penyewa
│   │   │   │   ├── DashboardController        # Dashboard & statistik
│   │   │   │   ├── DriverController           # CRUD sopir
│   │   │   │   ├── FineController             # Manajemen denda & verifikasi bayar
│   │   │   │   ├── OrderController            # Manajemen pesanan & verifikasi transfer
│   │   │   │   ├── ReportController           # Laporan & cetak
│   │   │   │   └── TestimonialController      # Manajemen testimonial
│   │   │   ├── FrontEnd/                      # Controller halaman publik
│   │   │   │   ├── CarController              # Katalog mobil
│   │   │   │   ├── FineController             # Halaman denda penyewa & upload bukti
│   │   │   │   ├── HomeController             # Homepage
│   │   │   │   ├── OrderController            # Booking, pembayaran & riwayat pesanan
│   │   │   │   └── ReviewController           # Submit review / testimoni
│   │   │   └── Auth/                          # Controller autentikasi
│   │   └── Middleware/
│   │       └── AdminMiddleware                # Proteksi halaman admin
│   └── Models/
│       ├── Car                                # Model mobil
│       ├── CarCondition                       # Model sesi inspeksi kendaraan
│       ├── CarConditionPhoto                  # Model foto inspeksi per kategori
│       ├── Driver                             # Model sopir
│       ├── Fine                               # Model denda
│       ├── Order                              # Model pesanan
│       ├── Testimonial                        # Model testimonial
│       └── User                              # Model pengguna
├── config/
├── database/
│   ├── migrations/                            # 33 file migrasi
│   └── seeders/                          # Seeder data awal
├── resources/
│   ├── css/
│   ├── js/
│   │   ├── admin/                        # JS khusus admin
│   │   │   ├── dashboard.js
│   │   │   ├── car-photos.js
│   │   │   └── reports.js
│   │   └── frontend/                     # JS khusus frontend
│   │       ├── cars.js
│   │       ├── orders.js
│   │       └── reviews.js
│   └── views/
│       ├── admin/                             # View halaman admin
│       │   ├── admins/
│       │   ├── car-conditions/
│       │   ├── cars/
│       │   ├── customers/
│       │   ├── dashboard.blade.php
│       │   ├── drivers/
│       │   ├── fines/
│       │   ├── orders/
│       │   ├── reports/
│       │   └── testimonials/
│       ├── auth/                              # View autentikasi
│       ├── emails/                            # Template email notifikasi
│       ├── frontend/                          # View halaman publik
│       │   ├── about.blade.php
│       │   ├── cars/
│       │   ├── fines/
│       │   ├── home.blade.php
│       │   ├── orders/
│       │   ├── reviews/
│       │   └── terms.blade.php
│       └── layouts/                           # Layout utama
│           ├── app.blade.php                  # Layout frontend
│           └── admin.blade.php                # Layout admin
├── routes/
│   └── web.php                                # Semua definisi route
├── storage/
│   └── app/private/                           # Berkas privat (bukti transfer, foto inspeksi, KTP, SIM)
├── composer.json
├── package.json
├── vite.config.js
└── README.md
```

---

## 👤 Akun Default

Setelah menjalankan seeder (`php artisan db:seed`), akun berikut tersedia:

| Role | Email | Password |
|---|---|---|
| **Admin** | admin@example.com | Acak pada pembuatan akun |
| **Penyewa** | customer@example.com | Acak pada pembuatan akun |

Seeder menggunakan identitas contoh dan tidak menyertakan foto upload, dokumen identitas, atau bukti pembayaran. Mobil dan sopir menggunakan tampilan pengganti saat belum memiliki foto. Seeder tidak mengganti password akun yang sudah ada.

Untuk login pada instalasi lokal baru, tentukan password sendiri melalui `php artisan tinker`:

```php
$user = App\Models\User::where('email', 'admin@example.com')->firstOrFail();
$user->password = Laravel\Prompts\password('Password admin baru');
$user->save();
```

Gunakan `customer@example.com` untuk mengatur password akun penyewa. Jalankan seeder pada database pengembangan yang terpisah: data contoh menggunakan ID tetap dan dapat memperbarui record dengan ID yang sama.

## Berkas yang disertakan di GitHub

- Sertakan source code, migration, seeder, `.env.example`, `composer.lock`, dan `package-lock.json`.
- `.env` beserta variannya, dependensi, cache, log, hasil build, dan berkas upload diabaikan oleh Git. `.env.example` memakai mailer `log`; isi kredensial SMTP hanya pada `.env` lokal jika diperlukan.
- Simpan export database lokal dalam `database/backups/`, yang isinya diabaikan oleh Git. Skema SQL yang sengaja dibagikan dapat diletakkan di luar folder tersebut setelah diperiksa.
- Pertahankan `.gitignore` dalam subfolder agar struktur direktori tersedia setelah clone. Gambar tampilan di `public/images` tetap disertakan, sedangkan upload dalam `cars/` dan `drivers/` tidak.
- Setelah clone, pasang dependensi dengan `composer install` dan `npm ci`, lalu jalankan `npm run build` serta langkah konfigurasi dan migrasi di bagian instalasi.

---

## 📄 Lisensi

Project ini menggunakan framework [Laravel](https://laravel.com) yang berlisensi [MIT](https://opensource.org/licenses/MIT).
