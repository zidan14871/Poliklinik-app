<x-layouts.app title="Riwayat Pasien">

<div class="max-w-5xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-slate-800">
            Riwayat Pasien 📋
        </h1>

        <a href="{{ route('dokter.dashboard') }}"
           class="inline-flex items-center gap-2 text-sm px-4 py-2 rounded-xl bg-slate-100 text-slate-700 hover:bg-slate-200 transition">
            ← Kembali
        </a>
    </div>

    @forelse($riwayats as $r)

    <div class="bg-white border border-slate-100 rounded-2xl shadow-sm hover:shadow-md transition p-6 space-y-4">

        {{-- HEADER CARD --}}
        <div class="flex flex-wrap items-center justify-between gap-3">

            <div class="text-sm text-slate-500">
                {{ $r->created_at->format('d M Y') }}
            </div>

            <div class="flex items-center gap-3">
                <div class="text-left">
                    <p class="text-xs text-slate-400">Pasien</p>
                    <p class="font-semibold text-slate-800">
                        {{ $r->pasien->name ?? '-' }}
                    </p>
                </div>

                <span class="text-xs px-3 py-1 rounded-full bg-sky-100 text-sky-700 font-medium">
                    {{ $r->jadwal->poli->nama_poli ?? '-' }}
                </span>
            </div>

        </div>

        {{-- KELUHAN --}}
        <div class="bg-slate-50 rounded-xl p-4">
            <p class="text-xs text-slate-500 mb-1">Keluhan</p>
            <p class="text-slate-800 font-medium">
                {{ $r->keluhan }}
            </p>
        </div>

        {{-- HASIL PERIKSA --}}
        @if($r->periksa)

        <div class="space-y-3 pt-2 border-t">

            {{-- CATATAN --}}
            <div>
                <p class="text-xs text-slate-500">Catatan Dokter</p>
                <p class="text-slate-700">
                    {{ $r->periksa->catatan }}
                </p>
            </div>

            {{-- OBAT --}}
            <div>
                <p class="text-xs text-slate-500 mb-2">Obat</p>

                <div class="flex flex-wrap gap-2">
                    @foreach($r->periksa->detailPeriksa as $d)
                        <span class="px-3 py-1 text-xs rounded-full bg-emerald-100 text-emerald-700">
                            {{ $d->obat->nama_obat }}
                            (Rp {{ number_format($d->obat->harga) }})
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- TOTAL --}}
            <div class="flex items-center justify-between pt-3">
                <span class="text-sm text-slate-500">Total Biaya</span>
                <span class="text-lg font-bold text-slate-800">
                    Rp {{ number_format($r->periksa->biaya_periksa ?? 0) }}
                </span>
            </div>

        </div>

        @else

        <div class="pt-2">
            <span class="inline-block px-3 py-1 text-xs rounded-full bg-amber-100 text-amber-700">
                Belum diperiksa
            </span>
        </div>

        @endif

    </div>

    @empty

    <div class="text-center py-12 text-slate-400">
        Tidak ada riwayat pasien
    </div>

    @endforelse

</div>

</x-layouts.app>