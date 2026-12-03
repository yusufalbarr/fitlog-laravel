<x-app-layout title="Edit sesi">
    <div class="page-head">
        <h1>Edit sesi</h1>
    </div>

    @include('partials.errors')

    <form method="POST" action="{{ route('workout-sessions.update', $session) }}" class="card">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="field">
                <label for="session_date">Tanggal</label>
                <input id="session_date" type="date" name="session_date" value="{{ old('session_date', $session->session_date->format('Y-m-d')) }}" required>
            </div>
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required>
                    @foreach (['planned' => 'Direncanakan', 'in_progress' => 'Berlangsung', 'completed' => 'Selesai'] as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $session->status) === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="duration_minutes">Durasi (menit)</label>
                <input id="duration_minutes" type="number" name="duration_minutes" min="1" max="600" value="{{ old('duration_minutes', $session->duration_minutes) }}">
            </div>
        </div>

        <div class="field">
            <label for="notes">Catatan</label>
            <textarea id="notes" name="notes" maxlength="1000">{{ old('notes', $session->notes) }}</textarea>
        </div>

        <div class="actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('workout-sessions.show', $session) }}" class="btn btn-ghost">Batal</a>
        </div>
    </form>
</x-app-layout>
