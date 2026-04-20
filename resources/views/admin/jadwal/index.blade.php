<<<<<<< HEAD
<x-layouts.app title="Data Jadwal">

<h1 class="mb-4 text-xl font-bold">Data Jadwal Periksa</h1>

<a href="{{ route('jadwal.create') }}" class="btn btn-primary mb-3">
    + Tambah Jadwal
</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>No</th>
            <th>Poli</th>
            <th>Dokter</th>
            <th>Hari</th>
            <th>Jam</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($jadwals as $i => $j)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $j->poli->nama_poli ?? '-' }}</td>
            <td>{{ $j->dokter->name ?? '-' }}</td>
            <td>{{ $j->hari }}</td>
            <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
            <td>
                <a href="{{ route('jadwal.edit', $j->id) }}" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <form action="{{ route('jadwal.destroy', $j->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus jadwal ini?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada jadwal</td>
        </tr>
        @endforelse
    </tbody>
</table>
=======
<x-layouts.app title="Data Jadwal Periksa">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Data Jadwal Periksa
        </h2>

        <a href="{{ route('jadwal.create') }}" 
           class="btn bg-[#2d4499] hover:bg-[#1e2d6b] 
                  text-white border-none rounded-lg px-5">
            <i class="fas fa-plus"></i>
            Tambah Jadwal
        </a>
    </div>

    {{-- Alert --}}
    @if(session('success'))
    <div class="alert alert-success mb-4 rounded-xl shadow-sm">
        <i class="fas fa-circle-check"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Card --}}
    <div class="card bg-base-100 shadow-md rounded-2xl border">
        <div class="card-body p-0">

            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">

                    {{-- Head --}}
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Dokter</th>
                            <th class="px-6 py-4">Poli</th>
                            <th class="px-6 py-4">Hari</th>
                            <th class="px-6 py-4">Jam</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>

                    {{-- Body --}}
                    <tbody>
                        @forelse($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50 transition">

                            {{-- Dokter --}}
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $jadwal->dokter->nama ?? '-' }}
                            </td>

                            {{-- Poli --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ $jadwal->dokter->poli->nama_poli ?? '-' }}
                            </td>

                            {{-- Hari --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ $jadwal->hari }}
                            </td>

                            {{-- Jam --}}
                            <td class="px-6 py-4 text-slate-500">
                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">

                                    {{-- Edit --}}
                                    <a href="{{ route('jadwal.edit', $jadwal->id) }}"
                                       class="btn btn-sm bg-amber-500 hover:bg-amber-600 
                                              text-white border-none rounded-lg px-4">
                                        <i class="fas fa-pen-to-square"></i>
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('jadwal.destroy', $jadwal->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            onclick="return confirm('Yakin ingin menghapus jadwal ini?')"
                                            class="btn btn-sm bg-red-500 hover:bg-red-600 
                                                   text-white border-none rounded-lg px-4">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-14 text-slate-400">
                                <i class="fas fa-calendar-xmark text-3xl mb-3 block"></i>
                                Belum ada jadwal periksa
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </div>
    </div>
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

</x-layouts.app>