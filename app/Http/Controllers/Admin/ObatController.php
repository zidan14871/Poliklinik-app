<?php
<<<<<<< HEAD

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Obat;
use Illuminate\Http\Request;
=======
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Obat;
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8

class ObatController extends Controller
{
    public function index()
    {
<<<<<<< HEAD
        $obats = Obat::latest()->get();
        return view('admin.obat.index', compact('obats'));
=======
        $obat = Obat::all();
        return view('admin.obat.index', compact('obat'));
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $request->validate([
<<<<<<< HEAD
            'nama_obat' => 'required|string',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0', 
        ]);

        Obat::create([
            'nama_obat' => $request->nama_obat,
            'harga' => $request->harga,
            'stok' => $request->stok, 
        ]);

        return redirect()->route('obat.index')
            ->with('success', 'Obat berhasil ditambahkan');
=======
            'nama_obat' => 'required',
            'kemasan' => 'required',
            'harga' => 'required|numeric',
        ]);

        Obat::create($request->all());

        return redirect()->route('obat.index');
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }

    public function edit($id)
    {
        $obat = Obat::findOrFail($id);
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, $id)
    {
<<<<<<< HEAD
        $request->validate([
            'nama_obat' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric|min:0', 
        ]);


        $obat = Obat::findOrFail($id);

        $obat->update([
            'nama_obat' => $request->nama_obat,
            'harga' => $request->harga,
            'stok' => $request->stok, 
        ]);

        return redirect()->route('obat.index')
            ->with('success', 'Obat berhasil diupdate');
=======
        $obat = Obat::findOrFail($id);
        $obat->update($request->all());

        return redirect()->route('obat.index');
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }

    public function destroy($id)
    {
        Obat::findOrFail($id)->delete();

<<<<<<< HEAD
        return redirect()->route('obat.index')
            ->with('success', 'Obat berhasil dihapus');
=======
        return back();
>>>>>>> 560471751d6c4635e20b86cda26e6142c14df4d8
    }
}