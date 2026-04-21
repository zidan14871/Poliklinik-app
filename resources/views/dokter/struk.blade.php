<x-layouts.app title="Struk Periksa">

<div class="max-w-3xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="text-center space-y-1">
        <h1 class="text-2xl font-bold text-slate-800">
            STRUK PEMERIKSAAN
        </h1>
        <p class="text-sm text-slate-500">
            Klinik Poliklinik
        </p>
    </div>

    {{-- CARD --}}
    <div class="bg-white border rounded-2xl shadow-sm p-6 space-y-4">

        {{-- INFO PASIEN --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

            <div>
                <p class="text-slate-400 text-xs">Nama Pasien</p>
                <p class="font-semibold text-slate-800">
                    {{ $periksa->daftarPoli?->pasien?->name ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-400 text-xs">Poli</p>
                <p class="font-semibold text-slate-800">
                    {{ $periksa->daftarPoli?->jadwal?->poli?->nama_poli ?? '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-400 text-xs">Tanggal</p>
                <p class="font-semibold text-slate-800">
                    {{ $periksa->tanggal_periksa
                        ? \Carbon\Carbon::parse($periksa->tanggal_periksa)->format('d M Y')
                        : '-' }}
                </p>
            </div>

            <div>
                <p class="text-slate-400 text-xs">Keluhan</p>
                <p class="font-semibold text-slate-800">
                    {{ $periksa->daftarPoli?->keluhan ?? '-' }}
                </p>
            </div>

        </div>

        {{-- CATATAN --}}
        <div>
            <p class="text-slate-400 text-xs">Catatan Dokter</p>
            <p class="text-slate-700 font-medium">
                {{ $periksa->catatan ?? '-' }}
            </p>
        </div>

        <hr>

        {{-- OBAT --}}
        <div>
            <p class="text-sm font-semibold text-slate-700 mb-2">
                Detail Obat
            </p>

            <div class="space-y-2">

                @php $totalObat = 0; @endphp

                @forelse($periksa->detailPeriksa as $d)

                <div class="flex justify-between text-sm bg-slate-50 p-2 rounded-lg">
                    <span>{{ $d->obat?->nama_obat ?? '-' }}</span>
                    <span class="font-medium">
                        Rp {{ number_format($d->obat?->harga ?? 0, 0, ',', '.') }}
                    </span>
                </div>

                @php $totalObat += $d->obat->harga ?? 0; @endphp

                @empty

                <p class="text-sm text-slate-400 text-center">
                    Tidak ada obat
                </p>

                @endforelse

            </div>
        </div>

        <hr>

        {{-- TOTAL --}}
        @php
            $total = $periksa->biaya_periksa ?? 0;
            $biayaDokter = $total - $totalObat;
        @endphp

        <div class="space-y-1 text-sm">

            <div class="flex justify-between">
                <span>Biaya Periksa</span>
                <span>Rp {{ number_format($biayaDokter, 0, ',', '.') }}</span>
            </div>

            <div class="flex justify-between">
                <span>Total Obat</span>
                <span>Rp {{ number_format($totalObat, 0, ',', '.') }}</span>
            </div>

        </div>

        <hr>

        <div class="flex justify-between items-center">
            <span class="font-semibold text-slate-700">
                Total Bayar
            </span>
            <span class="text-lg font-bold text-emerald-600">
                Rp {{ number_format($total, 0, ',', '.') }}
            </span>
        </div>

    </div>

    {{-- BUTTON --}}
    <div class="flex justify-end gap-2 no-print">
        <a href="{{ route('dokter.dashboard') }}"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
            ← Kembali ke Dashboard
        </a>

        <button onclick="window.print()"
            class="px-4 py-2 rounded-xl bg-blue-600 text-white">
            Print Struk
        </button>
    </div>

</div>

<style>
@media print {
    .no-print {
        display: none !important;
    }
}
</style>

</x-layouts.app>