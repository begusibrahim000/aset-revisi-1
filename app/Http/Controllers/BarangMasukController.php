<?php

// app/Http/Controllers/BarangMasukController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\BarangMasuk;
use App\Models\BarangConsumable;
use App\Models\BarangTetap;
use App\Models\Supplier;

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
            'barangsTetap' => \App\Models\BarangTetap::orderBy('nama')->get(), // revisi 1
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
    //         // Simpan transaksi barang masuk
    //         $barangMasuk = BarangMasuk::create($request->all());

    //         // Update stok
    //         $barang = BarangConsumable::find($request->barang_consumable_id);
    //         $barang->stok += $request->jumlah;
    //         $barang->save();

    //         // Catat histori stok
    //         HistoriStok::create([
    //             'barang_consumables_id' => $barang->id, // revisi 1
    //             'jenis' => 'masuk',
    //             'jumlah' => $request->jumlah,
    //             'sumber' => 'BarangMasuk #' . $barangMasuk->id,
    //             'keterangan' => 'Barang masuk dari supplier',
    //             'waktu' => now(),
    //         ]);
    //     });

    //     return redirect()->route('barangMasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
    // }

    // v revisi 1
    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'barang_consumable_id' => 'required|exists:barang_consumables,id',
    //         'barang_tetap_id' => 'required|exists:barang_tetaps,id',
    //         'tanggal_masuk' => 'required|date',
    //         'jumlah' => 'required|numeric|min:1',
    //         'harga_satuan' => 'nullable|numeric',
    //     ]);

    //     DB::transaction(function () use ($request) {
    //         // Simpan transaksi barang masuk
    //         $barangMasuk = BarangMasuk::create($request->all());

    //         if ($request->barang_consumable_id && $request->barang_tetap_id) {
    //             return back()->withErrors(['message' => 'Pilih hanya satu jenis barang.']);
    //         }else {

    //             // Update histori stok atau barang tetap
    //             if ($request->barang_consumable_id) {
    //                 $barang = BarangConsumable::findOrFail($request->barang_consumable_id);
    //                 $barang->stok += $request->jumlah;
    //                 $barang->save();

    //                 // Catat histori stok
    //                 HistoriStok::create([
    //                     'barang_consumables_id' => $barang->id,
    //                     'jenis' => 'masuk',
    //                     'jumlah' => $request->jumlah,
    //                     'sumber' => 'BarangMasuk #' . $barangMasuk->id,
    //                     'keterangan' => 'Barang habis pakai masuk',
    //                     'waktu' => now(),
    //                 ]);
    //             } elseif ($request->barang_tetap_id) {
    //                 $barang = BarangTetap::findOrFail($request->barang_tetap_id);
    //                 $barang->stok += $request->jumlah;
    //                 $barang->save();

    //                 HistoriStok::create([
    //                     'barang_tetaps_id' => $barang->id,
    //                     'jenis' => 'masuk',
    //                     'jumlah' => $request->jumlah,
    //                     'sumber' => 'BarangMasuk #' . $barangMasuk->id,
    //                     'keterangan' => 'Barang tetap masuk',
    //                     'waktu' => now(),
    //                 ]);
    //             } 

    //         }

    //     });

    //     return redirect()->route('barangMasuk.index')->with('success', 'Barang masuk berhasil ditambahkan.');
    // }

    // v revisi 1 bagian 2
    public function store(Request $request)
    {
        $request->validate([
            'barang_consumable_id' => 'nullable|exists:barang_consumables,id',
            'barang_tetap_id' => 'nullable|exists:barang_tetaps,id',
            'tanggal_masuk' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'harga_satuan' => 'nullable|numeric',
            'supplier_id' => 'nullable|exists:suppliers,id',
        ]);

        if (!$request->barang_consumable_id && !$request->barang_tetap_id) {
            return back()->with('message', 'Pilih salah satu jenis barang.')->withInput();
        }

        if ($request->barang_consumable_id && $request->barang_tetap_id) {
            return back()->with('message', 'Pilih hanya satu jenis barang.')->withInput();
        }

        DB::transaction(function () use ($request) {
            $barangMasuk = BarangMasuk::create($request->all());

            if ($request->barang_consumable_id) {
                $barang = BarangConsumable::findOrFail($request->barang_consumable_id);
                $barang->stok += $request->jumlah;
                $barang->save();

                HistoriStok::create([
                    'barang_consumables_id' => $barang->id,
                    'jenis' => 'masuk',
                    'jumlah' => $request->jumlah,
                    'sumber' => 'BarangMasuk #' . $barangMasuk->id,
                    'keterangan' => 'Barang habis pakai masuk',
                    'waktu' => now(),
                ]);
            } elseif ($request->barang_tetap_id) {
                $barang = BarangTetap::findOrFail($request->barang_tetap_id);

                // dd($barang->id);

                // barang tetap tidak pakai stok, karena setiap barang unik, satuan, dan tidak dihitung massal.
                // $barang->stok += $request->jumlah;
                // $barang->save();

                HistoriStok::create([
                    'barang_tetaps_id' => $barang->id,
                    'jenis' => 'masuk',
                    'jumlah' => $request->jumlah,
                    'sumber' => 'BarangMasuk #' . $barangMasuk->id,
                    'keterangan' => 'Barang tetap masuk',
                    'waktu' => now(),
                ]);
            }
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
