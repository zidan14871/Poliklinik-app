<x-layouts.app title="Tambah Dokter">

<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-800">
        Tambah Dokter
    </h2>
</div>

<form action="{{ route('dokter.store') }}" method="POST">
@csrf

<div class="mb-4">
    <label class="block mb-1">Nama Dokter</label>
    <input type="text" name="nama_dokter"
        class="w-full border px-3 py-2 rounded">
</div>

<div class="mb-4">
    <label class="block mb-1">Poli</label>
    <select name="id_poli" class="w-full border px-3 py-2 rounded">
        @foreach($polis as $poli)
            <option value="{{ $poli->id }}">
                {{ $poli->nama_poli }}
            </option>
        @endforeach
    </select>
</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
    Simpan
</button>

</form>

</x-layouts.app>