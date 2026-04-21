<x-layouts.app title="Admin Dashboard">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-slate-800">Dashboard Admin</h1>
            <p class="text-sm text-slate-500">Sistem Manajemen Klinik</p>
        </div>

        <div class="text-sm text-slate-500">
            {{ now()->format('d M Y') }}
        </div>
    </div>

    {{-- STAT CARDS (ENTERPRISE STYLE) --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

        <div class="bg-white border rounded-xl p-5">
            <p class="text-xs text-slate-500">Total Pasien</p>
            <h2 class="text-2xl font-bold text-slate-800 mt-1">{{ $jumlahPasien }}</h2>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <p class="text-xs text-slate-500">Total Dokter</p>
            <h2 class="text-2xl font-bold text-slate-800 mt-1">{{ $jumlahDokter }}</h2>
        </div>

        <div class="bg-white border rounded-xl p-5">
            <p class="text-xs text-slate-500">Total Periksa</p>
            <h2 class="text-2xl font-bold text-slate-800 mt-1">{{ $jumlahPeriksa }}</h2>
        </div>

    </div>

    {{-- EXPORT PANEL --}}
    <div class="bg-white border rounded-xl p-5">

        <h2 class="font-semibold text-slate-800 mb-3">Export Data</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <a class="border rounded-lg p-4 hover:bg-slate-50 transition" href="#">
                <p class="text-xs text-slate-500">Dokter</p>
                <p class="font-medium">Export Excel</p>
            </a>

            <a class="border rounded-lg p-4 hover:bg-slate-50 transition" href="#">
                <p class="text-xs text-slate-500">Pasien</p>
                <p class="font-medium">Export Excel</p>
            </a>

            <a class="border rounded-lg p-4 hover:bg-slate-50 transition" href="#">
                <p class="text-xs text-slate-500">Obat</p>
                <p class="font-medium">Export Excel</p>
            </a>

        </div>

    </div>

</div>

</x-layouts.app>