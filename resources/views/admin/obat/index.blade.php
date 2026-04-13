<x-layouts.app title="Manajemen Obat">

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">💊 Manajemen Obat</h1>

    <a href="{{ route('obat.create') }}"
       class="bg-blue-500 text-white px-3 py-2 rounded">
        + Tambah Obat
    </a>

    <table class="w-full mt-4 border">
        <thead>
            <tr class="bg-gray-100">
                <th>Nama Obat</th>
                <th>Kemasan</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach($obat as $item)
            <tr>
                <td>{{ $item->nama_obat }}</td>
                <td>{{ $item->kemasan }}</td>
                <td>Rp {{ number_format($item->harga) }}</td>
                <td>
                    <a href="{{ route('obat.edit', $item->id) }}">Edit</a>

                    <form action="{{ route('obat.destroy', $item->id) }}" method="POST">
                        @csrf @method('DELETE')
                        <button onclick="return confirm('Hapus?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>

</x-layouts.app>