<x-layouts.app title="Pembayaran Pasien">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Pembayaran 💳
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Upload bukti pembayaran dan lihat status tagihan
        </p>
    </div>

    {{-- TABLE CARD --}}
    <div class="bg-white rounded-2xl shadow border overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">Poli</th>
                        <th class="px-6 py-4 text-left">Total</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Bukti</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($pembayarans as $p)

                    <tr class="hover:bg-gray-50 transition">

                        {{-- POLI --}}
                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $p->periksa->daftarPoli->jadwal->poli->nama_poli ?? '-' }}
                        </td>

                        {{-- TOTAL --}}
                        <td class="px-6 py-4 text-gray-700">
                            Rp {{ number_format($p->total_bayar) }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-6 py-4">

                            @if($p->status == 'lunas')
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-600 font-medium">
                                    Lunas
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-600 font-medium">
                                    Pending
                                </span>
                            @endif

                        </td>

                        {{-- BUKTI --}}
                        <td class="px-6 py-4">

                            @if($p->bukti_pembayaran)
                                <img src="{{ asset('storage/' . $p->bukti_pembayaran) }}"
                                     class="w-16 h-16 object-cover rounded-lg border shadow-sm cursor-pointer"
                                     onclick="window.open(this.src)">
                            @else
                                <span class="text-gray-400 text-xs">Belum upload</span>
                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4">

                            @if(!$p->bukti_pembayaran)

                                <form action="{{ route('pasien.pembayaran.upload', $p->id) }}"
                                      method="POST"
                                      enctype="multipart/form-data"
                                      class="flex flex-col items-center gap-2">

                                    @csrf

                                    <input type="file"
                                           name="bukti"
                                           required
                                           class="text-xs border rounded-lg p-1 w-full">

                                    <button class="px-3 py-1 text-xs bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
                                        Upload
                                    </button>

                                </form>

                            @else
                                <span class="text-green-600 text-xs font-medium">
                                    ✔ Sudah upload
                                </span>
                            @endif

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-400">
                            Belum ada data pembayaran
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-layouts.app>