# Website PT. LUMBUNG PUTRA MANDIRI (v1 — Laravel 12)

Website company profile money changer berbasis **Laravel 12** (PHP 8.2+).

## Fitur
**Publik:** Beranda · Kurs Mata Uang (+ kalkulator estimasi) · Produk/Layanan · Tentang Kami · Kontak (peta Google Maps, tombol WhatsApp).

**Admin (`/admin`):**
- Login admin (dibatasi 5 percobaan/menit)
- Kurs & Mata Uang: CRUD + **update kurs semua mata uang sekaligus** dari satu tabel
- Layanan: CRUD, urutan tampil, aktif/nonaktif
- Konten Website: profil, visi-misi, alamat, telepon, WhatsApp, email, jam operasional, peta, catatan kurs

## Instal di Laragon (Windows)
Butuh: Laragon dengan **PHP 8.2+** dan Composer (sudah bawaan Laragon). Ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` aktif (Laragon: menu PHP > Extensions). **Tidak perlu Node/npm** (CSS sudah statis di `public/css`).

1. Ekstrak zip ke folder `www` Laragon, misal `D:\laragon\www\lumbung-putra-mandiri`.
2. Klik **Start All** di Laragon (Apache + MySQL).
3. Buat database: buka **HeidiSQL** (tombol Database di Laragon) atau phpMyAdmin, buat database baru `lumbung_putra_mandiri` (collation `utf8mb4_unicode_ci`).
   Atau lewat Terminal Laragon: `mysql -u root -e "CREATE DATABASE lumbung_putra_mandiri CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"`
4. Buka **Terminal** Laragon, masuk ke folder proyek:
   ```bat
   cd D:\laragon\www\lumbung-putra-mandiri
   composer install
   copy .env.example .env
   php artisan key:generate
   php artisan migrate --seed
   ```
   `.env.example` sudah diset ke MySQL Laragon (user `root`, password kosong, database `lumbung_putra_mandiri`). Sesuaikan kalau berbeda.
5. Buka di browser:
   - Virtual host Laragon (klik kanan Laragon > Apache > Reload setelah ekstrak): http://lumbung-putra-mandiri.test, lalu set `APP_URL=http://lumbung-putra-mandiri.test` di `.env`
   - Atau `php artisan serve` lalu http://localhost:8000
6. Admin: `/admin`, login awal `admin@lumbungputramandiri.com` / `GantiPassword123!`
   (bisa diatur lewat `ADMIN_EMAIL` & `ADMIN_PASSWORD` di `.env` sebelum `migrate --seed`). **Wajib ganti sebelum online.**

Tes otomatis: `php artisan test` (memakai SQLite di memori, tidak menyentuh database MySQL Anda; butuh ekstensi `pdo_sqlite`).

### Opsi: SQLite (uji cepat tanpa MySQL)
Di `.env` ganti blok DB menjadi `DB_CONNECTION=sqlite` saja, lalu `type nul > database\database.sqlite` dan `php artisan migrate --seed`.

### Catatan: Laragon + XAMPP di satu laptop
Bisa, asal tidak dijalankan bersamaan: keduanya memakai port 80 (Apache) dan 3306 (MySQL). Matikan satu sebelum menyalakan yang lain, atau ganti port salah satunya. Pastikan juga `php -v` di terminal yang Anda pakai menunjuk ke PHP yang benar (PATH Windows bisa mengarah ke PHP XAMPP).

## Produksi (ringkas)
Isi `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` sesuai MySQL di hosting, lalu `php artisan migrate --seed`. `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://www.lumbungputramandiri.com`, document root ke folder `public/`, aktifkan HTTPS, lalu
`php artisan config:cache route:cache view:cache`.

## ⚠️ Data contoh (harus diganti lewat admin)
- Alamat, telepon, WhatsApp, email, jam operasional, lokasi peta → **fiktif**
- Angka kurs 12 mata uang → **perkiraan, bukan kurs resmi**
- Visi & misi → disusun dari profil perusahaan, mohon dikoreksi
- Logo → sementara teks "LPM"

## Struktur penting
- `routes/web.php` — semua rute
- `app/Http/Controllers/PageController.php` — halaman publik
- `app/Http/Controllers/Admin/*` — admin
- `app/Models/Setting.php` — daftar field konten yang bisa diubah admin
- `database/seeders/DatabaseSeeder.php` — data contoh
- `resources/views/` — tampilan (Blade), `public/css/` — gaya
# web_lumbung-putra-mandiri
