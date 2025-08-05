<?php

// app/Http/Controllers/BarangConsumableController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangConsumable;
use App\Models\KategoriBarang;
use App\Models\Brand;
use App\Models\Supplier;

use Illuminate\Support\Str;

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
            // 'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // BarangConsumable::create($request->all());

        $data = $request->all();

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/foto_barang', $filename);
            $data['foto'] = $filename;
        }

        BarangConsumable::create($data);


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
            // 'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        // $barang->update($request->all());

        $data = $request->all();

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($barang->foto && \Storage::exists('public/foto_barang/' . $barang->foto)) {
                \Storage::delete('public/foto_barang/' . $barang->foto);
            }

            $file = $request->file('foto');
            $filename = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/foto_barang', $filename);
            $data['foto'] = $filename;
        }

        $barang->update($data);


        return redirect()->route('barangConsumable.index')->with('success', 'Data barang diperbarui.');
    }

    public function destroy($id)
    {
        $barang = BarangConsumable::findOrFail($id);
        $barang->delete();

        return redirect()->route('barangConsumable.index')->with('success', 'Barang dihapus.');
    }
}
