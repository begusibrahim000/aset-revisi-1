@extends('layouts.app')
<!-- resources/views/barang-tetap/edit.blade.php -->
@section('content')
<div class="container">
    <h4>Edit Barang Tetap</h4>

    <form action="{{ route('barangTetap.update', $barang->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Kode Barang *</label>
            <input type="text" name="kode" class="form-control" required value="{{ old('kode', $barang->kode) }}">
        </div>

        <div class="mb-3">
            <label>Nama Barang *</label>
            <input type="text" name="nama" class="form-control" required value="{{ old('nama', $barang->nama) }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Kategori *</label>
                <select name="kategori_id" class="form-control" required>
                    @foreach($kategoris as $item)
                        <option value="{{ $item->id }}" {{ $barang->kategori_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">-</option>
                    @foreach($brands as $item)
                        <option value="{{ $item->id }}" {{ $barang->brand_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- sama seperti create, isi otomatis menggunakan old() atau default dari model -->

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipe</label>
                <select name="tipe_id" class="form-control">
                    <option value="">-</option>
                    @foreach($tipes as $item)
                        <option value="{{ $item->id }}" {{ $barang->tipe_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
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

        <!-- lokasi, kondisi, pemilik -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Lokasi *</label>
                <select name="lokasi_id" class="form-control" required>
                    @foreach($lokasis as $item)
                        <option value="{{ $item->id }}" {{ $barang->lokasi_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label>Kondisi *</label>
                <select name="kondisi_id" class="form-control" required>
                    @foreach($kondisis as $item)
                        <option value="{{ $item->id }}" {{ $barang->kondisi_id == $item->id ? 'selected' : '' }}>{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 mb-3">
                <label>Pemilik *</label>
                <select name="pemilik_id" class="form-control" required>
                    @foreach($pemiliks as $item)
                        <option value="{{ $item->id }}" {{ $barang->pemilik_id == $item->id ? 'selected' : '' }}>{{ $item->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <!-- sisa input dan upload foto -->
        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Serial Number</label>
                <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number', $barang->serial_number) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Warna</label>
                <input type="text" name="warna" class="form-control" value="{{ old('warna', $barang->warna) }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Tahun Perolehan</label>
                <input type="number" name="tahun_perolehan" class="form-control" value="{{ old('tahun_perolehan', $barang->tahun_perolehan) }}">
            </div>
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli', $barang->harga_beli) }}">
        </div>

        <div class="col-md-4 mb-3">
            <label>Status Barang *</label>
            <select name="status" class="form-control" required>
                <option value="">- pilih -</option>
                <option value="ready" {{ old('status', $barang->status) == 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="dipinjam" {{ old('status', $barang->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="rusak" {{ old('status', $barang->status) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                <option value="perawatan" {{ old('status', $barang->status) == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                <option value="hilang" {{ old('status', $barang->status) == 'hilang' ? 'selected' : '' }}>Hilang</option>
            </select>
            @error('status') <small class="text-danger">{{ $message }}</small> @enderror
        </div>


        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" class="form-control">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Ganti Foto (Opsional)</label>
            <input type="file" name="foto" class="form-control">
            @if($barang->foto)
                <small class="text-muted">Foto saat ini:</small><br>
                <img src="{{ asset('storage/foto_barang/' . $barang->foto) }}" width="100">
            @endif
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('barangTetap.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
