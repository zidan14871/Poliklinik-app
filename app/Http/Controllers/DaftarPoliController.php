<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DaftarPoli;

class DaftarPoliController extends Controller
{
    public function store(Request $request)
    {
        // 🔹 CEK ANTRIAN AKTIF
        $cek = DaftarPoli::where('id_pasien', auth()->id())
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->exists();

        if ($cek) {
            return back()->with('error', 'Masih ada antrian aktif!');
        }

        // 🔹 SIMPAN DATA
        DaftarPoli::create([
            'id_pasien' => auth()->id(),
            'id_jadwal' => $request->id_jadwal,
            'keluhan' => 'Tidak ada',
            'no_antrian' => rand(1, 100), // nanti bisa dibuat lebih proper
            'status' => 'menunggu',
        ]);

        return back()->with('success', 'Berhasil daftar poli!');
    }
}