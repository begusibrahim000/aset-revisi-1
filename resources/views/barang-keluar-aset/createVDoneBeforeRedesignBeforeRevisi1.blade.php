@extends('layouts.app')
<!-- resources/views/barang-keluar-aset/create.blade.php -->
@section('content')
<div class="container">
    <h4>Form Peminjaman Barang Tetap</h4>

    @if (session('message'))
        <div class="alert alert-danger">{{ session('message') }}</div>
    @endif


    <form action="{{ route('barangKeluarAset.store') }}" method="POST">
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
            <label>Departemen *</label>
            <select name="departemen_id" class="form-control" required>
                <option value="">- Pilih Departemen -</option>
                @foreach ($departemens as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Pengguna *</label>
            <input type="text" name="pengguna" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal Keluar *</label>
            <input type="date" name="tanggal_keluar" class="form-control" required value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Jam Keluar *</label>
            <input type="time" name="jam_keluar" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Jam Kembali</label>
            <input type="time" name="jam_kembali" class="form-control">
        </div>

        <div class="mb-3">
            <label>Status *</label>
            <select name="status" class="form-control" required>
                <option value="dipinjam">Dipinjam</option>
                <option value="dikembalikan">Dikembalikan</option>
                <option value="hilang">Hilang</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Keperluan</label>
            <input type="text" name="keperluan" class="form-control">
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('barangKeluarAset.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
