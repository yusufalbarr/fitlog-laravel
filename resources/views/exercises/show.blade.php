<x-app-layout :title="$exercise->name">
    <div class="page-head">
        <div>
            <h1>{{ $exercise->name }}</h1>
            <p><span class="badge badge-green">{{ $exercise->muscle_group }}</span>
               @if ($exercise->equipment) <span class="badge">{{ $exercise->equipment }}</span> @endif</p>
        </div>
        <a href="{{ route('exercises.index') }}" class="btn btn-ghost">&larr; Kembali</a>
    </div>

    <div class="grid grid-2">
        {{-- Gambar gerakan --}}
        <div class="card">
            <h2>Gerakan</h2>

            @if ($exercise->imageUrl(0))
                <div class="ex-flip" aria-label="Animasi posisi awal dan akhir {{ $exercise->name }}">
                    <div class="absolute inset-0 grid place-items-center text-zinc-600"><x-icon name="activity" class="h-10 w-10" /></div>
                    <img src="{{ $exercise->imageUrl(0) }}" alt="Posisi awal {{ $exercise->name }}" onerror="this.remove()">
                    <img src="{{ $exercise->imageUrl(1) }}" alt="Posisi akhir {{ $exercise->name }}" onerror="this.remove()">
                </div>

                <div class="mt-3 grid grid-cols-2 gap-3">
                    <figure class="m-0">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-xl border border-white/10 bg-white/5">
                            <img src="{{ $exercise->imageUrl(0) }}" alt="Posisi awal" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                        </div>
                        <figcaption class="mt-1.5 text-center text-xs text-zinc-500">Posisi awal</figcaption>
                    </figure>
                    <figure class="m-0">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-xl border border-white/10 bg-white/5">
                            <img src="{{ $exercise->imageUrl(1) }}" alt="Posisi akhir" loading="lazy" class="absolute inset-0 h-full w-full object-cover" onerror="this.remove()">
                        </div>
                        <figcaption class="mt-1.5 text-center text-xs text-zinc-500">Posisi akhir</figcaption>
                    </figure>
                </div>

                <p class="mb-0 mt-3 text-xs text-zinc-500">
                    Gambar: <a href="https://github.com/yuhonas/free-exercise-db" target="_blank" rel="noopener">free-exercise-db</a> (domain publik). Perlu koneksi internet untuk memuatnya.
                </p>
            @else
                <div class="empty mb-0">
                    <p class="mb-0">Belum ada gambar untuk gerakan ini.</p>
                </div>
            @endif
        </div>

        {{-- Instruksi --}}
        <div class="card">
            <h2>Instruksi singkat</h2>
            <p>{{ $exercise->instructions ?? 'Belum ada instruksi.' }}</p>
            <p class="muted small">Panduan ini bersifat umum. Sesuaikan beban dan teknik dengan kemampuan Anda; konsultasikan dengan pelatih atau tenaga kesehatan bila ragu.</p>
        </div>
    </div>
</x-app-layout>
