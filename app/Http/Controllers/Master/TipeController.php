<?php

// app/Http/Controllers/Master/TipeController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\TipeBarang;
use Illuminate\Http\Request;

class TipeController extends Controller
{
    public function index()
    {
        $tipe = TipeBarang::latest()->get();
        return view('master.tipe.index', compact('tipe'));
    }

    public function create()
    {
        return view('master.tipe.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:tipe_barangs,name',
        ]);

        TipeBarang::create($request->only('name'));
        return redirect()->route('tipe.index')->with('success', 'Tipe Barang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $tipe = TipeBarang::findOrFail($id);
        return view('master.tipe.edit', compact('tipe'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:tipe_barangs,name,' . $id,
        ]);

        $tipe = TipeBarang::findOrFail($id);
        $tipe->update($request->only('name'));
        return redirect()->route('tipe.index')->with('success', 'Tipe Barang berhasil diupdate');
    }

    public function destroy($id)
    {
        TipeBarang::findOrFail($id)->delete();
        return redirect()->route('tipe.index')->with('success', 'Tipe Barang berhasil dihapus');
    }
}
