<x-app-layout title="Edit progres tubuh">
    <div class="page-head"><h1>Edit progres tubuh</h1></div>

    @include('body-progress._form', [
        'action' => route('body-progress.update', $record),
        'method' => 'PUT',
        'submit' => 'Simpan perubahan',
        'record' => $record,
    ])
</x-app-layout>
