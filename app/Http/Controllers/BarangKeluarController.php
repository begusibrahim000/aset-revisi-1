<?php

// app/Http/Controllers/BarangKeluarController.php
namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\BarangConsumable;
use App\Models\Departemen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\HistoriStok;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $data = BarangKeluar::with(['barang', 'departemen'])->latest()->get();
        return view('barang-keluar.index', compact('data'));
    }

    public function create()
    {
        return view('barang-keluar.create', [
            'barangs' => BarangConsumable::orderBy('nama')->get(),
            'departemens' => Departemen::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_consumable_id' => 'required|exists:barang_consumables,id',
            'tanggal_keluar' => 'required|date',
            'jumlah' => 'required|numeric|min:1',
            'departemen_id' => 'required|exists:departemens,id',
            'keperluan' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $barang = BarangConsumable::findOrFail($request->barang_consumable_id);

            if ($barang->stok < $request->jumlah) {
                abort(400, 'Stok tidak mencukupi.');
            }

            // Simpan transaksi barang keluar
            $barangKeluar = BarangKeluar::create($request->all());

            // Kurangi stok
            $barang->stok -= $request->jumlah;
            $barang->save();

            // Catat histori stok
            HistoriStok::create([
                'barang_consumables_id' => $barang->id, // revisi 1
                'jenis' => 'keluar',
                'jumlah' => $request->jumlah,
                'sumber' => 'BarangKeluar #' . $barangKeluar->id,
                'keterangan' => $request->keperluan ?? 'Barang keluar untuk keperluan tertentu',
                'waktu' => now(),
            ]);
        });

        return redirect()->route('barangKeluar.index')->with('success', 'Barang keluar berhasil disimpan.');
    }

    public function destroy($id)
    {
        $keluar = BarangKeluar::findOrFail($id);

        DB::transaction(function () use ($keluar) {
            // rollback stok
            $barang = $keluar->barang;
            $barang->stok += $keluar->jumlah;
            $barang->save();

            $keluar->delete();
        });

        return redirect()->route('barangKeluar.index')->with('success', 'Transaksi dihapus & stok dikembalikan.');
    }
}
