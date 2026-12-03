# FitLog – Personal Fitness Tracker

Aplikasi web (Laravel 13) untuk mencatat latihan, menyusun program workout, memantau berat badan dan foto progres, serta merekap nutrisi harian dalam satu tempat. Dibuat sebagai personal project mata kuliah **Pengembangan Aplikasi Web Lanjut**

> FitLog adalah alat pencatatan pribadi. Data kalori, makro, berat badan, dan persentase lemak berasal dari input pengguna, **bukan** diagnosis atau saran medis.

## Latar belakang & tujuan

Catatan latihan biasanya tersebar di notes, spreadsheet, atau ingatan. Akibatnya sulit membandingkan beban dan frekuensi dari minggu ke minggu, perubahan tubuh tidak terdokumentasi, dan nutrisi terpisah dari aktivitas. FitLog menyatukan semuanya agar konsistensi dan progres mudah dilihat.

## Fitur utama

| Modul | Fungsi |
|---|---|
| Autentikasi | Registrasi, login, logout, reset password, ubah profil/password |
| Dashboard | Sesi minggu ini, berat terakhir, nutrisi hari ini, grafik berat, aktivitas terbaru, tombol perbarui ringkasan (AJAX) |
| Exercise Library | 30 gerakan awal (seeder), filter kelompok otot & pencarian |
| Workout Plans | CRUD program: gerakan, pembagian hari, target set × repetisi |
| Workout Sessions | Mulai sesi, catat set via **fetch/AJAX**, total volume real-time, tandai selesai, riwayat + filter tanggal & kelompok otot |
| Body Progress | Berat, lemak tubuh, lingkar pinggang, foto progres (privat), grafik |
| Nutrition Log | Catatan makanan, kalori & makro, total harian, rekap 7 hari |

## Teknologi

Laravel 13, PHP ≥ 8.3, **Laravel Breeze (stack Blade)** untuk autentikasi, Tailwind CSS 3 + Vite, Alpine.js, Chart.js (dibundel, tanpa CDN), Eloquent ORM, SQLite (default) atau MySQL/MariaDB, JavaScript `fetch()`. Tampilan: dark mode hitam dengan aksen hijau emerald, layout sidebar responsif.

## Instalasi

Prasyarat: PHP 8.3+ (ekstensi `pdo_sqlite`/`pdo_mysql`, `mbstring`, `fileinfo`, `gd` untuk tes upload), Composer, **Node.js 18+ dan npm** (untuk membangun CSS/JS).

```bash
cd fitlog-laravel
composer install
composer run setup      
npm install
npm run build           
php artisan serve
```

Selama pengembangan UI, jalankan `npm run dev` di terminal terpisah (hot reload).

Buka <http://localhost:8000>. Akun demo: `demo@gmail.com` / `password` 
**Windows PowerShell / Laragon** (perintah `cp`, `touch`, dan `&&` tidak berlaku di PowerShell lama):


```powershell
composer install
Copy-Item .env.example .env
New-Item database\database.sqlite -ItemType File
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Jika Anda sudah punya proyek berjalan dan hanya mengganti kodenya: pertahankan `.env` dan `database/database.sqlite` lama Anda (skema database tidak berubah), lalu jalankan `composer install`, `npm install`, `npm run build`.

### Memakai MySQL / MariaDB

Buat database kosong `fitlog`, lalu di `.env` ubah `DB_CONNECTION=mysql` dan isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`. Jalankan `php artisan migrate --seed`.


### Reset password

Email memakai `MAIL_MAILER=log`; tautan reset ada di `storage/logs/laravel.log`.

## Pengujian

```bash
composer test      # atau: php artisan test
```

`tests/Feature/Auth/AuthFlowTest.php` menguji alur Breeze (login, rate limit, registrasi, reset & ganti password, profil, hapus akun). `tests/Feature/FitlogTest.php` mencakup checklist blueprint: halaman privat butuh login; Pengguna A tidak bisa melihat/mengubah/menghapus data Pengguna B lewat ID URL (403); validasi menolak input kosong/negatif/file salah; foto lama terhapus saat diganti/dihapus; AJAX menangani sukses dan 422; dashboard hanya menghitung data akun aktif.

## Pemetaan 10 modul Laravel

| # | Modul | Implementasi |
|---|---|---|
| 1 | Instalasi & arsitektur | `bootstrap/app.php`, `.env.example`, struktur MVC, `.gitignore` |
| 2 | Routing & Controller | `routes/web.php` dengan named route; controller per fitur di `app/Http/Controllers` |
| 3 | Blade | komponen Blade (`x-app-layout`, `x-guest-layout`, `x-icon`, `x-modal`, dst.), partial (`errors`, `_form`, `_status`), `@foreach`/`@forelse`, `@error`, `@push`, paginasi kustom |
| 4 | Request & Response | `$request->validate()`, pesan error Indonesia (`lang/id`), `old()` input, redirect + flash, response JSON |
| 5 | Migration & Eloquent | `database/migrations`, model + relasi + casts, eager loading (`with`, `withCount`), subquery volume |
| 6 | CRUD | `Route::resource`, route model binding, pagination riwayat |
| 7 | File Storage | Upload foto progres di disk **privat**, validasi `image|mimes|max`, hapus file lama, disajikan lewat route terotorisasi |
| 8 | Authentication | Struktur **Laravel Breeze (Blade)**: `Auth/*Controller`, `LoginRequest` (rate limit), `routes/auth.php`, profil + hapus akun, komponen `x-guest-layout` / `x-app-layout` |
| 9 | Middleware & otorisasi | `auth`/`guest`/`throttle`, `OwnerPolicy` + 4 policy turunan, `Gate::authorize`, respons 403 |
| 10 | AJAX & JSON API | `fetch()` + `X-CSRF-TOKEN` + `Accept: application/json`, `WorkoutSetResource`, validasi JSON 422 |

> Catatan Breeze: berkas Breeze (controller, request, route, komponen Blade, view auth/profil) sudah termasuk di proyek ini, jadi **tidak perlu** menjalankan `php artisan breeze:install` lagi (itu akan menimpa tampilan). Verifikasi email dan konfirmasi password bawaan Breeze sengaja tidak disertakan karena tidak dibutuhkan blueprint; keduanya dapat ditambahkan kemudian.

## Struktur database

```
users ─┬─< workout_plans ──< workout_plan_exercises >── exercises
       ├─< workout_sessions ──< workout_sets >── exercises
       │        └── workout_plan_id (nullable, null on delete)
       ├─< body_progress
       └─< nutrition_logs
```

- `workout_plan_exercises` menyimpan **target** program; `workout_sets` menyimpan **hasil aktual** — keduanya tidak dicampur.
- Semua tabel milik pengguna memakai `user_id` dengan `on delete cascade`.
- `body_progress.photo_path` hanya menyimpan path; file ada di `storage/app/private/body-progress/{user_id}/`.

## Endpoint JSON (AJAX)

Semua membutuhkan sesi login + CSRF token.

| Method | URL | Fungsi |
|---|---|---|
| GET | `/ajax/summary` | Ringkasan dashboard (sesi minggu ini, berat terakhir, nutrisi hari ini) |
| POST | `/workout-sessions/{id}/sets` | Tambah set `{exercise_id, reps, weight_kg}` → `201 {data, summary}` / `422 {errors}` |
| DELETE | `/workout-sets/{id}` | Hapus set → `{summary}` |

## Keamanan

- Semua halaman privat di balik middleware `auth`; login dibatasi 5 percobaan gagal per email+IP (rate limiter Breeze).
- `OwnerPolicy` memastikan hanya pemilik yang dapat `view/update/delete`; berlaku juga untuk endpoint JSON dan foto.
- Program pada form sesi divalidasi `exists` dengan filter `user_id` pemilik.
- Foto progres privat (tidak di `public/`), hanya terbaca lewat `/body-progress/{id}/photo` oleh pemiliknya.
- `.env` tidak ikut Git; gunakan `.env.example`.

## Struktur proyek

```
app/Http/Controllers/    controller (Auth/ gaya Breeze, Dashboard, WorkoutPlan, WorkoutSession, WorkoutSet, BodyProgress, NutritionLog, ...)
app/Http/Resources/      WorkoutSetResource
app/Models/              User, Exercise, WorkoutPlan, WorkoutPlanExercise, WorkoutSession, WorkoutSet, BodyProgress, NutritionLog
app/View/Components/      AppLayout, GuestLayout
app/Http/Requests/       LoginRequest, ProfileUpdateRequest
app/Policies/            OwnerPolicy + policy per model
database/migrations|seeders
lang/id/                 terjemahan validasi, auth, password
resources/views/         Blade (layouts, auth, dashboard, workout-*, body-progress, nutrition-logs, profile)
resources/css/app.css    tema FitLog (Tailwind); resources/js/app.js = Alpine + Chart.js
tests/Feature/           pengujian
```





