<x-layouts.app title="Dashboard Pasien">

<div class="space-y-6">

    {{-- 🔷 HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Pasien</h1>
            <p class="text-gray-500 text-sm">Selamat datang, semoga sehat selalu</p>
        </div>
    </div>

    {{-- 🔥 STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white border rounded-2xl p-5 shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Total Kunjungan</p>
            <h2 class="text-3xl font-bold text-black-600 mt-2">
                {{ $totalKunjungan }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5 shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Pemeriksaan Selesai</p>
            <h2 class="text-3xl font-bold text-black-600 mt-2">
                {{ $totalSelesai }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5 shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Total Pengeluaran</p>
            <h2 class="text-3xl font-bold text-black-600 mt-2">
                Rp {{ number_format($totalBiaya) }}
            </h2>
        </div>
    </div>

    {{-- 🔴 ANTRIAN AKTIF --}}
    @if($antrianAktif)
    <div class="bg-gradient-to-r from-indigo-600 via-blue-500 to-indigo-400 rounded-[30px] p-8 shadow-xl text-white">
        <div class="flex flex-col lg:flex-row justify-between gap-8">

            <div class="flex-1">
                <h2 class="text-3xl font-bold mb-6">Antrian Aktif Anda</h2>

                <div class="space-y-5">
                    <div>
                        <p class="text-lg text-white/80">Poliklinik</p>
                        <h3 class="text-4xl font-bold">
                            {{ $antrianAktif->jadwal?->poli?->nama }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-lg text-white/80">Dokter</p>
                        <h3 class="text-3xl font-semibold">
                            {{ $antrianAktif->jadwal?->dokter?->name }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-lg text-white/80">Jadwal</p>
                        <h3 class="text-3xl font-semibold">
                            {{ $antrianAktif->jadwal?->hari }}
                            ({{ $antrianAktif->jadwal?->jam_mulai }})
                        </h3>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-5 items-center">
                <div class="bg-white/15 rounded-[24px] w-48 h-48 flex flex-col justify-center items-center">
                    <p>Nomor Anda</p>
                    <h1 class="text-6xl font-bold">
                        {{ $antrianAktif->no_antrian }}
                    </h1>
                </div>

                <div class="bg-white rounded-[24px] w-48 h-48 flex flex-col justify-center items-center text-indigo-600">
                    <p>Sedang Dilayani</p>
                    <h1 id="antrian-live-sekarang" class="text-5xl font-bold">
                        {{ $antrianSekarang->no_antrian ?? '-' }}
                    </h1>
                </div>
            </div>

        </div>
    </div>
    @endif

    {{-- 🔴 ANTRIAN PER POLI --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @forelse($antrianPerPoli as $antrian)
            <div class="bg-indigo-600 text-white p-6 rounded-2xl shadow">
                <p>Terakhir Dilayani</p>
                <h2 class="text-2xl font-bold">
                    {{ $antrian->jadwal?->poli?->nama ?? '-' }}
                </h2>

                <h1 class="text-4xl font-bold">
                    {{ $antrian->no_antrian ?? '-' }}
                </h1>
            </div>
        @empty
            <div class="col-span-full text-center text-gray-500">
                Belum ada antrian
            </div>
        @endforelse
    </div>

    {{-- 🟢 JADWAL --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-semibold mb-4">Jadwal Poli</h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach($jadwals as $jadwal)

            @php
                $sudahDaftar = $antrianAktif && $antrianAktif->id_jadwal == $jadwal->id;
            @endphp

            <div class="border p-4 rounded-xl">
                <h3>{{ $jadwal->poli?->nama }}</h3>
                <p>{{ $jadwal->dokter?->name }}</p>
                <p>{{ $jadwal->hari }}</p>
                <p>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</p>

                <div class="flex justify-between mt-2">
                    <span>{{ $jadwal->antrian_sekarang ?? '-' }}</span>

                    @if($sudahDaftar)
                        <span class="text-gray-500 text-xs">Terdaftar</span>
                    @else
                        <a href="{{ route('pasien.formDaftar', $jadwal->id) }}"
                        class="bg-blue-600 text-white px-2 py-1 text-xs rounded">
                            Daftar
                        </a>
                    @endif
                </div>
            </div>

            @endforeach
        </div>
    </div>

</div>

{{-- SCRIPT --}}
@push('scripts')
<script>
function updateJam() {
    const now = new Date();

    document.getElementById('live-jam').innerText =
        now.toLocaleTimeString('id-ID');

    document.getElementById('live-tanggal').innerText =
        now.toLocaleDateString('id-ID');
}

setInterval(updateJam, 1000);
updateJam();
</script>
@endpush

</x-layouts.app>