<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $attributes->has('title') ? $attributes->get('title').' · ' : '' }}{{ config('app.name', 'FitLog') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- Panel merek (layar besar) --}}
        <div class="relative hidden flex-col justify-between overflow-hidden border-r border-white/10 bg-gradient-to-br from-emerald-500/20 via-zinc-950 to-zinc-950 p-12 lg:flex">
            <div class="pointer-events-none absolute -left-24 top-1/3 h-80 w-80 rounded-full bg-emerald-400/15 blur-3xl"></div>

            <a href="{{ route('home') }}" class="relative flex items-center gap-3">
                <x-application-logo class="h-10 w-10" />
                <span class="text-2xl font-extrabold tracking-tight text-white">FitLog</span>
            </a>

            <div class="relative">
                <h2 class="text-4xl font-extrabold leading-tight text-white xl:text-5xl">
                    Latihan tercatat.<br>
                    <span class="bg-gradient-to-r from-emerald-300 to-green-500 bg-clip-text text-transparent">Progres terlihat.</span>
                </h2>
                <p class="mt-5 max-w-md text-zinc-400">Satu tempat untuk program latihan, riwayat beban, perubahan berat badan, dan nutrisi harian Anda.</p>

                <ul class="mt-8 space-y-3 text-sm text-zinc-300">
                    <li class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-400/10 text-emerald-300"><x-icon name="clipboard" class="h-4 w-4" /></span> Susun program per hari dengan target set &amp; repetisi</li>
                    <li class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-400/10 text-emerald-300"><x-icon name="activity" class="h-4 w-4" /></span> Catat set secara langsung, volume dihitung otomatis</li>
                    <li class="flex items-center gap-3"><span class="grid h-8 w-8 place-items-center rounded-lg bg-emerald-400/10 text-emerald-300"><x-icon name="shield" class="h-4 w-4" /></span> Foto progres bersifat privat, hanya Anda yang melihat</li>
                </ul>
            </div>

            <p class="relative text-xs text-zinc-500">&copy; {{ date('Y') }} FitLog &middot; Alat pencatatan pribadi, bukan saran medis.</p>
        </div>

        {{-- Form --}}
        <div class="flex items-center justify-center px-5 py-10">
            <div class="w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 flex items-center justify-center gap-3 lg:hidden">
                    <x-application-logo class="h-10 w-10" />
                    <span class="text-2xl font-extrabold tracking-tight text-white">FitLog</span>
                </a>

                <div class="rounded-2xl border border-white/10 bg-zinc-900/60 p-7 shadow-2xl shadow-black/30 backdrop-blur sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>
