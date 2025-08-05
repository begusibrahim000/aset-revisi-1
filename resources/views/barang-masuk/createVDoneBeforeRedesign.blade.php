@extends('layouts.app')
<!-- resources/views/barang-masuk/create.blade.php -->
@section('content')
<div class="container">
    <h4>Tambah Barang Masuk</h4>

    <form action="{{ route('barangMasuk.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Barang *</label>
            <select name="barang_consumable_id" class="form-control" required>
                <option value="">- Pilih Barang -</option>
                @foreach ($barangs as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }} (stok: {{ $item->stok }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk *</label>
            <input type="date" name="tanggal_masuk" class="form-control" required value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Jumlah *</label>
            <input type="number" name="jumlah" class="form-control" required min="1" value="1">
        </div>

        <div class="mb-3">
            <label>Harga Satuan</label>
            <input type="number" name="harga_satuan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Supplier</label>
            <select name="supplier_id" class="form-control">
                <option value="">- Pilih Supplier -</option>
                @foreach ($suppliers as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('barangMasuk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
