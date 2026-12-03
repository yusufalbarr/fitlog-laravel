<x-app-layout title="Buat program">
    <div class="page-head">
        <h1>Buat program latihan</h1>
    </div>

    @include('workout-plans._form', [
        'action' => route('workout-plans.store'),
        'method' => 'POST',
        'submit' => 'Simpan program',
        'exercises' => $exercises,
    ])
</x-app-layout>
