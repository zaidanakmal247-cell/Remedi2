# JobFinder – Portal Lowongan Kerja Kabupaten Bandung

Asesmen Praktikum 2.2 PABW, **Jalur A**: Laravel HMVC (nwidart/laravel-modules), Blade, Bootstrap 5, dan AJAX jQuery.

## Kebutuhan
PHP 8.3 atau lebih baru, Composer, MySQL (XAMPP/Laragon).

## Cara menjalankan
1. Nyalakan MySQL, lalu buat database bernama `jobfinder`.
2. Di folder proyek, jalankan:

       composer install
       copy .env.example .env        (Linux/Mac: cp .env.example .env)
       php artisan key:generate
       php artisan migrate --seed
       php artisan storage:link
       php artisan serve

3. Buka http://localhost:8000

Jika password MySQL Anda tidak kosong, ubah `DB_PASSWORD` di `.env`.

## Akun dari Seeder
| Role    | Email                  | Password |
|---------|------------------------|----------|
| Admin   | admin@jobfinder.test   | password |
| Pelamar | pelamar@jobfinder.test | password |

## Peta kode
| Bagian | Lokasi |
|---|---|
| Login, register, logout | `app/Http/Controllers/Auth/AuthController.php` |
| Middleware role | `app/Http/Middleware/RoleMiddleware.php`, didaftarkan di `bootstrap/app.php` |
| CRUD lowongan | `Modules/Lowongan` |
| CRUD lamaran (AJAX + upload CV) | `Modules/Lamaran` (AJAX di `resources/views/index.blade.php`) |
| Layout dan navbar | `resources/views/layouts`, `resources/views/partials` |
| Halaman 403 | `resources/views/errors/403.blade.php` |

## Screenshot untuk laporan
- Error 403: login sebagai pelamar, buka `/lowongan/create`.
- Bukti AJAX: buka menu Lamaran, tekan F12, pilih Network lalu Fetch/XHR, kemudian kirim, ubah, dan hapus lamaran.
