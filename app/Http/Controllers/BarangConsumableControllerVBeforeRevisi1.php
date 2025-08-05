<?php

// app/Http/Controllers/BarangConsumableController.php
namespace App\Http\Controllers;

use App\Models\BarangConsumable;
use App\Models\KategoriBarang;
use App\Models\Brand;
use App\Models\Supplier;
use Illuminate\Http\Request;

class BarangConsumableController extends Controller
{
    public function index()
    {
        $data = BarangConsumable::with(['kategori', 'brand', 'supplier'])->latest()->get();
        return view('barang-consumable.index', compact('data'));
    }

    public function create()
    {
        return view('barang-consumable.create', [
            'kategoris' => KategoriBarang::all(),
            'brands' => Brand::all(),
            'suppliers' => Supplier::all()
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:barang_consumables,kode',
            'nama' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric',
        ]);

        BarangConsumable::create($request->all());

        return redirect()->route('barangConsumable.index')->with('success', 'Barang habis pakai berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = BarangConsumable::findOrFail($id);

        return view('barang-consumable.edit', [
            'barang' => $barang,
            'kategoris' => KategoriBarang::all(),
            'brands' => Brand::all(),
            'suppliers' => Supplier::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $barang = BarangConsumable::findOrFail($id);

        $request->validate([
            'kode' => 'required|unique:barang_consumables,kode,' . $id,
            'nama' => 'required',
            'kategori_id' => 'required',
            'stok' => 'required|numeric|min:0',
            'harga_beli' => 'nullable|numeric',
        ]);

        $barang->update($request->all());

        return redirect()->route('barangConsumable.index')->with('success', 'Data barang diperbarui.');
    }

    public function destroy($id)
    {
        $barang = BarangConsumable::findOrFail($id);
        $barang->delete();

        return redirect()->route('barangConsumable.index')->with('success', 'Barang dihapus.');
    }
}
