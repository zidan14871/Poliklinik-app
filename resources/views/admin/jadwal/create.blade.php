<x-layouts.app title="Tambah Jadwal">

<div class="mb-6">
    <h2 class="text-xl font-bold text-slate-800">
        Tambah Jadwal Periksa
    </h2>
</div>

<form action="{{ route('jadwal.store') }}" method="POST">
@csrf

<div class="mb-4">
    <label class="block mb-1">Dokter</label>
    <select name="id_dokter" class="w-full border px-3 py-2 rounded">
        @foreach($dokters as $dokter)
            <option value="{{ $dokter->id }}">
                {{ $dokter->nama_dokter }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-4">
    <label class="block mb-1">Hari</label>
    <input type="text" name="hari"
        class="w-full border px-3 py-2 rounded"
        placeholder="Contoh: Senin">
</div>

<div class="mb-4">
    <label class="block mb-1">Jam Mulai</label>
    <input type="time" name="jam_mulai"
        class="w-full border px-3 py-2 rounded">
</div>

<div class="mb-4">
    <label class="block mb-1">Jam Selesai</label>
    <input type="time" name="jam_selesai"
        class="w-full border px-3 py-2 rounded">
</div>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
    Simpan
</button>

</form>

</x-layouts.app>