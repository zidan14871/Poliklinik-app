<x-layouts.app>

<div class="max-w-6xl mx-auto">

    {{-- ================= BANNER ================= --}}
    @if($antrian)
    <div class="bg-white rounded-xl p-6 shadow mb-6">
        <h2 class="font-bold text-lg mb-3">Antrian Aktif</h2>

        <p>Poli: {{ $antrian->jadwalPeriksa->dokter->poli->nama_poli ?? '-' }}</p>
        <p>Dokter: {{ $antrian->jadwalPeriksa->dokter->nama ?? '-' }}</p>
        <p>
            Jadwal:
            {{ $antrian->jadwalPeriksa->hari ?? '-' }} |
            {{ $antrian->jadwalPeriksa->jam_mulai ?? '-' }}
        </p>

        <p class="mt-3 font-bold text-indigo-600 text-lg">
            Nomor Antrian Anda: {{ $antrian->no_antrian }}
        </p>

        <p class="text-red-500 text-lg">
            Sedang Dilayani:
            <span id="current-number">
                {{ $antrian->jadwalPeriksa->no_antrian_saat_ini ?? '-' }}
            </span>
        </p>
    </div>
    @else
    <div class="bg-yellow-100 text-yellow-700 p-4 rounded mb-6">
        Anda belum memiliki antrian aktif
    </div>
    @endif


    {{-- ================= TABEL ================= --}}
    <div class="bg-white rounded-xl shadow p-4">
        <h2 class="font-bold mb-4">Jadwal Poli</h2>

        <table class="w-full text-sm">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-2">No</th>
                    <th>Poli</th>
                    <th>Dokter</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Sedang Dilayani</th>
                </tr>
            </thead>

            <tbody>
            @foreach($jadwal as $i => $j)
            <tr class="border-b text-center">
                <td class="p-2">{{ $i+1 }}</td>

                <td>{{ $j->dokter->poli->nama_poli ?? '-' }}</td>
                <td>{{ $j->dokter->nama ?? '-' }}</td>
                <td>{{ $j->hari }}</td>
                <td>{{ $j->jam_mulai }}</td>

                <td id="jadwal-{{ $j->id }}">
                    {{ $j->no_antrian_saat_ini ?? '-' }}
                </td>

                {{-- ✅ TOMBOL DAFTAR --}}
                <td>
                    <form action="{{ route('daftar.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id_jadwal" value="{{ $j->id }}">

                        <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-3 py-1 rounded text-xs">
                            Daftar
                        </button>
                    </form>
                </td>

            </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>


{{-- ================= LIVE UPDATE ================= --}}
<script>
setInterval(() => {
    fetch('/api/antrian')
        .then(res => res.json())
        .then(data => {

            data.jadwal.forEach(j => {
                let el = document.getElementById('jadwal-' + j.id);
                if (el) el.innerText = j.current ?? '-';
            });

            let current = document.getElementById('current-number');
            if (current && data.jadwal.length > 0) {
                current.innerText = data.jadwal[0].current ?? '-';
            }

        });
}, 3000);
</script>

</x-layouts.app>