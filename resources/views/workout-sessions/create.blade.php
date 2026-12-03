<x-app-layout title="Mulai sesi">
    <div class="page-head">
        <h1>Mulai sesi latihan</h1>
    </div>

    @include('partials.errors')

    <form method="POST" action="{{ route('workout-sessions.store') }}" class="card">
        @csrf

        <div class="form-row">
            <div class="field">
                <label for="workout_plan_id">Program (opsional)</label>
                <select id="workout_plan_id" name="workout_plan_id">
                    <option value="">Sesi bebas (tanpa program)</option>
                    @foreach ($plans as $plan)
                        <option value="{{ $plan->id }}" @selected((string) old('workout_plan_id', $selectedPlan) === (string) $plan->id)>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="session_date">Tanggal</label>
                <input id="session_date" type="date" name="session_date" value="{{ old('session_date', now()->toDateString()) }}" required>
            </div>
        </div>

        <div class="field">
            <label for="notes">Catatan (opsional)</label>
            <textarea id="notes" name="notes" maxlength="1000">{{ old('notes') }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Mulai</button>
            <a href="{{ route('workout-sessions.index') }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-app-layout>
