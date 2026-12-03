@php
    $hour = now()->hour;
    $greeting = $hour < 11 ? 'Selamat pagi' : ($hour < 15 ? 'Selamat siang' : ($hour < 18 ? 'Selamat sore' : 'Selamat malam'));
@endphp

<x-app-layout title="Dashboard">
    {{-- Hero --}}
    <section class="relative mb-6 overflow-hidden rounded-3xl border border-white/10 bg-gradient-to-br from-emerald-500/20 via-zinc-900/80 to-zinc-900/60 p-6 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-emerald-400/20 blur-3xl"></div>

        <div class="relative flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="mb-1 text-sm font-semibold text-emerald-300">{{ $greeting }}</p>
                <h1>Halo, {{ auth()->user()->name }}</h1>
                <p class="mb-0 mt-2 max-w-md text-sm text-zinc-400">Siap mencatat latihan hari ini? Konsistensi kecil yang rutin lebih berarti daripada satu sesi besar.</p>
            </div>
            <div class="actions">
                <button type="button" id="refresh-summary" class="btn btn-sm">Perbarui ringkasan</button>
                <a href="{{ route('workout-sessions.create') }}" class="btn btn-primary">
                    <x-icon name="plus" class="h-4 w-4" /> Mulai sesi
                </a>
            </div>
        </div>
    </section>

    {{-- Statistik --}}
    <div class="grid grid-3" style="margin-bottom:1.5rem">
        <div class="stat">
            <div class="flex items-start justify-between">
                <div class="label">Workout minggu ini</div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-emerald-400/10 text-emerald-300"><x-icon name="activity" /></span>
            </div>
            <div class="value"><span id="stat-week">{{ $summary['week_sessions'] }}</span> <small>sesi selesai</small></div>
        </div>

        <div class="stat">
            <div class="flex items-start justify-between">
                <div class="label">Berat badan terakhir</div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-sky-400/10 text-sky-300"><x-icon name="scale" /></span>
            </div>
            <div class="value">
                <span id="stat-weight">{{ $summary['latest_weight'] !== null ? number_format($summary['latest_weight'], 1, ',', '.') : '-' }}</span> <small>kg</small>
            </div>
            <div class="sub" id="stat-weight-date">{{ $summary['latest_weight_date'] ?? 'Belum ada catatan' }}</div>
        </div>

        <div class="stat">
            <div class="flex items-start justify-between">
                <div class="label">Nutrisi hari ini</div>
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-400/10 text-amber-300"><x-icon name="flame" /></span>
            </div>
            <div class="value"><span id="stat-cal">{{ number_format($summary['nutrition']['calories'], 0, ',', '.') }}</span> <small>kkal</small></div>
            <div class="sub">
                P <span id="stat-protein">{{ $summary['nutrition']['protein'] }}</span> g ·
                K <span id="stat-carbs">{{ $summary['nutrition']['carbs'] }}</span> g ·
                L <span id="stat-fat">{{ $summary['nutrition']['fat'] }}</span> g
            </div>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="card">
            <h2>Grafik berat badan</h2>
            @if (count($chart['data']) > 1)
                <div class="chart-box">
                    <canvas data-weight-chart data-chart="{{ json_encode($chart) }}"></canvas>
                </div>
            @else
                <div class="empty">
                    <p>Grafik muncul setelah minimal 2 catatan berat badan.</p>
                    <a href="{{ route('body-progress.create') }}" class="btn btn-sm">Catat berat badan</a>
                </div>
            @endif
        </div>

        <div class="card">
            <h2>Aktivitas terbaru</h2>
            @forelse ($recentSessions as $s)
                <div class="flex items-center justify-between gap-4 border-t border-white/5 py-3 first:border-t-0 first:pt-0">
                    <div class="min-w-0">
                        <a href="{{ route('workout-sessions.show', $s) }}" class="block truncate font-semibold text-white hover:text-emerald-300">{{ $s->plan?->name ?? 'Sesi bebas' }}</a>
                        <div class="text-xs text-zinc-500">{{ $s->session_date->format('d M Y') }} · {{ $s->sets_count }} set</div>
                    </div>
                    @include('workout-sessions._status', ['status' => $s->status])
                </div>
            @empty
                <div class="empty">
                    <p>Belum ada sesi latihan.</p>
                    <a href="{{ route('workout-sessions.create') }}" class="btn btn-sm btn-primary">Mulai sesi pertama</a>
                </div>
            @endforelse
        </div>
    </div>

    @push('scripts')
    <script>
        (function () {
            const fmt = (n, d = 0) => Number(n).toLocaleString('id-ID', { maximumFractionDigits: d });

            document.getElementById('refresh-summary').addEventListener('click', async function () {
                this.disabled = true;
                try {
                    const res = await fetch(@json(route('ajax.summary')), {
                        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin',
                    });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    const d = (await res.json()).data;
                    document.getElementById('stat-week').textContent = d.week_sessions;
                    document.getElementById('stat-weight').textContent = d.latest_weight === null ? '-' : fmt(d.latest_weight, 1);
                    document.getElementById('stat-weight-date').textContent = d.latest_weight_date || 'Belum ada catatan';
                    document.getElementById('stat-cal').textContent = fmt(d.nutrition.calories);
                    document.getElementById('stat-protein').textContent = d.nutrition.protein;
                    document.getElementById('stat-carbs').textContent = d.nutrition.carbs;
                    document.getElementById('stat-fat').textContent = d.nutrition.fat;
                } catch (e) {
                    alert('Gagal memperbarui ringkasan. Coba lagi.');
                } finally {
                    this.disabled = false;
                }
            });
        })();
    </script>
    @endpush
</x-app-layout>
