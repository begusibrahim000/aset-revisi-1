<!-- resources/views/barang-tetap/edit.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Barang Tetap</h4>
    <form action="{{ route('barangTetap.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('barang-tetap.form', [
            'barang' => $barang,
            'kategoris' => $kategoris,
            'brands' => $brands,
            'tipes' => $tipes,
            'lokasis' => $lokasis,
            'kondisis' => $kondisis,
            'pemiliks' => $pemiliks,
            'suppliers' => $suppliers
        ])

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('barangTetap.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection