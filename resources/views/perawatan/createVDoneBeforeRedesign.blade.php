@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Data Perawatan</h4>

    <form action="{{ route('perawatan.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Barang *</label>
            <select name="barang_tetap_id" class="form-control" required>
                <option value="">- Pilih Barang -</option>
                @foreach ($barangs as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }} - SN: {{ $item->serial_number }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggal Masuk *</label>
            <input type="date" name="tanggal_masuk" class="form-control" required value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Tanggal Selesai</label>
            <input type="date" name="tanggal_selesai" class="form-control">
        </div>

        <div class="mb-3">
            <label>Deskripsi Kerusakan *</label>
            <textarea name="deskripsi_kerusakan" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="perbaikan">Perbaikan</option>
                <option value="selesai">Selesai</option>
                <option value="batal">Batal</option>
            </select>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('perawatan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
