<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Poli;

class PoliController extends Controller
{
    // 🔹 TAMPILKAN DATA
    public function index()
    {
        $polis = Poli::all(); // ✅ ambil data dari database
        return view('admin.polis.index', compact('polis'));
    }

    // 🔹 FORM CREATE
    public function create()
    {
        return view('admin.polis.create');
    }

    // 🔹 SIMPAN DATA
    public function store(Request $request)
    {
        $request->validate([
            'nama_poli' => 'required|max:25',
            'keterangan' => 'required'
        ]);

        Poli::create($request->all());

        return redirect()->route('polis.index')
            ->with('success', 'Poli berhasil ditambahkan');
    }

    // 🔹 FORM EDIT
    public function edit($id)
    {
        $poli = Poli::findOrFail($id);
        return view('admin.polis.edit', compact('poli'));
    }

    // 🔹 UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_poli' => 'required|max:25',
            'keterangan' => 'required'
        ]);

        $poli = Poli::findOrFail($id);
        $poli->update($request->all());

        return redirect()->route('polis.index')
            ->with('success', 'Poli berhasil diupdate');
    }

    // 🔹 DELETE
    public function destroy($id)
    {
        $poli = Poli::findOrFail($id);
        $poli->delete();

        return redirect()->route('polis.index')
            ->with('success', 'Poli berhasil dihapus');
    }
}