<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Periksa;
use App\Models\DaftarPoli;
use App\Models\Obat;
use App\Models\DetailPeriksa;

class PeriksaController extends Controller
{
    public function create($id)
    {
        $data = DaftarPoli::with('pasien')->findOrFail($id);
        $obats = Obat::all();

        return view('dokter.create', compact('data', 'obats'));
    }

    public function store(Request $request)
    {
        $biayaDokter = 50000;

        $periksa = Periksa::create([
            'id_daftar_poli' => $request->id_daftar_poli,
            'catatan' => $request->catatan,
            'tgl_periksa' => now(),
            'biaya_periksa' => 0,
        ]);

        $totalObat = 0;
        $obats = $request->obat ?? [];

        if (!is_array($obats)) {
            $obats = [$obats];
        }

        foreach ($obats as $id_obat) {
            $obat = Obat::find($id_obat);

            if ($obat) {
                $totalObat += $obat->harga;

                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $id_obat,
                ]);
            }
        }

        $periksa->update([
            'biaya_periksa' => $biayaDokter + $totalObat
        ]);

        DaftarPoli::where('id', $request->id_daftar_poli)
            ->update(['status' => 'selesai']);

        return redirect()->route('dokter.dashboard');
    }
}