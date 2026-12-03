@include('partials.errors')

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="form-row">
        <div class="field">
            <label for="recorded_at">Tanggal</label>
            <input id="recorded_at" type="date" name="recorded_at" max="{{ now()->toDateString() }}"
                   value="{{ old('recorded_at', isset($record) ? $record->recorded_at->format('Y-m-d') : now()->toDateString()) }}" required>
        </div>
        <div class="field">
            <label for="weight_kg">Berat badan (kg)</label>
            <input id="weight_kg" type="number" name="weight_kg" step="0.01" min="20" max="400"
                   value="{{ old('weight_kg', $record->weight_kg ?? '') }}" required>
        </div>
        <div class="field">
            <label for="body_fat_percent">Lemak tubuh % (opsional)</label>
            <input id="body_fat_percent" type="number" name="body_fat_percent" step="0.1" min="1" max="70"
                   value="{{ old('body_fat_percent', $record->body_fat_percent ?? '') }}">
        </div>
        <div class="field">
            <label for="waist_cm">Lingkar pinggang cm (opsional)</label>
            <input id="waist_cm" type="number" name="waist_cm" step="0.1" min="30" max="250"
                   value="{{ old('waist_cm', $record->waist_cm ?? '') }}">
        </div>
    </div>

    <div class="field">
        <label for="photo">Foto progres (opsional)</label>
        @if (isset($record) && $record->photo_path)
            <img class="photo-preview" src="{{ route('body-progress.photo', $record) }}" alt="Foto progres saat ini">
            <label class="checkbox"><input type="checkbox" name="remove_photo" value="1"> Hapus foto ini</label>
            <div class="hint">Unggah foto baru untuk menggantinya.</div>
        @endif
        <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
        <div class="hint">JPG, PNG, atau WEBP, maksimal 2 MB. Foto bersifat privat dan hanya dapat dilihat oleh Anda.</div>
    </div>

    <div class="field">
        <label for="notes">Catatan (opsional)</label>
        <textarea id="notes" name="notes" maxlength="1000">{{ old('notes', $record->notes ?? '') }}</textarea>
    </div>

    <div class="actions">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        <a href="{{ route('body-progress.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
