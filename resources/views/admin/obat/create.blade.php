<x-layouts.app title="Tambah Obat">

<<<<<<< HEAD
    <div class="max-w-2xl mx-auto">

        <h1 class="mb-6 text-2xl font-bold text-gray-800">
            Tambah Obat
        </h1>

        <div class="bg-white shadow rounded-2xl p-6">

            <form action="{{ route('obat.store') }}" method="POST" class="space-y-5">
                @csrf

                {{-- NAMA OBAT --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Nama Obat
                    </label>
                    <input type="text" name="nama_obat"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:outline-none"
                        placeholder="Masukkan nama obat" required>

                    @error('nama_obat')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- HARGA --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Harga
                    </label>
                    <input type="number" name="harga"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"
                        placeholder="Contoh: 50000" required>

                    @error('harga')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STOK --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Stok
                    </label>
                    <input type="number" name="stok"
                        class="w-full border rounded-lg px-3 py-2 focus:ring-2 focus:ring-yellow-500 focus:outline-none"
                        placeholder="Masukkan jumlah stok" required>

                    @error('stok')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <div class="flex justify-end gap-2 pt-4">

                    <a href="{{ route('obat.index') }}"
                       class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
                        Batal
                    </a>

                    <button type="submit"
                        class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition shadow">
                        Simpan
                    </button>

                </div>

            </form>

        </div>

    </div>
=======
<div class="p-6 bg-white">

    <h1 class="text-xl font-bold mb-4">➕ Tambah Obat</h1>

    <form method="POST" action="{{ route('obat.store') }}">
        @csrf

        <input type="text" name="nama_obat" placeholder="Nama Obat"
               class="border p-2 w-full mb-2">

        <input type="text" name="kemasan" placeholder="Kemasan"
               class="border p-2 w-full mb-2">

        <input type="number" name="harga" placeholder="Harga"
               class="border p-2 w-full mb-2">

        <button class="bg-green-500 text-white px-4 py-2">
            Simpan
        </button>

    </form>

</div>
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

</x-layouts.app>