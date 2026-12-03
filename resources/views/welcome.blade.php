<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'FitLog') }} · Personal Fitness Tracker</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5 sm:px-8">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <x-application-logo class="h-9 w-9" />
            <span class="text-xl font-extrabold tracking-tight text-white">FitLog</span>
        </a>
        <nav class="flex items-center gap-2">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm">Buka dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
            @endauth
        </nav>
    </header>

    <main>
        {{-- Hero --}}
        <section class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 pb-16 pt-10 sm:px-8 lg:grid-cols-2 lg:pt-20">
            <div class="pointer-events-none absolute -top-10 left-1/4 h-72 w-72 rounded-full bg-emerald-400/10 blur-3xl"></div>

            <div class="relative">
                <span class="badge badge-green mb-5">Personal fitness tracker</span>
                <h1 class="!text-4xl font-extrabold leading-[1.1] sm:!text-6xl">
                    Catat latihan.<br>
                    Pantau progres.<br>
                    <span class="bg-gradient-to-r from-emerald-300 to-green-500 bg-clip-text text-transparent">Tetap konsisten.</span>
                </h1>
                <p class="mt-6 max-w-lg text-lg text-zinc-400">
                    Satu tempat untuk program latihan, riwayat set dan beban, perubahan berat badan, serta asupan nutrisi harian Anda.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Buka dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">Buat akun gratis</a>
                        <a href="{{ route('login') }}" class="btn">Saya sudah punya akun</a>
                    @endauth
                </div>
            </div>

            {{-- Pratinjau tampilan aplikasi --}}
            <div class="relative">
                <div class="rounded-3xl border border-white/10 bg-zinc-900/70 p-5 shadow-2xl shadow-emerald-500/10 backdrop-blur">
                    <div class="mb-4 flex items-center justify-between">
                        <div>
                            <div class="text-xs uppercase tracking-wider text-zinc-500">Minggu ini</div>
                            <div class="text-lg font-bold text-white">Push Pull Legs</div>
                        </div>
                        <span class="badge badge-green">Aktif</span>
                    </div>

                    <div class="grid grid-cols-3 gap-3">
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                            <div class="text-[11px] uppercase tracking-wider text-zinc-500">Sesi</div>
                            <div class="mt-1 text-2xl font-bold text-white">4</div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                            <div class="text-[11px] uppercase tracking-wider text-zinc-500">Volume</div>
                            <div class="mt-1 text-2xl font-bold text-white">12,4<span class="text-sm text-zinc-500"> t</span></div>
                        </div>
                        <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
                            <div class="text-[11px] uppercase tracking-wider text-zinc-500">Berat</div>
                            <div class="mt-1 text-2xl font-bold text-white">71,0<span class="text-sm text-zinc-500"> kg</span></div>
                        </div>
                    </div>

                    <svg viewBox="0 0 300 90" class="mt-5 h-24 w-full" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="g" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0" stop-color="#34d399" stop-opacity=".4"/>
                                <stop offset="1" stop-color="#34d399" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="M0 20 C40 24 60 40 100 46 C140 52 160 60 200 64 C240 68 270 74 300 78 L300 90 L0 90 Z" fill="url(#g)"/>
                        <path d="M0 20 C40 24 60 40 100 46 C140 52 160 60 200 64 C240 68 270 74 300 78" stroke="#34d399" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                    <p class="mb-0 mt-1 text-center text-xs text-zinc-500">Contoh tampilan, bukan data nyata</p>
                </div>
            </div>
        </section>

        {{-- Fitur --}}
        <section class="mx-auto max-w-6xl px-5 pb-20 sm:px-8">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
                    <span class="mb-4 grid h-11 w-11 place-items-center rounded-xl bg-emerald-400/10 text-emerald-300"><x-icon name="clipboard" class="h-6 w-6" /></span>
                    <h3 class="mb-2">Workout planner</h3>
                    <p class="mb-0 text-sm text-zinc-400">Susun program per hari dari katalog gerakan, lengkap dengan target set dan repetisi.</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
                    <span class="mb-4 grid h-11 w-11 place-items-center rounded-xl bg-emerald-400/10 text-emerald-300"><x-icon name="activity" class="h-6 w-6" /></span>
                    <h3 class="mb-2">Workout log</h3>
                    <p class="mb-0 text-sm text-zinc-400">Catat set, repetisi, dan beban secara langsung. Total volume ter-update tanpa reload halaman.</p>
                </div>
                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-6">
                    <span class="mb-4 grid h-11 w-11 place-items-center rounded-xl bg-emerald-400/10 text-emerald-300"><x-icon name="trend" class="h-6 w-6" /></span>
                    <h3 class="mb-2">Body &amp; nutrition</h3>
                    <p class="mb-0 text-sm text-zinc-400">Pantau berat badan, foto progres privat, serta kalori dan makro harian dalam satu dashboard.</p>
                </div>
            </div>

            <p class="mb-0 mt-10 text-center text-xs text-zinc-500">
                FitLog adalah alat pencatatan pribadi, bukan pengganti konsultasi tenaga kesehatan atau ahli gizi.
            </p>
        </section>
    </main>
</body>
</html>
