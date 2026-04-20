<?php

namespace App\Http\Controllers\Admin;

<<<<<<< HEAD
use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;
=======
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class PoliController extends Controller
{
    public function index()
    {
        $polis = Poli::all();
        return view('admin.polis.index', compact('polis'));
    }

    public function create()
    {
        return view('admin.polis.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_poli' => 'required',
            'keterangan' => 'nullable',
        ]);

        Poli::create($validated);
<<<<<<< HEAD

        return redirect()->route('polis.index')
            ->with('success', 'Poli berhasil ditambahkan');
=======
        return redirect()->route('polis.index')
            ->with('success', 'Poli berhasil di tambahkan')
            ->with('type', 'success');
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }

    public function edit($id)
    {
        $poli = Poli::findOrFail($id);
        return view('admin.polis.edit', compact('poli'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama_poli' => 'required',
            'keterangan' => 'nullable',
        ]);

        $poli = Poli::findOrFail($id);
        $poli->update($validated);

        return redirect()->route('polis.index')
<<<<<<< HEAD
            ->with('success', 'Poli berhasil diupdate');
=======
            ->with('success', 'Polis berhasil di update');
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }

    public function destroy($id)
    {
        $poli = Poli::findOrFail($id);
        $poli->delete();

        return redirect()->route('polis.index')
<<<<<<< HEAD
            ->with('success', 'Poli berhasil dihapus');
=======
            ->with('success', 'Polis berhasil di hapus !');
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }
}