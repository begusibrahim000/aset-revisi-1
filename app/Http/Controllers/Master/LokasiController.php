<?php

// app/Http/Controllers/Master/LokasiController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Lokasi;
use Illuminate\Http\Request;

class LokasiController extends Controller
{
    public function index()
    {
        $lokasis = Lokasi::latest()->get();
        return view('master.lokasi.index', compact('lokasis'));
    }

    public function create()
    {
        return view('master.lokasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:lokasis,name',
        ]);

        Lokasi::create($request->only('name'));
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $lokasi = Lokasi::findOrFail($id);
        return view('master.lokasi.edit', compact('lokasi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:lokasis,name,' . $id,
        ]);

        $lokasi = Lokasi::findOrFail($id);
        $lokasi->update($request->only('name'));
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil diupdate');
    }

    public function destroy($id)
    {
        Lokasi::findOrFail($id)->delete();
        return redirect()->route('lokasi.index')->with('success', 'Lokasi berhasil dihapus');
    }
}
