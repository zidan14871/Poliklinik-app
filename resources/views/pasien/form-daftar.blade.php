<x-layouts.app title="Form Daftar">

<div class="max-w-xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">Form Pendaftaran Poli</h1>

    <div class="bg-white p-6 rounded-2xl shadow">

        <div class="mb-4 text-sm">
            <p><b>Poli:</b> {{ $jadwal->poli->nama }}</p>
            <p><b>Dokter:</b> {{ $jadwal->dokter->name }}</p>
            <p><b>Jadwal:</b> 
                {{ $jadwal->hari }} | 
                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
            </p>
        </div>

        <form action="{{ route('pasien.daftar') }}" method="POST">
            @csrf

            <input type="hidden" name="id_jadwal" value="{{ $jadwal->id }}">

            <label class="block text-sm mb-2">Keluhan</label>
            <textarea name="keluhan"
                class="w-full border rounded-lg p-3 mb-4"
                placeholder="Masukkan keluhan..." required></textarea>

            <div class="flex gap-3">
                <a href="{{ route('pasien.dashboard') }}"
                   class="flex-1 text-center bg-gray-200 py-2 rounded-lg">
                    Batal
                </a>

                <button class="flex-1 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                    Daftar Sekarang
                </button>
            </div>

        </form>

    </div>

</div>

</x-layouts.app>