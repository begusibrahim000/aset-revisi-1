<?php

// app/Http/Controllers/BarangTetapController.php
namespace App\Http\Controllers;

use App\Models\BarangTetap;
use App\Models\KategoriBarang;
use App\Models\Brand;
use App\Models\TipeBarang;
use App\Models\Lokasi;
use App\Models\Kondisi;
use App\Models\PemilikAset;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BarangTetapController extends Controller
{
    public function index()
    {
        // $data = BarangTetap::with(['kategori', 'lokasi', 'kondisi'])->latest()->get();
        $data = BarangTetap::with([
            'kategori', 'lokasi', 'kondisi', 'pemilik', 'brand', 'tipe', 'supplier'
        ])->latest()->get();

        return view('barang-tetap.index', compact('data'));
    }

    public function create()
    {
        return view('barang-tetap.create', [
            'kategoris' => KategoriBarang::all(),
            'brands' => Brand::all(),
            'tipes' => TipeBarang::all(),
            'lokasis' => Lokasi::all(),
            'kondisis' => Kondisi::all(),
            'pemiliks' => PemilikAset::all(),
            'suppliers' => Supplier::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:barang_tetaps,kode',
            'nama' => 'required',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'kondisi_id' => 'required',
            'pemilik_id' => 'required',
            'status' => 'required|in:ready,dipinjam,rusak,perbaikan,perawatan,hilang',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $filename = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/foto_barang', $filename);
            $data['foto'] = $filename;
        }

        BarangTetap::create($data);

        return redirect()->route('barangTetap.index')->with('success', 'Barang tetap berhasil ditambahkan');
    }

    public function edit($id)
    {
        $barang = BarangTetap::findOrFail($id);

        return view('barang-tetap.edit', [
            'barang' => $barang,
            'kategoris' => KategoriBarang::all(),
            'brands' => Brand::all(),
            'tipes' => TipeBarang::all(),
            'lokasis' => Lokasi::all(),
            'kondisis' => Kondisi::all(),
            'pemiliks' => PemilikAset::all(),
            'suppliers' => Supplier::all(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $barang = BarangTetap::findOrFail($id);

        $request->validate([
            'kode' => 'required|unique:barang_tetaps,kode,' . $id,
            'nama' => 'required',
            'kategori_id' => 'required',
            'lokasi_id' => 'required',
            'kondisi_id' => 'required',
            'pemilik_id' => 'required',
            'status' => 'required|in:ready,dipinjam,rusak,perbaikan,perawatan,hilang',
            'foto' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($barang->foto && Storage::exists('public/foto_barang/' . $barang->foto)) {
                Storage::delete('public/foto_barang/' . $barang->foto);
            }

            $file = $request->file('foto');
            $filename = Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('public/foto_barang', $filename);
            $data['foto'] = $filename;
        }

        $barang->update($data);

        return redirect()->route('barangTetap.index')->with('success', 'Barang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $barang = BarangTetap::findOrFail($id);

        if ($barang->foto && Storage::exists('public/foto_barang/' . $barang->foto)) {
            Storage::delete('public/foto_barang/' . $barang->foto);
        }

        $barang->delete();

        return redirect()->route('barangTetap.index')->with('success', 'Barang berhasil dihapus');
    }
}
