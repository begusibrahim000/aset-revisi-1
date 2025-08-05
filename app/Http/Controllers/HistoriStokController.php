<?php

namespace App\Http\Controllers;

use App\Models\HistoriStok;

class HistoriStokController extends Controller
{
    public function index()
    {
        $data = HistoriStok::with('barang')->latest()->get();
        return view('stok-histori.index', compact('data'));
    }
}
