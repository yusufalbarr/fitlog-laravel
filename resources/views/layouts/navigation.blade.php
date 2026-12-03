@php
    $links = [
        ['dashboard', 'Dashboard', 'dashboard', 'dashboard'],
        ['workout-plans.index', 'Workout Plans', 'workout-plans.*', 'clipboard'],
        ['exercises.index', 'Exercise Library', 'exercises.*', 'book'],
        ['workout-sessions.index', 'Sesi & Riwayat', 'workout-sessions.*', 'activity'],
        ['body-progress.index', 'Body Progress', 'body-progress.*', 'trend'],
        ['nutrition-logs.index', 'Nutrition Log', 'nutrition-logs.*', 'utensils'],
    ];
    $authUser = auth()->user();
@endphp

{{-- Bar atas (khusus layar kecil) --}}
<header class="sticky top-0 z-30 flex items-center justify-between border-b border-white/10 bg-zinc-950/80 px-4 py-3 backdrop-blur lg:hidden">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
        <x-application-logo class="h-8 w-8" />
        <span class="text-lg font-extrabold tracking-tight text-white">FitLog</span>
    </a>
    <button type="button" @click="sidebar = true" class="rounded-lg p-2 text-zinc-300 hover:bg-white/10" aria-label="Buka menu">
        <x-icon name="menu" class="h-6 w-6" />
    </button>
</header>

{{-- Latar gelap saat menu terbuka di layar kecil --}}
<div x-show="sidebar" x-cloak x-transition.opacity @click="sidebar = false" class="fixed inset-0 z-40 bg-black/70 backdrop-blur-sm lg:hidden"></div>

<aside
    :class="sidebar ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col gap-6 border-r border-white/10 bg-zinc-950/95 px-4 py-5 backdrop-blur transition-transform duration-200 lg:translate-x-0 lg:bg-zinc-950/60"
    aria-label="Navigasi utama"
>
    <div class="flex items-center justify-between px-1">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <x-application-logo />
            <span class="text-xl font-extrabold tracking-tight text-white">FitLog</span>
        </a>
        <button type="button" @click="sidebar = false" class="rounded-lg p-1.5 text-zinc-400 hover:bg-white/10 lg:hidden" aria-label="Tutup menu">
            <x-icon name="close" class="h-5 w-5" />
        </button>
    </div>

    <nav class="flex flex-1 flex-col gap-1 overflow-y-auto">
        @foreach ($links as [$routeName, $label, $pattern, $icon])
            <x-nav-link :href="route($routeName)" :active="request()->routeIs($pattern)" :icon="$icon">{{ $label }}</x-nav-link>
        @endforeach
    </nav>

    <div class="rounded-2xl border border-white/10 bg-white/5 p-3">
        <div class="flex items-center gap-3">
            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-emerald-300 to-green-600 text-sm font-bold text-zinc-950">
                {{ mb_strtoupper(mb_substr($authUser->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <div class="truncate text-sm font-semibold text-white">{{ $authUser->name }}</div>
                <div class="truncate text-xs text-zinc-500">{{ $authUser->email }}</div>
            </div>
        </div>
        <div class="mt-3 grid grid-cols-2 gap-2">
            <a href="{{ route('profile.edit') }}" class="btn btn-sm {{ request()->routeIs('profile.*') ? 'btn-primary' : '' }}">Profil</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-danger w-full">Keluar</button>
            </form>
        </div>
    </div>
</aside>
