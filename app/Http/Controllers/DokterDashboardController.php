<?php

namespace App\Http\Controllers;

use App\Models\DaftarPoli;
use App\Models\Periksa;

class DokterDashboardController extends Controller
{
    public function index()
    {
        return view('dokter.dashboard', [
            'totalPasien' => DaftarPoli::count(),
            'totalMenunggu' => DaftarPoli::where('status', 'menunggu')->count(),
            'totalSelesai' => DaftarPoli::where('status', 'selesai')->count(),

            'antrian' => DaftarPoli::with(['pasien', 'jadwalPeriksa'])
                ->where('status', 'menunggu')
                ->get(),

            // ❌ FIX: tidak pakai pasien langsung
            'riwayat' => Periksa::with('daftarPoli')
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }
}