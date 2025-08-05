<?php

// app/Http/Controllers/PerawatanController.php
namespace App\Http\Controllers;

use App\Models\Perawatan;
use App\Models\BarangTetap;
use Illuminate\Http\Request;

class PerawatanController extends Controller
{
    public function index()
    {
        $data = Perawatan::with('barang')->latest()->get();
        return view('perawatan.index', compact('data'));
    }

    public function create()
    {
        return view('perawatan.create', [
            'barangs' => BarangTetap::orderBy('nama')->get(),
        ]);
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'barang_tetap_id' => 'required|exists:barang_tetaps,id',
    //         'tanggal_masuk' => 'required|date',
    //         'deskripsi_kerusakan' => 'required|string',
    //         'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
    //         'status' => 'required|in:perbaikan,selesai,batal',
    //     ]);

    //     Perawatan::create($request->all());

    //     return redirect()->route('perawatan.index')->with('success', 'Data perawatan berhasil disimpan.');
    // }

    // v2 - revisi 1
    public function store(Request $request)
    {
        $request->validate([
            'barang_tetap_id' => 'required|exists:barang_tetaps,id',
            'tanggal_masuk' => 'required|date',
            'deskripsi_kerusakan' => 'required|string',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_masuk',
            'status' => 'required|in:perbaikan,selesai,batal',
        ]);

        // Simpan data perawatan
        $perawatan = Perawatan::create($request->all());

        // Ambil barang tetap
        $barang = BarangTetap::findOrFail($request->barang_tetap_id);

        // Update status barang tetap
        if ($request->status === 'perbaikan') {
            $barang->status = 'perbaikan'; // tidak bisa dipinjam
        } elseif ($request->status === 'selesai') {
            $barang->status = 'ready'; // siap dipakai/pinjam
        } elseif ($request->status === 'batal') {
            $barang->status = 'ready'; // fallback juga
        }

        $barang->save();

        return redirect()->route('perawatan.index')->with('success', 'Data perawatan berhasil disimpan.');
    }


    public function destroy($id)
    {
        $data = Perawatan::findOrFail($id);
        $data->delete();

        return redirect()->route('perawatan.index')->with('success', 'Data perawatan dihapus.');
    }
}
