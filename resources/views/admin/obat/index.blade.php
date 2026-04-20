<<<<<<< HEAD
<x-layouts.app title="Data Obat">

    <h1 class="mb-4">Data Obat</h1>

    <a href="{{ route('obat.create') }}" class="btn btn-primary mb-3">
        + Tambah Obat
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Obat</th>
                <th>Harga</th>
                <th>Stok</th>
=======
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
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
<<<<<<< HEAD
            @forelse($obats as $i => $obat)
            <tr>
                <td>{{ $i + 1 }}</td>

                <td>{{ $obat->nama_obat }}</td>

                <td>Rp {{ number_format($obat->harga) }}</td>

                {{-- 🔥 STOK --}}
                <td>
                    @if($obat->stok <= 5)
                        <span class="badge bg-danger">
                            {{ $obat->stok }}
                        </span>
                    @else
                        <span class="badge bg-success">
                            {{ $obat->stok }}
                        </span>
                    @endif
                </td>

                {{-- 🔥 AKSI --}}
                <td>
                    <a href="{{ route('obat.edit', $obat->id) }}"
                        class="btn btn-warning btn-sm">
                        Edit
                    </a>

                    <form action="{{ route('obat.destroy', $obat->id) }}"
                        method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Hapus obat ini?')">
=======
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
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
<<<<<<< HEAD

            @empty
            <tr>
                <td colspan="5" class="text-center">
                    Data obat kosong
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>

=======
            @endforeach
        </tbody>
    </table>

</div>

>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
</x-layouts.app>