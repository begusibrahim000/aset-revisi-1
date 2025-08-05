<!-- resources/views/barang-tetap/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Barang Tetap</h4>
    <form action="{{ route('barangTetap.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Kode Barang</label>
                    <input type="text" name="kode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($kategoris as $row)
                            <option value="{{ $row->id }}">{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Brand</label>
                    <select name="brand_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach ($brands as $row)
                            <option value="{{ $row->id }}">{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Tipe</label>
                    <select name="tipe_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach ($tipes as $row)
                            <option value="{{ $row->id }}">{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Lokasi</label>
                    <select name="lokasi_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($lokasis as $row)
                            <option value="{{ $row->id }}">{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Kondisi</label>
                    <select name="kondisi_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($kondisis as $row)
                            <option value="{{ $row->id }}">{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Pemilik</label>
                    <select name="pemilik_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($pemiliks as $row)
                            <option value="{{ $row->id }}">{{ $row->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach ($suppliers as $row)
                            <option value="{{ $row->id }}">{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Serial Number</label>
                    <input type="text" name="serial_number" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Warna</label>
                    <input type="text" name="warna" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Tahun Perolehan</label>
                    <input type="number" name="tahun_perolehan" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label>Foto Depan</label>
                    <input type="file" name="foto_depan" accept="image/*" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Foto Samping</label>
                    <input type="file" name="foto_samping" accept="image/*" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Foto Label SN</label>
                    <input type="file" name="foto_label" accept="image/*" class="form-control">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('barangTetap.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
