<x-app-layout title="Edit program">
    <div class="page-head">
        <h1>Edit program</h1>
    </div>

    @include('workout-plans._form', [
        'action' => route('workout-plans.update', $plan),
        'method' => 'PUT',
        'submit' => 'Simpan perubahan',
        'plan' => $plan,
        'exercises' => $exercises,
    ])
</x-app-layout>
