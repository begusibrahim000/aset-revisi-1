<?php

// app/Http/Controllers/BarangKeluarAsetController.php
namespace App\Http\Controllers;

use App\Models\BarangKeluarAset;
use App\Models\BarangTetap;
use App\Models\Departemen;
use Illuminate\Http\Request;

class BarangKeluarAsetController extends Controller
{
    public function index()
    {
        $data = BarangKeluarAset::with(['barang', 'departemen'])->latest()->get();
        return view('barang-keluar-aset.index', compact('data'));
    }

    public function create()
    {
        return view('barang-keluar-aset.create', [
            'barangs' => BarangTetap::orderBy('nama')->get(),
            'departemens' => Departemen::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_tetap_id' => 'required|exists:barang_tetaps,id',
            'departemen_id' => 'required|exists:departemens,id',
            'tanggal_keluar' => 'required|date',
            'jam_keluar' => 'required',
            'jam_kembali' => 'nullable',
            'status' => 'required|in:dipinjam,dikembalikan,hilang',
            'pengguna' => 'required|string',
            'keperluan' => 'nullable|string',
        ]);

        BarangKeluarAset::create($request->all());

        return redirect()->route('barangKeluarAset.index')->with('success', 'Transaksi keluar aset berhasil disimpan.');
    }

    public function destroy($id)
    {
        $data = BarangKeluarAset::findOrFail($id);
        $data->delete();

        return redirect()->route('barangKeluarAset.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
