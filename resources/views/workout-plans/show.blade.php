<x-app-layout :title="$plan->name">
    <div class="page-head">
        <div>
            <h1>{{ $plan->name }}</h1>
            <p>@if ($plan->is_active)<span class="badge badge-green">Aktif</span>@else<span class="badge">Nonaktif</span>@endif</p>
            @if ($plan->description)<p class="muted">{{ $plan->description }}</p>@endif
        </div>
        <div class="actions">
            <a href="{{ route('workout-sessions.create', ['plan' => $plan->id]) }}" class="btn btn-primary">Mulai sesi</a>
            <a href="{{ route('workout-plans.edit', $plan) }}" class="btn">Edit</a>
            <a href="{{ route('workout-plans.index') }}" class="btn btn-ghost">&larr; Kembali</a>
        </div>
    </div>

    @foreach ($itemsByDay as $day => $items)
        <div class="card">
            <h2>{{ $day }}</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Gerakan</th><th>Kelompok otot</th><th class="num">Target</th></tr></thead>
                    <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td>
                                <a href="{{ route('exercises.show', $item->exercise) }}" class="flex items-center gap-3 font-medium text-white hover:text-emerald-300">
                                    <x-exercise-thumb :exercise="$item->exercise" class="!h-10 !w-10" />
                                    <span>{{ $item->exercise->name }}</span>
                                </a>
                            </td>
                            <td><span class="badge">{{ $item->exercise->muscle_group }}</span></td>
                            <td class="num">{{ $item->target_sets }} × {{ $item->target_reps }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach
</x-app-layout>
