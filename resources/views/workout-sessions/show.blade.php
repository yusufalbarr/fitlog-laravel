<x-app-layout :title="'Sesi '.$session->session_date->format('d M Y')">
    <div class="page-head">
        <div>
            <h1>Sesi {{ $session->session_date->format('d M Y') }}</h1>
            <p>
                @include('workout-sessions._status', ['status' => $session->status])
                <span class="muted">{{ $session->plan?->name ?? 'Sesi bebas' }}</span>
                @if ($session->duration_minutes) <span class="muted">· {{ $session->duration_minutes }} menit</span> @endif
            </p>
            @if ($session->notes)<p class="muted">{{ $session->notes }}</p>@endif
        </div>
        <div class="actions">
            <a href="{{ route('workout-sessions.edit', $session) }}" class="btn">Edit</a>
            <a href="{{ route('workout-sessions.index') }}" class="btn btn-ghost">&larr; Riwayat</a>
        </div>
    </div>

    <div class="grid grid-2" style="margin-bottom:1.25rem">
        <div class="stat">
            <div class="label">Total set</div>
            <div class="value" id="total-sets">{{ $summary['total_sets'] }}</div>
        </div>
        <div class="stat">
            <div class="label">Total volume</div>
            <div class="value"><span id="total-volume">{{ number_format($summary['total_volume'], 0, ',', '.') }}</span> <small>kg</small></div>
            <div class="sub">reps × beban, dijumlahkan seluruh set</div>
        </div>
    </div>

    @if ($session->plan)
        <div class="card">
            <h2>Target program: {{ $session->plan->name }}</h2>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Hari</th><th>Gerakan</th><th class="num">Target</th></tr></thead>
                    <tbody>
                    @foreach ($session->plan->items as $item)
                        <tr>
                            <td class="muted">{{ $item->day_label }}</td>
                            <td>{{ $item->exercise->name }}</td>
                            <td class="num">{{ $item->target_sets }} × {{ $item->target_reps }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @unless ($session->isCompleted())
        <div class="card">
            <h2>Catat set</h2>
            <div id="set-errors" class="alert alert-error" role="alert" hidden></div>

            <form id="set-form" action="{{ route('workout-sessions.sets.store', $session) }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="field" style="grid-column: span 2">
                        <label for="exercise_id">Gerakan</label>
                        <select id="exercise_id" name="exercise_id" required>
                            <option value="">Pilih gerakan</option>
                            @if ($planExercises->isNotEmpty())
                                <optgroup label="Dari program">
                                    @foreach ($planExercises as $ex)
                                        <option value="{{ $ex->id }}">{{ $ex->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endif
                            @foreach ($otherExercises->groupBy('muscle_group') as $group => $list)
                                <optgroup label="{{ $group }}">
                                    @foreach ($list as $ex)
                                        <option value="{{ $ex->id }}">{{ $ex->name }}</option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="reps">Repetisi</label>
                        <input id="reps" type="number" name="reps" min="1" max="200" required>
                    </div>
                    <div class="field">
                        <label for="weight_kg">Beban (kg)</label>
                        <input id="weight_kg" type="number" name="weight_kg" min="0" max="1000" step="0.25" value="0" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary" id="set-submit">Tambah set</button>
            </form>
        </div>
    @endunless

    <div class="card">
        <h2>Set yang dicatat</h2>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Gerakan</th><th class="num">Set</th><th class="num">Reps</th><th class="num">Beban (kg)</th><th class="num">Volume</th><th></th></tr>
                </thead>
                <tbody id="sets-body">
                @foreach ($session->sets as $set)
                    <tr id="set-{{ $set->id }}">
                        <td>{{ $set->exercise->name }}</td>
                        <td class="num">{{ $set->set_number }}</td>
                        <td class="num">{{ $set->reps }}</td>
                        <td class="num">{{ rtrim(rtrim(number_format((float) $set->weight_kg, 2, '.', ''), '0'), '.') }}</td>
                        <td class="num">{{ number_format($set->volume(), 0, ',', '.') }}</td>
                        <td class="right">
                            @unless ($session->isCompleted())
                                <button type="button" class="btn btn-sm btn-danger js-delete-set" data-url="{{ route('workout-sets.destroy', $set) }}" data-row="set-{{ $set->id }}">Hapus</button>
                            @endunless
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div id="sets-empty" class="empty" @if ($session->sets->isNotEmpty()) hidden @endif>
            <p>Belum ada set yang dicatat.</p>
        </div>
    </div>

    @unless ($session->isCompleted())
        <div class="card">
            <h2>Selesaikan sesi</h2>
            <form method="POST" action="{{ route('workout-sessions.complete', $session) }}" class="filters" style="margin:0">
                @csrf @method('PATCH')
                <div class="field">
                    <label for="duration">Durasi (menit, opsional)</label>
                    <input id="duration" type="number" name="duration_minutes" min="1" max="600" value="{{ $session->duration_minutes }}">
                </div>
                <button type="submit" class="btn btn-primary">Tandai selesai</button>
            </form>
        </div>
    @endunless


@push('scripts')
<script>
    (function () {
        const csrf = document.querySelector('meta[name="csrf-token"]').content;
        const form = document.getElementById('set-form');
        const body = document.getElementById('sets-body');
        const emptyBox = document.getElementById('sets-empty');
        const errorBox = document.getElementById('set-errors');
        const fmtInt = (n) => Number(n).toLocaleString('id-ID', { maximumFractionDigits: 0 });
        const fmtDec = (n) => Number(n).toLocaleString('id-ID', { maximumFractionDigits: 2 });

        function updateSummary(summary) {
            document.getElementById('total-sets').textContent = summary.total_sets;
            document.getElementById('total-volume').textContent = fmtInt(summary.total_volume);
        }

        function refreshEmpty() {
            emptyBox.hidden = body.children.length > 0;
        }

        function showErrors(errors) {
            errorBox.replaceChildren();
            const list = document.createElement('ul');
            Object.values(errors).flat().forEach((msg) => {
                const li = document.createElement('li');
                li.textContent = msg;
                list.appendChild(li);
            });
            errorBox.appendChild(list);
            errorBox.hidden = false;
        }

        function addRow(set) {
            const tr = document.createElement('tr');
            tr.id = 'set-' + set.id;

            [set.exercise_name, set.set_number, set.reps, fmtDec(set.weight_kg), fmtInt(set.volume)].forEach((value, i) => {
                const td = document.createElement('td');
                if (i > 0) td.className = 'num';
                td.textContent = value;
                tr.appendChild(td);
            });

            const actions = document.createElement('td');
            actions.className = 'right';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-danger js-delete-set';
            btn.textContent = 'Hapus';
            btn.dataset.url = set.delete_url;
            btn.dataset.row = tr.id;
            actions.appendChild(btn);
            tr.appendChild(actions);

            body.appendChild(tr);
        }

        if (form) {
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                errorBox.hidden = true;
                const submit = document.getElementById('set-submit');
                submit.disabled = true;

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            exercise_id: form.exercise_id.value,
                            reps: form.reps.value,
                            weight_kg: form.weight_kg.value,
                        }),
                    });
                    const json = await res.json().catch(() => ({}));

                    if (res.status === 422) {
                        showErrors(json.errors || { error: [json.message || 'Data tidak valid.'] });
                        return;
                    }
                    if (!res.ok) {
                        showErrors({ error: [json.message || 'Terjadi kesalahan (' + res.status + ').'] });
                        return;
                    }

                    addRow(json.data);
                    updateSummary(json.summary);
                    refreshEmpty();
                    form.reps.value = '';
                    form.reps.focus();
                } catch (err) {
                    showErrors({ error: ['Tidak dapat terhubung ke server.'] });
                } finally {
                    submit.disabled = false;
                }
            });
        }

        body.addEventListener('click', async function (e) {
            const btn = e.target.closest('.js-delete-set');
            if (!btn) return;
            if (!confirm('Hapus set ini?')) return;

            btn.disabled = true;
            try {
                const res = await fetch(btn.dataset.url, {
                    method: 'DELETE',
                    credentials: 'same-origin',
                    headers: {
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const json = await res.json();
                document.getElementById(btn.dataset.row).remove();
                updateSummary(json.summary);
                refreshEmpty();
            } catch (err) {
                btn.disabled = false;
                alert('Gagal menghapus set.');
            }
        });
    })();
</script>
@endpush
</x-app-layout>
