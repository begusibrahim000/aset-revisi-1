<!-- resources/views/barang-tetap/create.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h4>{{ isset($barang) ? 'Edit' : 'Tambah' }} Barang Tetap</h4>
    <form action="{{ isset($barang) ? route('barangTetap.update', $barang->id) : route('barangTetap.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($barang)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label>Kode Barang</label>
                    <input type="text" name="kode" class="form-control" value="{{ old('kode', $barang->kode ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label>Nama Barang</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama', $barang->nama ?? '') }}" required>
                </div>
                <div class="mb-3">
                    <label>Kategori</label>
                    <select name="kategori_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($kategoris as $row)
                            <option value="{{ $row->id }}" {{ (old('kategori_id', $barang->kategori_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Brand</label>
                    <select name="brand_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach ($brands as $row)
                            <option value="{{ $row->id }}" {{ (old('brand_id', $barang->brand_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Tipe</label>
                    <select name="tipe_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach ($tipes as $row)
                            <option value="{{ $row->id }}" {{ (old('tipe_id', $barang->tipe_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Lokasi</label>
                    <select name="lokasi_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($lokasis as $row)
                            <option value="{{ $row->id }}" {{ (old('lokasi_id', $barang->lokasi_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Kondisi</label>
                    <select name="kondisi_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($kondisis as $row)
                            <option value="{{ $row->id }}" {{ (old('kondisi_id', $barang->kondisi_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Pemilik</label>
                    <select name="pemilik_id" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        @foreach ($pemiliks as $row)
                            <option value="{{ $row->id }}" {{ (old('pemilik_id', $barang->pemilik_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label>Supplier</label>
                    <select name="supplier_id" class="form-control">
                        <option value="">-- Pilih --</option>
                        @foreach ($suppliers as $row)
                            <option value="{{ $row->id }}" {{ (old('supplier_id', $barang->supplier_id ?? '') == $row->id) ? 'selected' : '' }}>{{ $row->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label>Serial Number</label>
                    <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $barang->serial_number ?? '') }}">
                </div>
                <div class="mb-3">
                    <label>Warna</label>
                    <input type="text" name="warna" class="form-control" value="{{ old('warna', $barang->warna ?? '') }}">
                </div>
                <div class="mb-3">
                    <label>Tahun Perolehan</label>
                    <input type="number" name="tahun_perolehan" class="form-control" value="{{ old('tahun_perolehan', $barang->tahun_perolehan ?? '') }}">
                </div>
                <div class="mb-3">
                    <label>Harga Beli</label>
                    <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $barang->harga_beli ?? '') }}">
                </div>
                <div class="mb-3">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $barang->deskripsi ?? '') }}</textarea>
                </div>
                <div class="mb-3">
                    <label>Foto Depan</label>
                    @if(isset($barang) && $barang->foto_depan)
                        <img src="{{ asset('storage/foto_barang/' . $barang->foto_depan) }}" width="100" class="mb-2">
                    @endif
                    <input type="file" name="foto_depan" accept="image/*" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Foto Samping</label>
                    @if(isset($barang) && $barang->foto_samping)
                        <img src="{{ asset('storage/foto_barang/' . $barang->foto_samping) }}" width="100" class="mb-2">
                    @endif
                    <input type="file" name="foto_samping" accept="image/*" class="form-control">
                </div>
                <div class="mb-3">
                    <label>Foto Label SN</label>
                    @if(isset($barang) && $barang->foto_label)
                        <img src="{{ asset('storage/foto_barang/' . $barang->foto_label) }}" width="100" class="mb-2">
                    @endif
                    <input type="file" name="foto_label" accept="image/*" class="form-control">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('barangTetap.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
