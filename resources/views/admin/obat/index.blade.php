<x-layouts.app title="Data Obat">

<div class="max-w-7xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>
            <h1 class="text-3xl font-bold text-gray-800">
                Data Obat 💊
            </h1>
            <p class="text-sm text-gray-500 mt-1">
                Kelola stok, harga, dan data obat klinik
            </p>
        </div>

        <a href="{{ route('obat.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded-xl shadow hover:bg-indigo-700 transition">
            + Tambah Obat
        </a>

    </div>

    {{-- CARD TABLE --}}
    <div class="bg-white rounded-2xl shadow border overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Nama Obat</th>
                        <th class="px-6 py-4 text-left">Harga</th>
                        <th class="px-6 py-4 text-left">Stok</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($obats as $i => $obat)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 text-gray-600">
                            {{ $i + 1 }}
                        </td>

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $obat->nama_obat }}
                        </td>

                        <td class="px-6 py-4 text-gray-600">
                            Rp {{ number_format($obat->harga) }}
                        </td>

                        {{-- STOK --}}
                        <td class="px-6 py-4">

                            @if($obat->stok <= 5)
                                <span class="px-3 py-1 text-xs rounded-full bg-red-100 text-red-600 font-medium">
                                    {{ $obat->stok }} Low
                                </span>
                            @else
                                <span class="px-3 py-1 text-xs rounded-full bg-green-100 text-green-600 font-medium">
                                    {{ $obat->stok }} Aman
                                </span>
                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="px-6 py-4">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('obat.edit', $obat->id) }}"
                                   class="px-3 py-1 text-xs bg-yellow-400 text-white rounded-lg hover:bg-yellow-500 transition">
                                    Edit
                                </a>

                                <form action="{{ route('obat.destroy', $obat->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus obat ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button class="px-3 py-1 text-xs bg-red-500 text-white rounded-lg hover:bg-red-600 transition">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="5" class="text-center py-10 text-gray-400">
                            Belum ada data obat
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-layouts.app>