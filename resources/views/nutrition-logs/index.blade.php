<x-app-layout title="Nutrition Log">
    <div class="page-head">
        <div>
            <h1>Nutrition Log</h1>
            <p class="muted">Catatan makanan harian dan total kalori serta makro.</p>
        </div>
        <a href="{{ route('nutrition-logs.create', ['date' => $date->toDateString()]) }}" class="btn btn-primary">Tambah makanan</a>
    </div>

    @include('partials.errors')

    <form method="GET" class="filters">
        <div class="field">
            <label for="date">Tanggal</label>
            <input id="date" type="date" name="date" value="{{ $date->toDateString() }}">
        </div>
        <button type="submit" class="btn">Lihat</button>
        @unless ($date->isToday())
            <a href="{{ route('nutrition-logs.index') }}" class="btn btn-ghost">Hari ini</a>
        @endunless
    </form>

    <div class="grid grid-4" style="margin-bottom:1.25rem">
        <div class="stat"><div class="label">Kalori</div><div class="value">{{ number_format($totals['calories'], 0, ',', '.') }} <small>kkal</small></div></div>
        <div class="stat"><div class="label">Protein</div><div class="value">{{ $totals['protein'] }} <small>g</small></div></div>
        <div class="stat"><div class="label">Karbohidrat</div><div class="value">{{ $totals['carbs'] }} <small>g</small></div></div>
        <div class="stat"><div class="label">Lemak</div><div class="value">{{ $totals['fat'] }} <small>g</small></div></div>
    </div>

    <div class="card">
        <h2>{{ $date->format('d M Y') }}</h2>
        @if ($logs->isEmpty())
            <div class="empty">
                <p>Belum ada makanan yang dicatat pada tanggal ini.</p>
                <a href="{{ route('nutrition-logs.create', ['date' => $date->toDateString()]) }}" class="btn btn-primary">Tambah makanan</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Makanan</th><th class="num">Kkal</th><th class="num">P (g)</th><th class="num">K (g)</th><th class="num">L (g)</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($logs as $log)
                        <tr>
                            <td>{{ $log->food_name }}
                                @if ($log->serving_amount)<div class="muted small">{{ $log->serving_amount }}</div>@endif
                            </td>
                            <td class="num">{{ number_format((float) $log->calories, 0, ',', '.') }}</td>
                            <td class="num">{{ (float) $log->protein_g }}</td>
                            <td class="num">{{ (float) $log->carbs_g }}</td>
                            <td class="num">{{ (float) $log->fat_g }}</td>
                            <td class="right nowrap">
                                <a href="{{ route('nutrition-logs.edit', $log) }}" class="btn btn-sm">Edit</a>
                                <form class="inline" method="POST" action="{{ route('nutrition-logs.destroy', $log) }}" onsubmit="return confirm('Hapus catatan makanan ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    @if ($history->isNotEmpty())
        <div class="card">
            <h2>7 hari terakhir</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Tanggal</th><th class="num">Kkal</th><th class="num">P (g)</th><th class="num">K (g)</th><th class="num">L (g)</th></tr></thead>
                    <tbody>
                    @foreach ($history as $day)
                        <tr>
                            <td><a href="{{ route('nutrition-logs.index', ['date' => $day->logged_at->toDateString()]) }}">{{ $day->logged_at->format('d M Y') }}</a></td>
                            <td class="num">{{ number_format((float) $day->calories, 0, ',', '.') }}</td>
                            <td class="num">{{ round((float) $day->protein, 1) }}</td>
                            <td class="num">{{ round((float) $day->carbs, 1) }}</td>
                            <td class="num">{{ round((float) $day->fat, 1) }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>
