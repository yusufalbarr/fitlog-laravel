@php
    $items = old('items');
    if ($items === null) {
        $items = isset($plan) && $plan->items->isNotEmpty()
            ? $plan->items->map(fn ($it) => $it->only(['exercise_id', 'day_label', 'target_sets', 'target_reps']))->all()
            : [['exercise_id' => '', 'day_label' => 'Hari 1', 'target_sets' => 3, 'target_reps' => 10]];
    }
    $items = array_values($items);
@endphp

@include('partials.errors')

<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST') @method($method) @endif

    <div class="card">
        <div class="field">
            <label for="name">Nama program</label>
            <input id="name" type="text" name="name" value="{{ old('name', $plan->name ?? '') }}" maxlength="100" required>
        </div>
        <div class="field">
            <label for="description">Deskripsi (opsional)</label>
            <textarea id="description" name="description" maxlength="1000">{{ old('description', $plan->description ?? '') }}</textarea>
        </div>
        <label class="checkbox">
            <input type="checkbox" name="is_active" value="1" @checked(session()->hasOldInput() ? old('is_active') : ($plan->is_active ?? true))>
            Tandai sebagai program aktif
        </label>
    </div>

    <div class="card">
        <div class="page-head" style="margin-bottom:.5rem">
            <div>
                <h2>Gerakan dalam program</h2>
                <p class="muted small">Atur gerakan, pembagian hari, dan target set × repetisi. Ini adalah <em>target</em>, hasil latihan aktual dicatat di sesi.</p>
            </div>
            <button type="button" id="add-item" class="btn btn-sm">+ Tambah gerakan</button>
        </div>

        <div id="items">
            @foreach ($items as $i => $item)
                @include('workout-plans._item', ['i' => $i, 'item' => $item, 'exercises' => $exercises])
            @endforeach
        </div>

        <template id="item-template">
            @include('workout-plans._item', ['i' => '__INDEX__', 'item' => [], 'exercises' => $exercises])
        </template>
    </div>

    <div class="actions">
        <button type="submit" class="btn btn-primary">{{ $submit }}</button>
        <a href="{{ route('workout-plans.index') }}" class="btn btn-ghost">Batal</a>
    </div>
</form>

@push('scripts')
<script>
    (function () {
        const container = document.getElementById('items');
        const template = document.getElementById('item-template');
        let counter = {{ count($items) }};

        document.getElementById('add-item').addEventListener('click', function () {
            const html = template.innerHTML.replaceAll('__INDEX__', counter++);
            container.insertAdjacentHTML('beforeend', html);
        });

        container.addEventListener('click', function (e) {
            const btn = e.target.closest('[data-remove-item]');
            if (!btn) return;
            if (container.querySelectorAll('[data-item-row]').length <= 1) {
                alert('Program minimal memiliki satu gerakan.');
                return;
            }
            btn.closest('[data-item-row]').remove();
        });
    })();
</script>
@endpush
