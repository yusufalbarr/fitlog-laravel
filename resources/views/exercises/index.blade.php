<x-app-layout title="Exercise Library">
    <div class="page-head">
        <div>
            <h1>Exercise Library</h1>
            <p class="muted">Katalog gerakan latihan beserta kelompok otot dan instruksi singkat.</p>
        </div>
    </div>

    <form method="GET" class="filters">
        <div class="field">
            <label for="q">Cari</label>
            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Nama gerakan">
        </div>
        <div class="field">
            <label for="muscle_group">Kelompok otot</label>
            <select id="muscle_group" name="muscle_group">
                <option value="">Semua</option>
                @foreach ($muscleGroups as $group)
                    <option value="{{ $group }}" @selected(request('muscle_group') === $group)>{{ $group }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn">Terapkan</button>
        @if (request()->hasAny(['q', 'muscle_group']))
            <a href="{{ route('exercises.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card">
        @if ($exercises->isEmpty())
            <div class="empty"><p>Tidak ada gerakan yang cocok. Pastikan seeder sudah dijalankan: <code>php artisan db:seed</code>.</p></div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Gerakan</th><th>Kelompok otot</th><th>Alat</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($exercises as $exercise)
                        <tr>
                            <td>
                                <a href="{{ route('exercises.show', $exercise) }}" class="flex items-center gap-3 font-medium text-white hover:text-emerald-300">
                                    <x-exercise-thumb :exercise="$exercise" />
                                    <span>{{ $exercise->name }}</span>
                                </a>
                            </td>
                            <td><span class="badge badge-green">{{ $exercise->muscle_group }}</span></td>
                            <td class="muted">{{ $exercise->equipment ?? '-' }}</td>
                            <td class="right"><a href="{{ route('exercises.show', $exercise) }}" class="btn btn-sm btn-ghost">Detail</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $exercises->links() }}
        @endif
    </div>
</x-app-layout>
