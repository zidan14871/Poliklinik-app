<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DaftarPoli;
use App\Models\JadwalPeriksa;

class PasienDashboardController extends Controller
{
    public function index()
    {
        $antrian = DaftarPoli::with('jadwalPeriksa.dokter.poli')
            ->where('id_pasien', auth()->id())
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->first();

        $jadwal = JadwalPeriksa::with('dokter.poli')->get();

        return view('pasien.dashboard', compact('antrian', 'jadwal'));
    }

    public function riwayat()
    {
        $riwayat = DaftarPoli::with(['jadwalPeriksa', 'periksa'])
            ->where('id_pasien', auth()->id())
            ->latest()
            ->get();

        return view('pasien.riwayat', compact('riwayat'));
    }

    public function detailRiwayat($id)
    {
        $data = DaftarPoli::with([
            'jadwalPeriksa',
            'periksa.detailPeriksas.obat'
        ])->findOrFail($id);

        return view('pasien.detail-riwayat', compact('data'));
    }
}