<?php

// app/Http/Controllers/Master/KondisiController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Kondisi;
use Illuminate\Http\Request;

class KondisiController extends Controller
{
    public function index()
    {
        $kondisis = Kondisi::latest()->get();
        return view('master.kondisi.index', compact('kondisis'));
    }

    public function create()
    {
        return view('master.kondisi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:kondisis,name',
        ]);

        Kondisi::create($request->only('name'));
        return redirect()->route('kondisi.index')->with('success', 'Kondisi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $kondisi = Kondisi::findOrFail($id);
        return view('master.kondisi.edit', compact('kondisi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:kondisis,name,' . $id,
        ]);

        $kondisi = Kondisi::findOrFail($id);
        $kondisi->update($request->only('name'));
        return redirect()->route('kondisi.index')->with('success', 'Kondisi berhasil diupdate');
    }

    public function destroy($id)
    {
        Kondisi::findOrFail($id)->delete();
        return redirect()->route('kondisi.index')->with('success', 'Kondisi berhasil dihapus');
    }
}
