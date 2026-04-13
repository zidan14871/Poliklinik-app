<x-layouts.app title="Dokter Dashboard">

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
        </div>

    </div>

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