<x-app-layout title="Tambah makanan">
    <div class="page-head"><h1>Tambah catatan makanan</h1></div>

    @include('nutrition-logs._form', [
        'action' => route('nutrition-logs.store'),
        'method' => 'POST',
        'submit' => 'Simpan',
        'defaultDate' => $defaultDate,
    ])
</x-app-layout>
