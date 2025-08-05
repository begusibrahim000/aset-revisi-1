<?php

// app/Http/Controllers/Master/BrandController.php
namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::latest()->get();
        return view('master.brand.index', compact('brands'));
    }

    public function create()
    {
        return view('master.brand.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:brands,name',
        ]);
        Brand::create($request->only('name'));
        return redirect()->route('brand.index')->with('success', 'Brand berhasil ditambahkan');
    }

    public function edit($id)
    {
        $brand = Brand::findOrFail($id);
        return view('master.brand.edit', compact('brand'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:brands,name,' . $id,
        ]);
        $brand = Brand::findOrFail($id);
        $brand->update($request->only('name'));
        return redirect()->route('brand.index')->with('success', 'Brand berhasil diupdate');
    }

    public function destroy($id)
    {
        Brand::findOrFail($id)->delete();
        return redirect()->route('brand.index')->with('success', 'Brand berhasil dihapus');
    }
}
