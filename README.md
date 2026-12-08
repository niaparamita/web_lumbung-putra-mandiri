# Website PT. LUMBUNG PUTRA MANDIRI (v2 — Laravel 12)

Website company profile money changer berbasis **Laravel 12** (PHP 8.2+).

## Fitur
**Publik:** Beranda · Kurs Mata Uang (+ pencarian & kalkulator estimasi) · Produk/Layanan · Tentang Kami (+ badge izin BI) · Lokasi (peta, petunjuk arah, jam buka + status buka/tutup WITA) · Kontak (2 nomor WhatsApp).

Tampilan v2: navy + emas dengan gradient (hero, header halaman, tombol, kartu, footer), font Plus Jakarta Sans + Inter (Google Fonts), ikon SVG, responsif desktop/mobile, kontras WCAG AA.

**Admin (`/admin`):**
- Login admin (dibatasi 5 percobaan/menit)
- Kurs & Mata Uang: CRUD + **update kurs semua mata uang sekaligus** dari satu tabel
- Layanan: CRUD, urutan tampil, aktif/nonaktif
- Konten Website: profil, visi-misi, alamat, telepon, WhatsApp, email, jam operasional, peta, catatan kurs

## Instal di Laragon (Windows)
Butuh: Laragon dengan **PHP 8.2+** dan Composer (sudah bawaan Laragon). Ekstensi `pdo_mysql`, `mbstring`, `openssl`, `fileinfo` aktif (Laragon: menu PHP > Extensions). **Tidak perlu Node/npm** (CSS sudah statis di `public/css`).

1. Ambil kode ke folder `www` Laragon, misal `D:\laragon\www\lumbung-putra-mandiri`. Lewat Terminal Laragon:
   ```bat
   cd D:\laragon\www
   git clone https://github.com/<username-github>/web_lumbung-putra-mandiri.git lumbung-putra-mandiri
   ```
   (Atau ekstrak zip proyek ke folder tersebut.) File `.env`, folder `vendor/`, dan database tidak ikut di repo, jadi langkah 4 wajib dijalankan setelah clone.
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

## Data di seeder
**Data asli** (dari pemilik, Desember 2026): alamat Jln. By Pass Ngurah Rai 208 Sanur, WhatsApp 0812-3931-1012 & 0821-4552-8913, jam buka, link Google Maps, izin BI 28/20/KEP.GBI/Dpr/2026, kurs 27/11/2026 USD 18.075 · AUD 11.925 · EUR 19.850 · JPY 112,50.

**Kurs satu angka vs beli/jual:** kurs dari poster hanya satu angka, jadi kurs jual = kurs beli dan website menampilkan satu kolom "Kurs". Jika admin mengisi kurs jual yang berbeda, website otomatis menampilkan dua kolom "Kami beli / Kami jual".

**Belum ada (disembunyikan di website sampai diisi lewat admin > Konten Website):** email, telepon kantor, sejarah, visi, misi.

**8 mata uang lain** (SGD, MYR, SAR, CNY, GBP, HKD, KRW, THB) = data contoh: nonaktif dengan kurs 0, tidak tampil. Isi kurs dan aktifkan di admin bila tersedia.

**Zona waktu:** `APP_TIMEZONE=Asia/Makassar` (WITA, Bali).

⚠️ `php artisan db:seed` menimpa konten & layanan dengan data awal. Jalankan hanya saat instalasi pertama atau bila memang ingin reset.

### Update dari v1 (database sudah ada)
Tidak ada migrasi baru. Cukup jalankan `php artisan migrate:fresh --seed` (menghapus isi database lalu mengisi ulang) atau `php artisan db:seed` (menimpa konten).

## Struktur penting
- `routes/web.php` — semua rute
- `app/Http/Controllers/PageController.php` — halaman publik
- `app/Http/Controllers/Admin/*` — admin
- `app/Models/Setting.php` — daftar field konten yang bisa diubah admin
- `database/seeders/DatabaseSeeder.php` — data contoh
- `app/Support/BusinessHours.php` — jam buka & status buka/tutup
- `resources/views/` — tampilan (Blade), `public/css/site.css` & `admin.css` — gaya, `public/images/logo.png` — logo
