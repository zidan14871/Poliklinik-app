<x-layouts.app title="Riwayat Poli">

<div class="p-6 bg-white rounded shadow">

    <h2 class="text-xl font-bold mb-4">📋 Riwayat Pendaftaran Poli</h2>

    @forelse($riwayat as $item)
        <div class="border-b py-3">

            <b>No Antrian:</b> {{ $item->no_antrian }} <br>
            <b>Keluhan:</b> {{ $item->keluhan }} <br>

            @if($item->periksa)
                <b>Catatan:</b> {{ $item->periksa->catatan }} <br>
                <b>Biaya:</b> Rp {{ $item->periksa->biaya_periksa }} <br>
            @else
                <span class="text-yellow-500">Belum diperiksa</span>
            @endif

            <a href="{{ route('pasien.riwayat.detail', $item->id) }}"
               class="text-blue-500 block mt-2">
                Lihat Detail
            </a>

        </div>
    @empty
        <p>Tidak ada riwayat</p>
    @endforelse

</div>

</x-layouts.app>