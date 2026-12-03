<x-app-layout :title="$exercise->name">
    <div class="page-head">
        <div>
            <h1>{{ $exercise->name }}</h1>
            <p><span class="badge badge-green">{{ $exercise->muscle_group }}</span>
               @if ($exercise->equipment) <span class="badge">{{ $exercise->equipment }}</span> @endif</p>
        </div>
        <a href="{{ route('exercises.index') }}" class="btn btn-ghost">&larr; Kembali</a>
    </div>

    <div class="card">
        <h2>Instruksi singkat</h2>
        <p>{{ $exercise->instructions ?? 'Belum ada instruksi.' }}</p>
        <p class="muted small">Panduan ini bersifat umum. Sesuaikan beban dan teknik dengan kemampuan Anda; konsultasikan dengan pelatih atau tenaga kesehatan bila ragu.</p>
    </div>
</x-app-layout>
