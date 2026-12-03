<x-app-layout title="Sessions / History">
    <div class="page-head">
        <div>
            <h1>Riwayat sesi</h1>
            <p class="muted">Semua sesi latihan Anda, terbaru di atas.</p>
        </div>
        <a href="{{ route('workout-sessions.create') }}" class="btn btn-primary">Mulai sesi</a>
    </div>

    @include('partials.errors')

    <form method="GET" class="filters">
        <div class="field">
            <label for="from">Dari tanggal</label>
            <input id="from" type="date" name="from" value="{{ request('from') }}">
        </div>
        <div class="field">
            <label for="to">Sampai tanggal</label>
            <input id="to" type="date" name="to" value="{{ request('to') }}">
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
        <button type="submit" class="btn">Filter</button>
        @if (request()->hasAny(['from', 'to', 'muscle_group']))
            <a href="{{ route('workout-sessions.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card">
        @if ($sessions->isEmpty())
            <div class="empty">
                <p>{{ request()->hasAny(['from', 'to', 'muscle_group']) ? 'Tidak ada sesi yang cocok dengan filter.' : 'Belum ada sesi latihan.' }}</p>
                <a href="{{ route('workout-sessions.create') }}" class="btn btn-primary">Mulai sesi</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Tanggal</th><th>Program</th><th>Status</th><th class="num">Set</th><th class="num">Volume (kg)</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($sessions as $s)
                        <tr>
                            <td class="nowrap"><a href="{{ route('workout-sessions.show', $s) }}">{{ $s->session_date->format('d M Y') }}</a></td>
                            <td>{{ $s->plan?->name ?? 'Sesi bebas' }}</td>
                            <td>@include('workout-sessions._status', ['status' => $s->status])</td>
                            <td class="num">{{ $s->sets_count }}</td>
                            <td class="num">{{ number_format((float) $s->volume, 0, ',', '.') }}</td>
                            <td class="right nowrap">
                                <a href="{{ route('workout-sessions.show', $s) }}" class="btn btn-sm">Buka</a>
                                <form class="inline" method="POST" action="{{ route('workout-sessions.destroy', $s) }}" onsubmit="return confirm('Hapus sesi ini beserta seluruh setnya?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $sessions->links() }}
        @endif
    </div>
</x-app-layout>
