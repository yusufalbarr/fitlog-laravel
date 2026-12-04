# FitLog – Personal Fitness Tracker

FitLog adalah aplikasi web berbasis **Laravel 13** untuk membantu pengguna mencatat latihan, menyusun program workout, memantau progres tubuh, dan merekap asupan nutrisi harian dalam satu aplikasi.

Proyek ini dikembangkan sebagai personal project untuk mata kuliah **Pengembangan Aplikasi Web Lanjut**.

> **Catatan:** FitLog merupakan alat pencatatan dan pemantauan pribadi. Data kalori, makronutrien, berat badan, dan persentase lemak tubuh berasal dari input pengguna. Informasi yang ditampilkan bukan diagnosis maupun pengganti saran tenaga medis.

## Daftar Isi

- [Latar Belakang](#latar-belakang)
- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Persyaratan Sistem](#persyaratan-sistem)
- [Instalasi](#instalasi)
- [Konfigurasi Database](#konfigurasi-database)
- [Akun Demo](#akun-demo)
- [Pengujian](#pengujian)
- [Pemetaan Materi Laravel](#pemetaan-materi-laravel)
- [Struktur Database](#struktur-database)
- [Endpoint JSON](#endpoint-json)
- [Keamanan dan Privasi](#keamanan-dan-privasi)
- [Struktur Direktori](#struktur-direktori)

## Latar Belakang

Catatan latihan sering kali tersebar di berbagai tempat, seperti aplikasi notes, spreadsheet, atau ingatan pengguna. Kondisi tersebut membuat progres latihan sulit dibandingkan dari waktu ke waktu. Dokumentasi perubahan tubuh dan pencatatan nutrisi juga sering terpisah dari aktivitas latihan.

FitLog dikembangkan untuk menyatukan pencatatan tersebut. Dengan menyimpan data latihan, program workout, progres tubuh, dan nutrisi dalam satu aplikasi, pengguna dapat meninjau aktivitas serta memantau perkembangannya secara lebih teratur.

## Fitur Utama

| Modul | Deskripsi |
|---|---|
| Autentikasi dan Profil | Registrasi, login, logout, reset password, pengelolaan profil, dan perubahan password. |
| Dashboard | Ringkasan sesi latihan minggu ini, berat badan terakhir, nutrisi hari ini, grafik berat badan, aktivitas terbaru, dan pembaruan ringkasan menggunakan AJAX. |
| Exercise Library | Daftar gerakan latihan, pencarian, filter kelompok otot, serta gambar gerakan berupa thumbnail dan ilustrasi tahapan gerakan. |
| Workout Plans | Membuat, melihat, mengubah, dan menghapus program latihan; mengatur gerakan, pembagian hari, serta target set dan repetisi. |
| Workout Sessions | Memulai sesi latihan, mencatat set menggunakan `fetch()`/AJAX, melihat total volume secara real-time, menyelesaikan sesi, dan melihat riwayat latihan dengan filter. |
| Body Progress | Mencatat berat badan, persentase lemak tubuh, lingkar pinggang, foto progres privat, dan grafik perkembangan. |
| Nutrition Log | Mencatat makanan, kalori, protein, karbohidrat, dan lemak; melihat total nutrisi harian serta rekap tujuh hari. |

## Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8.3+ dan Laravel 13 |
| Autentikasi | Laravel Breeze dengan Blade |
| Frontend | Blade, Tailwind CSS 3, Vite, dan Alpine.js |
| Grafik | Chart.js |
| Database | SQLite atau MySQL/MariaDB |
| Interaksi asinkron | JavaScript `fetch()` dan JSON |
| ORM | Eloquent ORM |

Antarmuka menggunakan tema gelap dengan aksen hijau emerald dan layout sidebar yang responsif. Chart.js dibundel bersama aset aplikasi sehingga grafik tidak bergantung pada CDN.

## Persyaratan Sistem

Pastikan perangkat telah memiliki:

- PHP 8.3 atau versi lebih baru.
- Ekstensi PHP yang diperlukan, termasuk `mbstring`, `fileinfo`, `pdo_sqlite` atau `pdo_mysql`, dan `gd` untuk pengujian upload gambar.
- Composer.
- Node.js 18 atau versi lebih baru beserta npm.
- SQLite untuk konfigurasi database bawaan, atau MySQL/MariaDB jika menggunakan database tersebut.

## Instalasi

### 1. Clone repository

```bash
git clone https://github.com/yusufalbarr/fitlog-laravel.git
cd fitlog-laravel
```

### 2. Instal dependensi PHP

```bash
composer install
```

### 3. Siapkan file environment

Salin `.env.example` menjadi `.env`.

**Windows PowerShell:**

```powershell
Copy-Item .env.example .env
```

**Linux/macOS:**

```bash
cp .env.example .env
```

### 4. Siapkan database SQLite

Jika menggunakan SQLite bawaan, buat file database terlebih dahulu.

**Windows PowerShell:**

```powershell
New-Item database\database.sqlite -ItemType File
```

**Linux/macOS:**

```bash
touch database/database.sqlite
```

Pastikan konfigurasi `.env` menggunakan:

```env
DB_CONNECTION=sqlite
```

### 5. Buat application key dan jalankan migrasi

```bash
php artisan key:generate
php artisan migrate --seed
```

Perintah migrasi akan membuat tabel yang diperlukan, sedangkan `--seed` akan mengisi data awal, termasuk data exercise dari seeder.

### 6. Instal dan build aset frontend

```bash
npm install
npm run build
```

### 7. Jalankan aplikasi

```bash
php artisan serve
```

Buka aplikasi melalui:

```text
http://localhost:8000
```

Untuk pengembangan frontend dengan hot reload, jalankan perintah berikut di terminal terpisah:

```bash
npm run dev
```

### Catatan untuk proyek yang sudah pernah dijalankan

Jika repository sudah pernah dipasang dan database telah berisi data, jangan membuat ulang atau menghapus file `.env` dan `database/database.sqlite`. Setelah mengambil perubahan kode terbaru, jalankan:

```bash
composer install
php artisan migrate --seed
npm install
npm run build
```

Perintah `php artisan migrate --seed` menjalankan migrasi yang belum diterapkan dan seeder. Hindari `migrate:fresh` jika ingin mempertahankan data database yang sudah ada karena perintah tersebut menghapus seluruh tabel sebelum membuatnya kembali.

## Konfigurasi Database

### SQLite

SQLite merupakan konfigurasi bawaan. Pastikan file `database/database.sqlite` tersedia dan `.env` berisi:

```env
DB_CONNECTION=sqlite
```

### MySQL/MariaDB

1. Buat database kosong dengan nama `fitlog`.
2. Sesuaikan konfigurasi berikut di file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=fitlog
DB_USERNAME=root
DB_PASSWORD=
```

3. Jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

Sesuaikan nama pengguna dan password database dengan konfigurasi lokal masing-masing.

## Akun Demo

Jika database telah diisi menggunakan seeder proyek, gunakan akun demo berikut:

| Email | Password |
|---|---|
| `demo@gmail.com` | `password` |

Untuk penggunaan pribadi atau deployment, ubah kredensial demo dan jangan gunakan password tersebut sebagai kredensial akun sebenarnya.

## Pengujian

Jalankan seluruh pengujian menggunakan PHPUnit:

```bash
vendor/bin/phpunit
```

Untuk menjalankan pengujian fitur gambar exercise secara khusus:

```bash
vendor/bin/phpunit --filter ExerciseImageTest
```

Pengujian yang tersedia mencakup alur autentikasi, validasi input, akses data berdasarkan kepemilikan pengguna, pengelolaan foto progres, interaksi AJAX, ringkasan dashboard, dan tampilan gambar exercise.

## Pemetaan Materi Laravel

| No. | Materi | Implementasi dalam FitLog |
|---:|---|---|
| 1 | Instalasi dan Arsitektur | Konfigurasi aplikasi melalui `bootstrap/app.php`, `.env.example`, struktur MVC, dan `.gitignore`. |
| 2 | Routing dan Controller | Named route pada `routes/web.php` dan controller per fitur di `app/Http/Controllers`. |
| 3 | Blade Templating | Layout dan komponen Blade, partial view, perulangan, validasi tampilan, serta pagination. |
| 4 | Request dan Response | Validasi request, pesan kesalahan berbahasa Indonesia, old input, redirect, flash message, dan JSON response. |
| 5 | Migration dan Eloquent | Migration, model, relasi, casts, eager loading, dan query agregasi. |
| 6 | CRUD | Pengelolaan data melalui resource route, route model binding, dan pagination riwayat. |
| 7 | File Storage | Upload foto progres ke penyimpanan privat, validasi file, penghapusan file lama, dan akses melalui route terotorisasi. |
| 8 | Authentication | Autentikasi Laravel Breeze (Blade), registrasi, login, logout, reset password, dan pengelolaan profil. |
| 9 | Middleware dan Otorisasi | Middleware `auth`, `guest`, dan `throttle`, serta `OwnerPolicy` dan policy turunan untuk membatasi akses data. |
| 10 | AJAX dan JSON | JavaScript `fetch()`, CSRF token, `WorkoutSetResource`, dan respons validasi JSON dengan status 422. |

> **Catatan Laravel Breeze:** Komponen dan berkas autentikasi Breeze sudah menjadi bagian dari proyek. Instalasi ulang melalui `php artisan breeze:install` tidak diperlukan karena dapat menimpa penyesuaian tampilan yang sudah ada.

## Struktur Database

Relasi utama antartabel dalam aplikasi:

```text
users
 ├── workout_plans
 │    └── workout_plan_exercises ── exercises
 ├── workout_sessions
 │    └── workout_sets ──────────── exercises
 ├── body_progress
 └── nutrition_logs
```

Beberapa ketentuan struktur data:

- `workout_plan_exercises` menyimpan target latihan dalam program, sedangkan `workout_sets` menyimpan hasil aktual dari sesi latihan.
- Data yang dimiliki pengguna dihubungkan melalui `user_id` dan menggunakan aturan penghapusan relasi sesuai kebutuhan.
- `body_progress.photo_path` menyimpan lokasi file foto progres. File disimpan pada area privat, bukan di direktori publik.

## Endpoint JSON

Endpoint berikut digunakan untuk interaksi AJAX dan memerlukan sesi login serta CSRF token.

| Method | URL | Fungsi |
|---|---|---|
| `GET` | `/ajax/summary` | Mengambil ringkasan dashboard, termasuk sesi minggu ini, berat badan terakhir, dan nutrisi hari ini. |
| `POST` | `/workout-sessions/{id}/sets` | Menambahkan set latihan dengan data `exercise_id`, `reps`, dan `weight_kg`. Mengembalikan status `201` saat berhasil atau `422` jika validasi gagal. |
| `DELETE` | `/workout-sets/{id}` | Menghapus catatan set latihan dan mengembalikan ringkasan terbaru. |

## Keamanan dan Privasi

- Halaman privat dilindungi middleware `auth`.
- Percobaan login dibatasi menggunakan rate limiter autentikasi.
- Policy kepemilikan memastikan pengguna hanya dapat mengakses dan mengelola data miliknya sendiri.
- Validasi kepemilikan diterapkan pada data yang digunakan dalam sesi latihan dan endpoint terkait.
- Foto progres disimpan di storage privat dan hanya dapat diakses melalui route yang memeriksa otorisasi pemilik.
- File `.env` tidak disertakan dalam repository. Gunakan `.env.example` sebagai acuan konfigurasi dan jangan mengunggah kredensial atau secret ke Git.

## Struktur Direktori

```text
app/
├── Http/
│   ├── Controllers/       Controller aplikasi dan autentikasi
│   ├── Requests/          Form request dan validasi
│   └── Resources/         Resource untuk respons JSON
├── Models/                Model Eloquent
├── Policies/              Policy otorisasi
└── View/Components/       Komponen layout Blade

database/
├── migrations/            Struktur tabel database
└── seeders/               Data awal aplikasi

lang/id/                   Terjemahan bahasa Indonesia
resources/
├── css/                   Stylesheet aplikasi
├── js/                    JavaScript aplikasi
└── views/                 Template dan komponen Blade

routes/                    Definisi route aplikasi
tests/Feature/             Pengujian fitur aplikasi
```

---

**Repository:** [github.com/yusufalbarr/fitlog-laravel](https://github.com/yusufalbarr/fitlog-laravel)
