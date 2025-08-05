<?php

// app/Http/Controllers/Master/DepartemenController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Departemen;
use Illuminate\Http\Request;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemens = Departemen::latest()->get();
        return view('master.departemen.index', compact('departemens'));
    }

    public function create()
    {
        return view('master.departemen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:departemens,name',
        ]);

        Departemen::create($request->only('name'));
        return redirect()->route('departemen.index')->with('success', 'Departemen berhasil ditambahkan');
    }

    public function edit($id)
    {
        $departemen = Departemen::findOrFail($id);
        return view('master.departemen.edit', compact('departemen'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:departemens,name,' . $id,
        ]);

        $departemen = Departemen::findOrFail($id);
        $departemen->update($request->only('name'));
        return redirect()->route('departemen.index')->with('success', 'Departemen berhasil diupdate');
    }

    public function destroy($id)
    {
        Departemen::findOrFail($id)->delete();
        return redirect()->route('departemen.index')->with('success', 'Departemen berhasil dihapus');
    }
}
