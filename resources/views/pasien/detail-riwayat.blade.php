<x-layouts.app title="Detail Riwayat">

<div class="p-6 bg-white rounded shadow">

    <h2 class="text-xl font-bold mb-4">🔍 Detail Pemeriksaan</h2>

    <p><b>Keluhan:</b> {{ $data->keluhan }}</p>

    @if($data->periksa)
        <p><b>Catatan:</b> {{ $data->periksa->catatan }}</p>
        <p><b>Biaya:</b> Rp {{ $data->periksa->biaya_periksa }}</p>

        <h3 class="mt-4 font-bold">Obat:</h3>
        <ul>
            @foreach($data->periksa->detailPeriksas as $detail)
                <li>
                    {{ $detail->obat->nama_obat }} - Rp {{ $detail->obat->harga }}
                </li>
            @endforeach
        </ul>
    @else
        <p class="text-yellow-500">Belum diperiksa dokter</p>
    @endif

</div>

</x-layouts.app>