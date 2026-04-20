<x-layouts.app title="Dashboard Pasien">

<div class="space-y-6">

    {{-- 🔷 HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Pasien</h1>
            <p class="text-gray-500 text-sm">Selamat datang, semoga sehat selalu 👋</p>
        </div>

        <div class="text-right text-sm text-gray-500">
            <div id="live-jam" class="font-bold text-lg text-gray-700"></div>
            <div id="live-tanggal"></div>
        </div>
    </div>


    {{-- 🔥 STATISTIK --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <div class="bg-white border rounded-2xl p-5 shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Total Kunjungan</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">
                {{ $totalKunjungan }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5 shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Pemeriksaan Selesai</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">
                {{ $totalSelesai }}
            </h2>
        </div>

        <div class="bg-white border rounded-2xl p-5 shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Total Biaya</p>
            <h2 class="text-3xl font-bold text-purple-600 mt-2">
                Rp {{ number_format($totalBiaya) }}
            </h2>
        </div>

    </div>


    {{-- 🔴 ANTRIAN AKTIF --}}
    @if($antrianAktif)
    <div class="bg-gradient-to-r from-indigo-600 via-blue-500 to-indigo-400 rounded-[30px] p-8 shadow-xl text-white">

        <div class="flex flex-col lg:flex-row justify-between gap-8">

            {{-- INFORMASI ANTRIAN --}}
            <div class="flex-1">
                <h2 class="text-3xl font-bold mb-6">Antrian Aktif Anda</h2>

                <div class="space-y-5">

                    <div>
                        <p class="text-lg text-white/80">Poliklinik</p>
                        <h3 class="text-4xl font-bold leading-tight">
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

            {{-- CARD NOMOR --}}
            <div class="flex flex-col sm:flex-row gap-5 items-center lg:items-stretch">

                {{-- Nomor Anda --}}
                <div class="bg-white/15 backdrop-blur-md rounded-[24px] w-48 h-48 flex flex-col justify-center items-center text-center shadow-lg border border-white/10">
                    <p class="text-2xl text-white/90 mb-2">Nomor Anda</p>
                    <h1 class="text-6xl font-extrabold tracking-wider">
                        {{ $antrianAktif->no_antrian }}
                    </h1>
                </div>

                {{-- Sedang Dilayani --}}
                <div class="bg-white rounded-[24px] w-48 h-48 flex flex-col justify-center items-center text-center shadow-lg text-indigo-600">
                    <p class="text-2xl font-medium leading-tight">
                        Sedang <br> Dilayani
                    </p>

                    <h1 id="antrian-live-sekarang" class="text-5xl font-extrabold my-3">
                        {{ $antrianSekarang->no_antrian ?? '-' }}
                    </h1>

                    <span class="text-sm text-gray-500">Live</span>
                </div>

            </div>

        </div>

    </div>
    @endif


    {{-- 🔴 NOMOR TERAKHIR YANG SUDAH DILAYANI PER POLI --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    @forelse($antrianPerPoli as $antrian)
        <div class="relative overflow-hidden rounded-[30px] p-8 shadow-xl bg-gradient-to-r from-indigo-700 via-blue-600 to-indigo-500 text-white">

            {{-- Background Blur --}}
            <div class="absolute -top-16 -left-16 w-52 h-52 bg-white/10 blur-3xl rounded-full"></div>
            <div class="absolute -bottom-16 -right-16 w-52 h-52 bg-purple-400/20 blur-3xl rounded-full"></div>

            <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center gap-6">

                {{-- Informasi Poli --}}
                <div class="flex-1">
                    <p class="text-lg text-white/70 mb-2">
                        Nomor Terakhir yang Sudah Dilayani
                    </p>

                    <h2 class="text-4xl font-extrabold leading-tight">
                        {{ $antrian->jadwal?->poli?->nama ?? 'Belum Ada Poli' }}
                    </h2>
                </div>

                {{-- Nomor --}}
                <div class="bg-white rounded-[28px] w-44 h-44 flex flex-col justify-center items-center text-center shadow-2xl text-indigo-600">

                    <p class="text-lg font-medium leading-tight">
                        Sudah <br> Dilayani
                    </p>

                    <h1 class="text-6xl font-extrabold my-2 tracking-wider">
                        {{ $antrian->no_antrian ?? '-' }}
                    </h1>

                    <span class="text-xs text-gray-500">
                        Live
                    </span>
                </div>

            </div>

        </div>
    @empty
        <div class="col-span-full bg-white rounded-2xl p-6 shadow text-center text-gray-500">
            Belum ada antrian yang selesai dilayani.
        </div>
    @endforelse

</div>




    {{-- 🟢 JADWAL --}}
    <div class="bg-white rounded-2xl shadow p-6">

        <h2 class="text-lg font-semibold mb-4 text-gray-700">
            Jadwal Poli
        </h2>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">

            @foreach($jadwals as $jadwal)

                @php
                    $sudahDaftar = $antrianAktif && $antrianAktif->id_jadwal == $jadwal->id;
                @endphp

                <div class="border rounded-2xl p-5 hover:shadow-lg transition">

                    <h3 class="font-semibold text-gray-800 mb-2">
                        {{ $jadwal->poli?->nama }}
                    </h3>

                    <p class="text-sm text-gray-500">
                        👨‍⚕️ {{ $jadwal->dokter?->name }}
                    </p>

                    <p class="text-sm text-gray-500">
                        📅 {{ $jadwal->hari }}
                    </p>

                    <p class="text-sm text-gray-500 mb-3">
                        ⏰ {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                    </p>

                    <div class="flex justify-between items-center mt-3">

                        <span class="text-blue-600 font-bold text-sm">
                            Dipanggil: {{ $jadwal->antrian_sekarang ?? '-' }}
                        </span>

                        @if($sudahDaftar)
                            <span class="text-xs bg-gray-200 text-gray-500 px-3 py-1 rounded-full">
                                Terdaftar
                            </span>
                        @else
                            <a href="{{ route('pasien.formDaftar', $jadwal->id) }}"
                               class="text-xs bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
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

document.addEventListener('DOMContentLoaded', function () {

    window.Echo.channel('antrian')
        .listen('.antrian.updated', (e) => {

            const nomorSekarang = document.getElementById('nomor-sekarang');
            const poliSekarang = document.getElementById('poli-sekarang');
            const dokterSekarang = document.getElementById('dokter-sekarang');
            const antrianLive = document.getElementById('antrian-live-sekarang');

            if (nomorSekarang) {
                nomorSekarang.innerText = e.no_antrian ?? '-';
            }

            if (poliSekarang) {
                poliSekarang.innerText = e.poli ?? '-';
            }

            if (dokterSekarang) {
                dokterSekarang.innerText = e.dokter ?? '-';
            }

            if (antrianLive) {
                antrianLive.innerText = e.no_antrian ?? '-';
            }

        });

});

function updateJam() {

    const now = new Date();

    const hari = ["Minggu","Senin","Selasa","Rabu","Kamis","Jumat","Sabtu"][now.getDay()];
    const bulan = ["Jan","Feb","Mar","Apr","Mei","Jun","Jul","Ags","Sep","Okt","Nov","Des"][now.getMonth()];

    document.getElementById('live-jam').innerText =
        now.toLocaleTimeString('id-ID');

    document.getElementById('live-tanggal').innerText =
        `${hari}, ${now.getDate()} ${bulan} ${now.getFullYear()}`;
}

setInterval(updateJam, 1000);
updateJam();

</script>
@endpush

</x-layouts.app>
