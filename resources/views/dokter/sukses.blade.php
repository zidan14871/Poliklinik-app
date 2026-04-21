<x-layouts.app title="Berhasil">

<div class="min-h-[70vh] flex items-center justify-center bg-slate-50">

    <div class="bg-white border shadow-sm rounded-2xl p-8 max-w-md w-full text-center space-y-5">

        {{-- ICON --}}
        <div class="mx-auto w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center">
            <i class="fas fa-check text-3xl text-emerald-600"></i>
        </div>

        {{-- TEXT --}}
        <div class="space-y-1">
            <h1 class="text-xl font-bold text-slate-800">
                Pemeriksaan Berhasil
            </h1>
            <p class="text-sm text-slate-500">
                Data pasien sudah berhasil disimpan
            </p>
        </div>

        {{-- BUTTON --}}
        <a href="{{ route('dokter.dashboard') }}"
           class="inline-flex items-center justify-center gap-2 w-full px-4 py-3 rounded-xl bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
            ← Kembali ke Dashboard
        </a>

    </div>

</div>

</x-layouts.app>