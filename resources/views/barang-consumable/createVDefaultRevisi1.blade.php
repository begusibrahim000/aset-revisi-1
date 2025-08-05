@extends('layouts.app')
<!-- resources/views/barang-consumable/create.blade.php -->
@section('content')
<div class="container">
    <h4>Tambah Barang Habis Pakai</h4>

    <form action="{{ route('barangConsumable.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Kode Barang *</label>
            <input type="text" name="kode" class="form-control" required value="{{ old('kode') }}">
            @error('kode') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Nama Barang *</label>
            <input type="text" name="nama" class="form-control" required value="{{ old('nama') }}">
            @error('nama') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Kategori *</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">- Pilih -</option>
                @foreach($kategoris as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
            @error('kategori_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">- Pilih -</option>
                    @foreach($brands as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control">
                    <option value="">- Pilih -</option>
                    @foreach($suppliers as $item)
                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label>Stok Awal *</label>
            <input type="number" name="stok" class="form-control" required value="{{ old('stok', 0) }}">
            @error('stok') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli') }}">
        </div>

        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto Barang</label>
            <input type="file" name="foto" class="form-control" accept="image/*">
        </div>


        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('barangConsumable.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
