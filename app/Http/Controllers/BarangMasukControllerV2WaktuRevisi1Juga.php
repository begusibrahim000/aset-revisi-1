<?php

// app/Http/Controllers/BarangMasukController.php
namespace App\Http\Controllers;

use App\Models\BarangMasuk;
use App\Models\BarangConsumable;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\HistoriStok;

class BarangMasukController extends Controller
{
    public function index()
    {
        $data = BarangMasuk::with(['barang', 'supplier'])->latest()->get();
        return view('barang-masuk.index', compact('data'));
    }

    public function create()
    {
        return view('barang-masuk.create', [
            'barangs' => BarangConsumable::orderBy('nama')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
        ]);
    }

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'barang_consumable_id' => 'required|exists:barang_consumables,id',
    //         'tanggal_masuk' => 'required|date',
    //         'jumlah' => 'required|numeric|min:1',
    //         'harga_satuan' => 'nullable|numeric',
    //     ]);

    //     DB::transaction(function () use ($request) {
    //         BarangMasuk::create($request->all());

    //         // update stok di barang
    //         $barang = BarangConsumable::find($request->barang_consumable_id);
    //         $barang->stok += $request->jumlah;
    //         $barang->save();
    //     });

    //     return redirect()->route('barangMasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
    // }

    // v2
    public function store(Request $request)
{
    $request->validate([
        'barang_consumable_id' => 'required|exists:barang_consumables,id',
        'tanggal_masuk' => 'required|date',
        'jumlah' => 'required|numeric|min:1',
        'harga_satuan' => 'nullable|numeric',
    ]);

    DB::transaction(function () use ($request) {
        // Simpan transaksi barang masuk
        $barangMasuk = BarangMasuk::create($request->all());

        // Update stok
        $barang = BarangConsumable::find($request->barang_consumable_id);
        $barang->stok += $request->jumlah;
        $barang->save();

        // Catat histori stok
        HistoriStok::create([
            // 'barang_habis_pakai_id' => $barang->id,
            'barang_consumables_id' => $barang->id, // revisi 1
            'jenis' => 'masuk',
            'jumlah' => $request->jumlah,
            'sumber' => 'BarangMasuk #' . $barangMasuk->id,
            'keterangan' => 'Barang masuk dari supplier',
            'waktu' => now(),
        ]);
    });

    return redirect()->route('barangMasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
}

    public function destroy($id)
    {
        $transaksi = BarangMasuk::findOrFail($id);

        DB::transaction(function () use ($transaksi) {
            // rollback stok
            $barang = $transaksi->barang;
            $barang->stok -= $transaksi->jumlah;
            $barang->save();

            $transaksi->delete();
        });

        return redirect()->route('barangMasuk.index')->with('success', 'Transaksi dihapus & stok dikurangi.');
    }
}
