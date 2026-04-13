<x-layouts.app title="Edit Obat">

<div class="p-6 bg-white">

    <h1 class="text-xl font-bold mb-4">✏️ Edit Obat</h1>

    <form method="POST" action="{{ route('obat.update', $obat->id) }}">
        @csrf
        @method('PUT')

        <input type="text" name="nama_obat"
               value="{{ $obat->nama_obat }}"
               class="border p-2 w-full mb-2">

        <input type="text" name="kemasan"
               value="{{ $obat->kemasan }}"
               class="border p-2 w-full mb-2">

        <input type="number" name="harga"
               value="{{ $obat->harga }}"
               class="border p-2 w-full mb-2">

        <button class="bg-blue-500 text-white px-4 py-2">
            Update
        </button>

    </form>

</div>

</x-layouts.app>