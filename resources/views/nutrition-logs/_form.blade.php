@include('partials.errors')

<form method="POST" action="{{ $action }}" class="card">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="form-row">
        <div class="field">
            <label for="logged_at">Tanggal</label>
            <input id="logged_at" type="date" name="logged_at"
                   value="{{ old('logged_at', isset($log) ? $log->logged_at->format('Y-m-d') : ($defaultDate ?? now()->toDateString())) }}" required>
        </div>
        <div class="field" style="grid-column: span 2">
            <label for="food_name">Nama makanan</label>
            <input id="food_name" type="text" name="food_name" maxlength="150" value="{{ old('food_name', $log->food_name ?? '') }}" required>
        </div>
        <div class="field">
            <label for="serving_amount">Porsi (opsional)</label>
            <input id="serving_amount" type="text" name="serving_amount" maxlength="80" placeholder="mis. 1 piring / 150 g"
                   value="{{ old('serving_amount', $log->serving_amount ?? '') }}">
        </div>
    </div>

    <div class="form-row">
        <div class="field">
            <label for="calories">Kalori (kkal)</label>
            <input id="calories" type="number" name="calories" step="0.1" min="0" max="20000" value="{{ old('calories', $log->calories ?? '') }}" required>
        </div>
        <div class="field">
            <label for="protein_g">Protein (g)</label>
            <input id="protein_g" type="number" name="protein_g" step="0.1" min="0" max="2000" value="{{ old('protein_g', $log->protein_g ?? '') }}">
        </div>
        <div class="field">
            <label for="carbs_g">Karbohidrat (g)</label>
            <input id="carbs_g" type="number" name="carbs_g" step="0.1" min="0" max="2000" value="{{ old('carbs_g', $log->carbs_g ?? '') }}">
        </div>
        <div class="field">
            <label for="fat_g">Lemak (g)</label>
            <input id="fat_g" type="number" name="fat_g" step="0.1" min="0" max="2000" value="{{ old('fat_g', $log->fat_g ?? '') }}">
        </div>
    </div>
    <div class="hint" style="margin:-.5rem 0 1rem">Nilai nutrisi adalah catatan dari input Anda, bukan hasil analisis laboratorium.</div>

    <div class="field">
        <label for="notes">Catatan (opsional)</label>
        <textarea id="notes" name="notes" maxlength="1000">{{ old('notes', $log->notes ?? '') }}</textarea>
    </div>

    <div class="actions">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        <a href="{{ route('nutrition-logs.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>
