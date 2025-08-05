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

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'barang_tetap_id' => 'required|exists:barang_tetaps,id',
    //         'departemen_id' => 'required|exists:departemens,id',
    //         'tanggal_keluar' => 'required|date',
    //         'jam_keluar' => 'required',
    //         'jam_kembali' => 'nullable',
    //         'status' => 'required|in:dipinjam,dikembalikan,hilang',
    //         'pengguna' => 'required|string',
    //         'keperluan' => 'nullable|string',
    //     ]);

    //     BarangKeluarAset::create($request->all());

    //     return redirect()->route('barangKeluarAset.index')->with('success', 'Transaksi keluar aset berhasil disimpan.');
    // }

    // v2untuk logic ga bisa di pinjam untuk di menu barang keluar
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'barang_tetap_id' => 'required|exists:barang_tetaps,id',
    //         'departemen_id' => 'required|exists:departemens,id',
    //         'tanggal_keluar' => 'required|date',
    //         'jam_keluar' => 'required',
    //         'jam_kembali' => 'nullable',
    //         'status' => 'required|in:dipinjam,dikembalikan,hilang',
    //         'pengguna' => 'required|string',
    //         'keperluan' => 'nullable|string',
    //     ]);

    //     // Validasi: jika barang masih dipinjam, tolak transaksi baru
    //     $barang = BarangTetap::findOrFail($request->barang_tetap_id);
    //     if ($barang->status === 'dipinjam') {
    //         return back()->with('message', 'Barang ini masih dalam status DIPINJAM dan belum dikembalikan.')->withInput();
    //     }

    //     BarangKeluarAset::create($request->all());

    //     // Update status barang menjadi 'dipinjam' jika statusnya memang dipinjam
    //     if ($request->status === 'dipinjam') {
    //         $barang->status = 'dipinjam';
    //         $barang->save();
    //     }

    //     return redirect()->route('barangKeluarAset.index')->with('success', 'Transaksi keluar aset berhasil disimpan.');
    // }

    // v3 untuk logic ga bisa di pinjam untuk di menu barang keluar dan perawatan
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

        $barang = BarangTetap::findOrFail($request->barang_tetap_id);

        // Cegah jika barang masih dipinjam
        if ($barang->status === 'dipinjam') {
            return back()->with('message', 'Barang ini masih dalam status DIPINJAM. Tidak dapat dipinjam kembali.')->withInput();
        }

        // Cegah jika barang sedang dalam perawatan
        if (in_array($barang->status, ['perawatan', 'perbaikan'])) {
            return back()->with('message', 'Barang ini sedang dalam PERAWATAN atau PERBAIKAN. Tidak dapat dipinjam.')->withInput();
        }

        BarangKeluarAset::create($request->all());

        // Ubah status jadi dipinjam
        if ($request->status === 'dipinjam') {
            $barang->status = 'dipinjam';
            $barang->save();
        }

        return redirect()->route('barangKeluarAset.index')->with('success', 'Transaksi keluar aset berhasil disimpan.');
    }

    public function destroy($id)
    {
        $data = BarangKeluarAset::findOrFail($id);
        $data->delete();

        return redirect()->route('barangKeluarAset.index')->with('success', 'Transaksi berhasil dihapus.');
    }
}
