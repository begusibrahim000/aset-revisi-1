<?php

// app/Http/Controllers/Master/PemilikAsetController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\PemilikAset;
use Illuminate\Http\Request;

class PemilikAsetController extends Controller
{
    public function index()
    {
        $pemilik = PemilikAset::latest()->get();
        return view('master.pemilik.index', compact('pemilik'));
    }

    public function create()
    {
        return view('master.pemilik.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:pemilik_asets,name',
        ]);

        PemilikAset::create($request->only('name'));
        return redirect()->route('pemilikAset.index')->with('success', 'Pemilik Aset berhasil ditambahkan');
    }

    public function edit($id)
    {
        $pemilik = PemilikAset::findOrFail($id);
        return view('master.pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:pemilik_asets,name,' . $id,
        ]);

        $pemilik = PemilikAset::findOrFail($id);
        $pemilik->update($request->only('name'));
        return redirect()->route('pemilikAset.index')->with('success', 'Pemilik Aset berhasil diupdate');
    }

    public function destroy($id)
    {
        PemilikAset::findOrFail($id)->delete();
        return redirect()->route('pemilikAset.index')->with('success', 'Pemilik Aset berhasil dihapus');
    }
}
