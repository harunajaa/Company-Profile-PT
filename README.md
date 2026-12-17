# laravel-webjurnal

Website Company Profile berbasis Laravel 11 + Blade + Tailwind CSS (CDN), meniru struktur & tampilan indostorage.com.

Folder ini adalah **project Laravel lengkap** (skeleton inti + kode custom sudah ditulis penuh). Karena environment pembuatan project ini tidak memiliki akses ke packagist.org, folder `vendor/` (dependency Composer) **belum ada** dan harus digenerate di komputer kamu sendiri.

## Cara Menjalankan

1. Pastikan sudah terinstal: PHP >= 8.2, Composer, dan MySQL (atau ganti ke SQLite).

2. Masuk ke folder project:
   ```bash
   cd laravel-webjurnal
   ```

3. Install dependency PHP:
   ```bash
   composer install
   ```

4. Generate application key (jika belum ada di `.env`):
   ```bash
   php artisan key:generate
   ```

5. Atur koneksi database di file `.env` (default MySQL, database `laravel_webjurnal`):
   ```
   DB_CONNECTION=mysql
   DB_DATABASE=laravel_webjurnal
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Buat database `laravel_webjurnal` terlebih dahulu di MySQL.

   **Alternatif cepat tanpa MySQL (SQLite):**
   ```bash
   touch database/database.sqlite
   ```
   lalu ubah `.env`:
   ```
   DB_CONNECTION=sqlite
   ```                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              

6. Jalankan migration & seeder:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. Jalankan server lokal:
   ```bash
   php artisan serve
   ```

8. Buka browser: http://127.0.0.1:8000

## Struktur Fitur

- **Home** (`/`) — Hero section, keunggulan, ringkasan layanan, CTA.
- **About Us** (`/about-us`) — Profil perusahaan, visi & misi.
- **Services** (`/services`) — Daftar layanan IT/Data Storage, detail per layanan di `/services/{slug}`.
- **Portfolio** (`/portfolio`) — Daftar proyek/klien dengan pagination.
- **Contact** (`/contact`) — Form kontak lengkap dengan validasi, flash message sukses/error, tersimpan ke tabel `messages`.

## Tabel Database

- `services` — Layanan/produk perusahaan.
- `portfolios` — Projek/klien.
- `messages` — Pesan dari form kontak.

## Catatan

- Tailwind CSS dimuat via CDN di `resources/views/layouts/app.blade.php`, jadi tidak perlu `npm run dev`.
- Jika ingin menambahkan panel admin untuk CRUD `services`/`portfolios`/`messages`, struktur model & migration sudah siap dan tinggal dibuatkan controller + view admin.
