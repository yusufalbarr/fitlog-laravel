<x-app-layout title="Edit catatan makanan">
    <div class="page-head"><h1>Edit catatan makanan</h1></div>

    @include('nutrition-logs._form', [
        'action' => route('nutrition-logs.update', $log),
        'method' => 'PUT',
        'submit' => 'Simpan perubahan',
        'log' => $log,
    ])
</x-app-layout>
