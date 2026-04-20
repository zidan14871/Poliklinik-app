<x-layouts.app title="Dokter Dashboard">

<<<<<<< HEAD
<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Dashboard Dokter
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola antrian pasien hari ini secara real-time
            </p>
        </div>

        <div class="flex gap-3">

            <a href="{{ route('dokter.export.jadwal') }}"
               class="px-4 py-2 rounded-xl text-sm font-medium
                      bg-emerald-500 text-white shadow hover:bg-emerald-600 transition">
                ⬇ Export Jadwal
            </a>

            <a href="{{ route('dokter.export.riwayat') }}"
               class="px-4 py-2 rounded-xl text-sm font-medium
                      bg-blue-500 text-white shadow hover:bg-blue-600 transition">
                ⬇ Export Riwayat
            </a>

=======
<div class="p-6">

    <h1 class="text-2xl font-bold mb-6">👨‍⚕️ Dashboard Dokter</h1>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-3 gap-4 mb-6">

        <div class="bg-blue-500 text-white p-4 rounded">
            <h3>Total Pasien</h3>
            <h1 class="text-2xl">{{ $totalPasien }}</h1>
        </div>

        <div class="bg-yellow-500 text-white p-4 rounded">
            <h3>Menunggu</h3>
            <h1 class="text-2xl">{{ $totalMenunggu }}</h1>
        </div>

        <div class="bg-green-500 text-white p-4 rounded">
            <h3>Selesai</h3>
            <h1 class="text-2xl">{{ $totalSelesai }}</h1>
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
        </div>

    </div>

<<<<<<< HEAD

    {{-- LOOP PER POLI --}}
    @forelse($antrianPerPoli as $namaPoli => $antrians)

        <div class="bg-white rounded-3xl shadow-lg border overflow-hidden">

            {{-- TITLE --}}
            <div class="px-6 py-5 border-b bg-gradient-to-r from-gray-50 to-white">
                <h2 class="text-lg font-semibold text-gray-700">
                    Poli {{ $namaPoli }}
                </h2>
                <p class="text-xs text-gray-500">
                    Data pasien yang sedang menunggu & diproses
                </p>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto">

                <table class="w-full text-sm">

                    {{-- HEADER --}}
                    <thead class="bg-gray-100 text-gray-600 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4 text-left">No</th>
                            <th class="px-6 py-4 text-left">Pasien</th>
                            <th class="px-6 py-4 text-left">Antrian</th>
                            <th class="px-6 py-4 text-left">Status</th>
                            <th class="px-6 py-4 text-left">Obat</th>
                            <th class="px-6 py-4 text-left">Biaya</th>
                            <th class="px-6 py-4 text-center">Aksi</th>
                        </tr>
                    </thead>

                    {{-- BODY --}}
                    <tbody class="divide-y divide-gray-100">

                        @forelse($antrians as $a)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 font-medium text-gray-700">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-800">
                                {{ $a->pasien->name ?? '-' }}
                            </td>

                            <td class="px-6 py-4 font-bold text-indigo-600 text-lg">
                                #{{ $a->no_antrian }}
                            </td>

                            {{-- STATUS --}}
                            <td class="px-6 py-4">

                                @if(!$a->periksa)
                                    <span class="px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-600">
                                        Menunggu
                                    </span>

                                @elseif(!$a->periksa->catatan)
                                    <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700">
                                        Dipanggil
                                    </span>

                                @else
                                    <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-700">
                                        Selesai
                                    </span>
                                @endif

                            </td>

                            {{-- OBAT --}}
                            <td class="px-6 py-4">
                                @if($a->periksa && $a->periksa->detailPeriksa->count())
                                    <div class="flex flex-wrap gap-1 max-w-[220px]">
                                        @foreach($a->periksa->detailPeriksa as $d)
                                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">
                                                {{ $d->obat->nama_obat ?? '-' }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- BIAYA --}}
                            <td class="px-6 py-4">
                                @if($a->periksa && $a->periksa->biaya_periksa)
                                    <span class="font-semibold text-green-600">
                                        Rp {{ number_format($a->periksa->biaya_periksa, 0, ',', '.') }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            {{-- AKSI --}}
                            <td class="px-6 py-4">

                                <div class="flex flex-col items-center gap-2">

                                    @if(!$a->periksa)

                                        <form action="{{ route('dokter.panggil', $a->id) }}" method="POST">
                                            @csrf
                                            <button class="px-4 py-1.5 text-xs rounded-xl
                                                           bg-emerald-500 text-white
                                                           hover:bg-emerald-600 transition shadow">
                                                Panggil
                                            </button>
                                        </form>

                                    @elseif(!$a->periksa->catatan)

                                        <a href="{{ route('dokter.periksa', $a->periksa->id) }}"
                                           class="px-4 py-1.5 text-xs rounded-xl
                                                  bg-blue-500 text-white
                                                  hover:bg-blue-600 transition shadow">
                                            Periksa
                                        </a>

                                    @else

                                        <span class="px-4 py-1.5 text-xs rounded-xl bg-gray-200 text-gray-600">
                                            Selesai
                                        </span>

                                    @endif


                                    {{-- LINK TAMBAHAN --}}
                                    @if($a->periksa)
                                        <div class="flex gap-3 text-[11px] text-gray-500">

                                            <a href="{{ route('dokter.riwayat', $a->pasien->id) }}"
                                               class="hover:text-blue-600">
                                                Riwayat
                                            </a>

                                            @if($a->periksa->catatan)
                                                <span>|</span>
                                                <a href="{{ route('dokter.struk', $a->periksa->id) }}"
                                                   class="hover:text-gray-800">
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
                            <td colspan="7" class="text-center py-10 text-gray-400">
                                <div class="flex flex-col items-center gap-2">
                                    <span class="text-3xl">🩺</span>
                                    <p>Tidak ada antrian pasien di poli ini</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    @empty
        <div class="bg-white rounded-3xl shadow-lg border p-10 text-center text-gray-400">
            <div class="flex flex-col items-center gap-2">
                <span class="text-4xl">🩺</span>
                <p>Tidak ada antrian pasien hari ini</p>
            </div>
        </div>
    @endforelse

</div>


{{-- REALTIME --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    window.Echo.channel('antrian')
        .listen('.antrian.updated', (e) => {
            location.reload();
        });
});
</script>

</x-layouts.app>
=======
    {{-- ANTRIAN --}}
    <div class="bg-white p-4 rounded shadow mb-6">

        <h2 class="text-xl font-bold mb-4">👨‍⚕️ Antrian Pasien</h2>

        <table class="w-full border">
            <thead>
                <tr class="bg-gray-100">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Keluhan</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($antrian as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>

                   <td>Pasien #{{ $item->id_pasien }}</td>

                    <td>{{ $item->keluhan }}</td>

                    {{-- 🔥 PAKAI jadwalPeriksa --}}
                    <td>
                        {{ $item->jadwalPeriksa->hari ?? '-' }}
                        {{ $item->jadwalPeriksa->jam_mulai ?? '' }} -
                        {{ $item->jadwalPeriksa->jam_selesai ?? '' }}
                    </td>

                    <td>
                        <span class="px-2 py-1 rounded text-white
                            {{ $item->status == 'menunggu' ? 'bg-yellow-500' : 'bg-green-500' }}">
                            {{ $item->status }}
                        </span>
                    </td>

                    <td>
                        <a href="{{ route('dokter.periksa.create', $item->id) }}"
                        class="bg-blue-500 text-white px-2 py-1 rounded">
                            Periksa
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center p-4">
                        Tidak ada antrian
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    {{-- RIWAYAT --}}
    <div class="bg-white p-4 rounded shadow">

        <h2 class="text-xl font-bold mb-4">🔍 Riwayat Pemeriksaan</h2>

        @forelse($riwayat as $item)
            <div class="border-b py-2">
                <b>Pasien #{{ $item->id_daftar_poli }}</b><br>
                Catatan: {{ $item->catatan }} <br>
                Biaya: Rp {{ $item->biaya_periksa }}
            </div>
        @empty
            <p class="text-gray-500">Belum ada riwayat pemeriksaan</p>
        @endforelse

    </div>

</div>

</x-layouts.app>
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
