<x-layouts.app title="Tambah Obat">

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

</x-layouts.app>