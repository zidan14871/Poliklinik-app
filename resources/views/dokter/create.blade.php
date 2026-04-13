<x-layouts.app title="Pemeriksaan">

<div class="p-6 bg-white rounded shadow">

    <h2 class="text-xl font-bold mb-4">📝 Pemeriksaan Pasien</h2>

    <p><b>Nama:</b> {{ $data->pasien->name }}</p>
    <p><b>Keluhan:</b> {{ $data->keluhan }}</p>

    <form method="POST" action="{{ route('dokter.periksa.store') }}">
        @csrf

        <input type="hidden" name="id_daftar_poli" value="{{ $data->id }}">

        <div class="mt-4">
            <label>Catatan</label>
            <textarea name="catatan" class="w-full border p-2"></textarea>
        </div>

        <div class="mt-4">
            <label>Obat</label>

                @foreach($obats as $obat)
                <div>
                    <input type="checkbox" name="obat[]" value="{{ $obat->id }}">
                    {{ $obat->nama_obat }} - Rp {{ $obat->harga }}
                </div>
                @endforeach
        </div>

        <button class="mt-4 bg-green-500 text-white px-4 py-2 rounded">
            Simpan
        </button>

    </form>

</div>

</x-layouts.app>