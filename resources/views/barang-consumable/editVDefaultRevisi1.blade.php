@extends('layouts.app')
<!-- resources/views/barang-consumable/edit.blade.php -->
@section('content')
<div class="container">
    <h4>Edit Barang Habis Pakai</h4>

    <form action="{{ route('barangConsumable.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Kode Barang *</label>
            <input type="text" name="kode" class="form-control" required value="{{ old('kode', $barang->kode) }}">
        </div>

        <div class="mb-3">
            <label>Nama Barang *</label>
            <input type="text" name="nama" class="form-control" required value="{{ old('nama', $barang->nama) }}">
        </div>

        <div class="mb-3">
            <label>Kategori *</label>
            <select name="kategori_id" class="form-control" required>
                @foreach($kategoris as $item)
                    <option value="{{ $item->id }}" {{ $barang->kategori_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">-</option>
                    @foreach($brands as $item)
                        <option value="{{ $item->id }}" {{ $barang->brand_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control">
                    <option value="">-</option>
                    @foreach($suppliers as $item)
                        <option value="{{ $item->id }}" {{ $barang->supplier_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Stok Saat Ini *</label>
            <input type="number" name="stok" class="form-control" required value="{{ old('stok', $barang->stok) }}">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $barang->harga_beli) }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto Barang</label>
            @if ($barang->foto)
                <div class="mb-2">
                    <img src="{{ asset('storage/foto_barang/' . $barang->foto) }}" alt="Foto Barang" class="img-thumbnail" width="150">
                </div>
            @endif
            <input type="file" name="foto" class="form-control" accept="image/*">
            <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto</small>
        </div>


        <button class="btn btn-primary">Update</button>
        <a href="{{ route('barangConsumable.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
