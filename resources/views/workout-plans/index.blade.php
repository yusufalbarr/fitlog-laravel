<x-app-layout title="Workout Plans">
    <div class="page-head">
        <div>
            <h1>Workout Plans</h1>
            <p class="muted">Program latihan milik Anda.</p>
        </div>
        <a href="{{ route('workout-plans.create') }}" class="btn btn-primary">Buat program</a>
    </div>

    <div class="card">
        @if ($plans->isEmpty())
            <div class="empty">
                <p>Anda belum punya program latihan.</p>
                <a href="{{ route('workout-plans.create') }}" class="btn btn-primary">Buat program pertama</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Nama</th><th class="num">Gerakan</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($plans as $plan)
                        <tr>
                            <td>
                                <a href="{{ route('workout-plans.show', $plan) }}"><strong>{{ $plan->name }}</strong></a>
                                @if ($plan->description)<div class="muted small">{{ \Illuminate\Support\Str::limit($plan->description, 80) }}</div>@endif
                            </td>
                            <td class="num">{{ $plan->items_count }}</td>
                            <td>@if ($plan->is_active)<span class="badge badge-green">Aktif</span>@else<span class="badge">Nonaktif</span>@endif</td>
                            <td class="right nowrap">
                                <a href="{{ route('workout-sessions.create', ['plan' => $plan->id]) }}" class="btn btn-sm btn-primary">Mulai sesi</a>
                                <a href="{{ route('workout-plans.edit', $plan) }}" class="btn btn-sm">Edit</a>
                                <form class="inline" method="POST" action="{{ route('workout-plans.destroy', $plan) }}" onsubmit="return confirm('Hapus program ini? Riwayat sesi tetap tersimpan.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{ $plans->links() }}
        @endif
    </div>
</x-app-layout>
