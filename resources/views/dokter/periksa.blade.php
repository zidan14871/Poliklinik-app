<x-layouts.app title="Periksa Pasien">

<div class="max-w-3xl mx-auto space-y-6">

    <h1 class="text-2xl font-bold text-slate-800">
        Periksa Pasien 👨‍⚕️
    </h1>

    {{-- SUCCESS --}}
    @if(session('done'))

    <div class="bg-white rounded-2xl shadow border p-10 text-center">

        <div class="text-teal-500 text-6xl mb-4">
            <i class="fas fa-circle-check"></i>
        </div>

        <h2 class="text-xl font-semibold text-slate-800 mb-2">
            Pemeriksaan Selesai
        </h2>

        <p class="text-slate-500">
            Data pasien berhasil disimpan
        </p>

    </div>

    <script>
        setTimeout(() => {
            window.location.href = "{{ route('dokter.dashboard') }}";
        }, 2000);
    </script>

    @else

    {{-- ERROR --}}
    @if(session('error'))
        <div class="bg-red-50 text-red-600 px-4 py-3 rounded-xl border border-red-200">
            {{ session('error') }}
        </div>
    @endif


    <div class="bg-white rounded-2xl shadow border p-6 space-y-6">

        {{-- DATA PASIEN --}}
        <div class="text-sm space-y-1 text-slate-700">
            <p><b>Nama:</b> {{ $periksa->daftarPoli?->pasien?->name ?? '-' }}</p>
            <p><b>Poli:</b> {{ $periksa->daftarPoli?->jadwal?->poli?->nama_poli ?? '-' }}</p>
            <p><b>Keluhan:</b> {{ $periksa->daftarPoli?->keluhan ?? '-' }}</p>
        </div>

        <form action="{{ route('dokter.periksa.simpan', $periksa->id) }}" method="POST" class="space-y-5">
            @csrf

            {{-- CATATAN --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Catatan Dokter
                </label>
                <textarea
                    name="catatan"
                    class="w-full border border-slate-200 rounded-xl p-3 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                    required></textarea>
            </div>

            {{-- BIAYA --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Biaya Periksa
                </label>
                <input
                    type="number"
                    name="biaya_periksa"
                    id="biaya"
                    class="w-full border border-slate-200 rounded-xl p-3 focus:ring-2 focus:ring-sky-500 focus:outline-none"
                    placeholder="Masukkan biaya dokter"
                    required>
            </div>

            {{-- OBAT --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-2">
                    Pilih Obat
                </label>

                <div class="space-y-2">

                    @foreach($obats as $obat)

                    <label class="flex items-center justify-between p-3 border rounded-xl hover:bg-slate-50 transition">

                        <div class="flex items-center gap-3">

                            <input
                                type="checkbox"
                                class="obat-check accent-sky-600"
                                data-harga="{{ $obat->harga }}"
                                name="obat[]"
                                value="{{ $obat->id }}"
                                {{ $obat->stok == 0 ? 'disabled' : '' }}
                            >

                            <div>
                                <p class="text-slate-800 font-medium">
                                    {{ $obat->nama_obat }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    Rp {{ number_format($obat->harga,0,',','.') }}
                                </p>
                            </div>

                        </div>

                        {{-- STOK --}}
                        <div>

                            @if($obat->stok == 0)
                                <span class="text-xs px-2 py-1 bg-red-100 text-red-600 rounded-full">
                                    Habis
                                </span>
                            @elseif($obat->stok <= 5)
                                <span class="text-xs px-2 py-1 bg-amber-100 text-amber-700 rounded-full">
                                    Stok {{ $obat->stok }}
                                </span>
                            @else
                                <span class="text-xs px-2 py-1 bg-teal-100 text-teal-700 rounded-full">
                                    Stok {{ $obat->stok }}
                                </span>
                            @endif

                        </div>

                    </label>

                    @endforeach

                </div>
            </div>

            {{-- TOTAL --}}
            <div>
                <label class="block text-sm font-medium text-slate-600 mb-1">
                    Total Biaya
                </label>
                <input
                    type="text"
                    id="total"
                    class="w-full border border-slate-200 rounded-xl p-3 bg-slate-50 text-slate-700"
                    readonly>
            </div>

            {{-- BUTTON --}}
            <button class="w-full bg-sky-600 hover:bg-sky-700 text-white py-3 rounded-xl font-medium transition">
                Simpan Pemeriksaan
            </button>

        </form>

    </div>

    @endif

</div>

{{-- SCRIPT --}}
<script>
    const checkboxes = document.querySelectorAll('.obat-check');
    const biayaInput = document.getElementById('biaya');
    const totalInput = document.getElementById('total');

    function hitungTotal() {
        let total = 0;

        checkboxes.forEach(cb => {
            if (cb.checked) {
                total += parseInt(cb.dataset.harga);
            }
        });

        let biaya = parseInt(biayaInput.value) || 0;
        total += biaya;

        totalInput.value = "Rp " + total.toLocaleString('id-ID');
    }

    checkboxes.forEach(cb => cb.addEventListener('change', hitungTotal));
    biayaInput.addEventListener('input', hitungTotal);
</script>

</x-layouts.app>