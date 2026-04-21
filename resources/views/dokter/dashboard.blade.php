<x-layouts.app title="Dokter Dashboard">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Dashboard Dokter
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola antrian pasien secara real-time
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('dokter.export.jadwal') }}"
               class="px-4 py-2 rounded-xl text-sm font-medium bg-teal-600 text-white shadow hover:bg-teal-700 transition">
                ⬇ Export Jadwal
            </a>

            <a href="{{ route('dokter.export.riwayat') }}"
               class="px-4 py-2 rounded-xl text-sm font-medium bg-sky-600 text-white shadow hover:bg-sky-700 transition">
                ⬇ Export Riwayat
            </a>

        </div>

    </div>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-sky-600 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-90">Total Pasien</p>
            <h1 class="text-3xl font-bold">{{ $totalPasien }}</h1>
        </div>

        <div class="bg-amber-500 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-90">Menunggu</p>
            <h1 class="text-3xl font-bold">{{ $totalMenunggu }}</h1>
        </div>

        <div class="bg-teal-600 text-white p-5 rounded-2xl shadow">
            <p class="text-sm opacity-90">Selesai</p>
            <h1 class="text-3xl font-bold">{{ $totalSelesai }}</h1>
        </div>

    </div>

    {{-- LOOP POLI --}}
    @forelse($antrianPerPoli as $namaPoli => $antrians)

    <div class="bg-white rounded-2xl shadow border border-slate-100 overflow-hidden">

        <div class="px-6 py-4 border-b bg-slate-50 flex items-center justify-between">
            <h2 class="text-lg font-semibold text-slate-700">
                🏥 Poli {{ $namaPoli }}
            </h2>

            <span class="text-xs text-slate-500">
                {{ $antrians->count() }} antrian
            </span>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-slate-100 text-slate-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-3 text-left">No</th>
                        <th class="px-6 py-3 text-left">Pasien</th>
                        <th class="px-6 py-3 text-left">Antrian</th>
                        <th class="px-6 py-3 text-left">Status</th>
                        <th class="px-6 py-3 text-left">Obat</th>
                        <th class="px-6 py-3 text-left">Biaya</th>
                        <th class="px-6 py-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($antrians as $a)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-4 text-slate-600">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 font-medium text-slate-800">
                            {{ $a->pasien->name ?? '-' }}
                        </td>

                        <td class="px-6 py-4 font-bold text-sky-600">
                            #{{ $a->no_antrian }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4">

                            @if(!$a->periksa)
                                <span class="px-3 py-1 text-xs rounded-full bg-slate-100 text-slate-600">
                                    Menunggu
                                </span>

                            @elseif(!$a->periksa->catatan)
                                <span class="px-3 py-1 text-xs rounded-full bg-amber-100 text-amber-700">
                                    Dipanggil
                                </span>

                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-teal-100 text-teal-700">
                                    Selesai
                                </span>
                            @endif

                        </td>

                        {{-- OBAT --}}
                        <td class="px-6 py-4">
                            @if($a->periksa && $a->periksa->detailPeriksa->count())
                                <div class="flex flex-wrap gap-1">
                                    @foreach($a->periksa->detailPeriksa as $d)
                                        <span class="text-xs bg-sky-100 text-sky-700 px-2 py-1 rounded-full">
                                            {{ $d->obat->nama_obat }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-slate-400">-</span>
                            @endif
                        </td>

                        {{-- BIAYA --}}
                        <td class="px-6 py-4 text-slate-700">
                            @if($a->periksa && $a->periksa->biaya_periksa)
                                Rp {{ number_format($a->periksa->biaya_periksa) }}
                            @else
                                -
                            @endif
                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4 text-center">

                            <div class="flex flex-col items-center gap-2">

                                @if(!$a->periksa)

                                    <form action="{{ route('dokter.panggil', $a->id) }}" method="POST">
                                        @csrf
                                        <button class="px-3 py-1 text-xs bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition">
                                            Panggil
                                        </button>
                                    </form>

                                @elseif(!$a->periksa->catatan)

                                    <a href="{{ route('dokter.periksa', $a->periksa->id) }}"
                                       class="px-3 py-1 text-xs bg-sky-600 text-white rounded-lg hover:bg-sky-700 transition">
                                        Periksa
                                    </a>

                                @else
                                    <span class="text-xs text-slate-400">Selesai</span>
                                @endif

                                @if($a->periksa)

                                <div class="text-[11px] text-slate-500 space-x-1">

                                    <a href="{{ route('dokter.riwayat', $a->pasien->id) }}"
                                       class="text-sky-600 hover:underline">
                                        Riwayat
                                    </a>

                                    @if($a->periksa->catatan)
                                        <span>|</span>
                                        <a href="{{ route('dokter.struk', $a->periksa->id) }}"
                                           class="text-slate-600 hover:underline">
                                            Struk
                                        </a>
                                    @endif

                                </div>

                                @endif

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="7" class="text-center py-10 text-slate-400">
                            Tidak ada antrian pasien
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    @empty

        <div class="text-center py-10 text-slate-400">
            Tidak ada data antrian
        </div>

    @endforelse

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    window.Echo.channel('antrian')
        .listen('.antrian.updated', () => {
            location.reload();
        });
});
</script>

</x-layouts.app>