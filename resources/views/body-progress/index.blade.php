<x-app-layout title="Body Progress">
    <div class="page-head">
        <div>
            <h1>Body Progress</h1>
            <p class="muted">Berat badan, ukuran tubuh, dan foto progres. Semua berasal dari input Anda sendiri dan bukan diagnosis medis.</p>
        </div>
        <a href="{{ route('body-progress.create') }}" class="btn btn-primary">Catat progres</a>
    </div>

    @if (count($chart['data']) > 1)
        <div class="card">
            <h2>Grafik berat badan</h2>
            <div class="chart-box"><canvas data-weight-chart data-chart="{{ json_encode($chart) }}"></canvas></div>
        </div>
    @endif

    <div class="card">
        @if ($records->isEmpty())
            <div class="empty">
                <p>Belum ada catatan progres tubuh.</p>
                <a href="{{ route('body-progress.create') }}" class="btn btn-primary">Catat pertama kali</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Foto</th><th>Tanggal</th><th class="num">Berat (kg)</th><th class="num">Lemak %</th><th class="num">Pinggang (cm)</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($records as $r)
                        <tr>
                            <td>
                                @if ($r->photo_path)
                                    <a href="{{ route('body-progress.photo', $r) }}" target="_blank" rel="noopener"><img class="thumb" src="{{ route('body-progress.photo', $r) }}" alt="Foto progres {{ $r->recorded_at->format('d M Y') }}"></a>
                                @else
                                    <span class="muted">-</span>
                                @endif
                            </td>
                            <td class="nowrap">{{ $r->recorded_at->format('d M Y') }}
                                @if ($r->notes)<div class="muted small">{{ \Illuminate\Support\Str::limit($r->notes, 40) }}</div>@endif
                            </td>
                            <td class="num">{{ number_format((float) $r->weight_kg, 1, ',', '.') }}</td>
                            <td class="num">{{ $r->body_fat_percent !== null ? number_format((float) $r->body_fat_percent, 1, ',', '.') : '-' }}</td>
                            <td class="num">{{ $r->waist_cm !== null ? number_format((float) $r->waist_cm, 1, ',', '.') : '-' }}</td>
                            <td class="right nowrap">
                                <a href="{{ route('body-progress.edit', $r) }}" class="btn btn-sm">Edit</a>
                                <form class="inline" method="POST" action="{{ route('body-progress.destroy', $r) }}" onsubmit="return confirm('Hapus catatan ini beserta fotonya?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $records->links() }}
        @endif
    </div>
</x-app-layout>
