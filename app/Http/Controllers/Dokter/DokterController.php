<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DaftarPoli;
use App\Models\Periksa;
use App\Models\Obat;
use App\Models\DetailPeriksa;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use App\Events\AntrianUpdated;
use App\Exports\JadwalExport;
use App\Exports\RiwayatExport;
use Maatwebsite\Excel\Facades\Excel;

class DokterController extends Controller
{
    // =========================
    // DASHBOARD
    // =========================
    public function dashboard()
    {
        $user = auth()->user();

        $antrians = DaftarPoli::with([
            'pasien',
            'jadwal.poli',
            'jadwal.dokter',
            'periksa.detailPeriksa.obat'
        ])
        ->whereHas('jadwal', function ($q) use ($user) {
            $q->where('id_dokter', $user->id);
        })
        ->orderBy('no_antrian')
        ->get();

        // =========================
        // STATISTIK (AMAN)
        // =========================
        $totalPasien = $antrians->count();

        $totalMenunggu = $antrians->filter(function ($a) {
            return is_null($a->periksa);
        })->count();

        $totalSelesai = $antrians->filter(function ($a) {
            return optional($a->periksa)->catatan !== null;
        })->count();

        // =========================
        // GROUP BY POLI
        // =========================
        $antrianPerPoli = $antrians->groupBy(function ($item) {
            return $item->jadwal->poli->nama ?? 'Tanpa Poli';
        });

        return view('dokter.dashboard', compact(
            'antrians',
            'totalPasien',
            'totalMenunggu',
            'totalSelesai',
            'antrianPerPoli'
        ));
    }

    // =========================
    // PANGGIL PASIEN
    // =========================
    public function panggil($id)
    {
        $antrian = DaftarPoli::with([
            'jadwal.poli',
            'jadwal.dokter',
            'periksa'
        ])->findOrFail($id);

        if ($antrian->jadwal->id_dokter != auth()->id()) {
            abort(403);
        }

        if ($antrian->status === 'dipanggil') {
            return back()->with('error', 'Sudah dipanggil');
        }

        $antrian->update([
            'status' => 'dipanggil'
        ]);

        if (!$antrian->periksa) {
            Periksa::create([
                'id_daftar_poli' => $antrian->id,
                'tanggal_periksa' => now(),
            ]);
        }

        broadcast(new AntrianUpdated($antrian));

        return back()->with('success', 'Pasien dipanggil');
    }

    // =========================
    // FORM PERIKSA
    // =========================
    public function formPeriksa($id)
    {
        $periksa = Periksa::with([
            'daftarPoli.pasien',
            'daftarPoli.jadwal.poli',
            'detailPeriksa.obat'
        ])->findOrFail($id);

        $obats = Obat::all();

        return view('dokter.periksa', compact('periksa', 'obats'));
    }

    // =========================
    // SIMPAN PERIKSA
    // =========================
    public function simpanPeriksa(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'required|string',
            'biaya_periksa' => 'required|numeric|min:0',
            'obat' => 'required|array',
            'obat.*' => 'exists:obat,id',
        ]);

        DB::beginTransaction();

        try {

            $periksa = Periksa::with('daftarPoli')->findOrFail($id);

            if ($periksa->detailPeriksa()->exists()) {
                throw new \Exception("Sudah pernah disimpan!");
            }

            $totalObat = 0;
            $selected = [];

            foreach ($request->obat as $id_obat) {
                $obat = Obat::lockForUpdate()->findOrFail($id_obat);

                if ($obat->stok <= 0) {
                    throw new \Exception("Stok {$obat->nama_obat} habis!");
                }

                $totalObat += $obat->harga;
                $selected[] = $obat;
            }

            $total = $request->biaya_periksa + $totalObat;

            foreach ($selected as $obat) {
                DetailPeriksa::create([
                    'id_periksa' => $periksa->id,
                    'id_obat' => $obat->id,
                ]);

                $obat->decrement('stok');
            }

            $periksa->update([
                'catatan' => $request->catatan,
                'biaya_periksa' => $total,
            ]);

            $periksa->daftarPoli->update([
                'status' => 'selesai'
            ]);

            if (!$periksa->pembayaran) {
                Pembayaran::create([
                    'periksa_id' => $periksa->id,
                    'total_bayar' => $total,
                    'status' => 'pending',
                ]);
            }

            DB::commit();

            broadcast(new AntrianUpdated($periksa->daftarPoli));

            return back()->with('success', 'Berhasil')->with('done', true);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', $e->getMessage());
        }
    }

    // =========================
    // RIWAYAT (FIX FINAL)
    // =========================
    public function riwayat($id_pasien)
{
    $user = auth()->user();

    $riwayats = DaftarPoli::with([
        'jadwal.poli',
        'periksa.detailPeriksa.obat',
        'pasien'
    ])
    ->where('id_pasien', $id_pasien)
    ->whereHas('jadwal', function ($q) use ($user) {
        $q->where('id_dokter', $user->id);
    })
    ->latest()
    ->get();

    return view('dokter.riwayat', compact('riwayats'));
}

    // =========================
    // STRUK (FIX ERROR)
    // =========================
    public function struk($id)
    {
        $periksa = Periksa::with([
            'daftarPoli.pasien',
            'daftarPoli.jadwal.poli',
            'detailPeriksa.obat'
        ])->findOrFail($id);

        return view('dokter.struk', compact('periksa'));
    }

    // =========================
    // EXPORT JADWAL
    // =========================
    public function exportJadwal()
    {
        $user = auth()->user();

        return Excel::download(
            new JadwalExport($user->id),
            'jadwal-dokter.xlsx'
        );
    }

    // =========================
    // EXPORT JADWAL
    // =========================
    public function exportRiwayat()
    {
        $user = auth()->user();

        return Excel::download(
            new RiwayatExport($user->id),
            'riwayat-pasien.xlsx'
        );
    }
}