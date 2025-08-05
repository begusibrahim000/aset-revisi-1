<?php

// app/Http/Controllers/Master/KategoriController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\KategoriBarang;

class KategoriController extends Controller
{
    // public function index()
    // {
    //     $kategori = KategoriBarang::latest()->get();
    //     return view('master.kategori.index', compact('kategori'));
    // }

    // v revisi 1
    public function index()
    {
        $data = KategoriBarang::withCount(['barangTetap', 'barangConsumable'])->get();
        return view('master.kategori.index', compact('data'));
    }

    public function create()
    {
        return view('master.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:kategori_barangs,name',
        ]);

        KategoriBarang::create($request->only('name'));
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kategori = KategoriBarang::findOrFail($id);
        return view('master.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:kategori_barangs,name,' . $id,
        ]);

        $kategori = KategoriBarang::findOrFail($id);
        $kategori->update($request->only('name'));
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diupdate');
    }

    public function destroy($id)
    {
        KategoriBarang::findOrFail($id)->delete();
        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
    }
}
