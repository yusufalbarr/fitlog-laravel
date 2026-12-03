<div class="item-row" data-item-row>
    <div class="field">
        <label>Gerakan</label>
        <select name="items[{{ $i }}][exercise_id]" required>
            <option value="">Pilih gerakan</option>
            @foreach ($exercises->groupBy('muscle_group') as $group => $list)
                <optgroup label="{{ $group }}">
                    @foreach ($list as $exercise)
                        <option value="{{ $exercise->id }}" @selected((string) ($item['exercise_id'] ?? '') === (string) $exercise->id)>{{ $exercise->name }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>Hari</label>
        <input type="text" name="items[{{ $i }}][day_label]" value="{{ $item['day_label'] ?? 'Hari 1' }}" maxlength="50" required>
    </div>
    <div class="field">
        <label>Set</label>
        <input type="number" name="items[{{ $i }}][target_sets]" value="{{ $item['target_sets'] ?? 3 }}" min="1" max="20" required>
    </div>
    <div class="field">
        <label>Reps</label>
        <input type="number" name="items[{{ $i }}][target_reps]" value="{{ $item['target_reps'] ?? 10 }}" min="1" max="200" required>
    </div>
    <button type="button" class="btn btn-sm btn-danger" data-remove-item aria-label="Hapus baris">&times;</button>
</div>
