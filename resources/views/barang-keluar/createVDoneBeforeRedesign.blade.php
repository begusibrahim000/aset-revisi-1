@extends('layouts.app')
<!-- resources/views/barang-keluar/create.blade.php -->
@section('content')
<div class="container">
    <h4>Tambah Barang Keluar</h4>

    <form action="{{ route('barangKeluar.store') }}" method="POST">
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
            <label>Tanggal Keluar *</label>
            <input type="date" name="tanggal_keluar" class="form-control" required value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Jumlah *</label>
            <input type="number" name="jumlah" class="form-control" required min="1" value="1">
        </div>

        <div class="mb-3">
            <label>Departemen *</label>
            <select name="departemen_id" class="form-control" required>
                <option value="">- Pilih Departemen -</option>
                @foreach ($departemens as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Keperluan</label>
            <input type="text" name="keperluan" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('barangKeluar.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
