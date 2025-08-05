@extends('layouts.app')
<!-- resources/views/barang-tetap/create.blade.php -->
@section('content')
<div class="container">
    <h4>Tambah Barang Tetap</h4>

    <form action="{{ route('barangTetap.store') }}" method="POST" enctype="multipart/form-data">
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

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Kategori *</label>
                <select name="kategori_id" class="form-control" required>
                    <option value="">- pilih -</option>
                    @foreach($kategoris as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
                @error('kategori_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label>Brand</label>
                <select name="brand_id" class="form-control">
                    <option value="">- pilih -</option>
                    @foreach($brands as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Tipe</label>
                <select name="tipe_id" class="form-control">
                    <option value="">- pilih -</option>
                    @foreach($tipes as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label>Supplier</label>
                <select name="supplier_id" class="form-control">
                    <option value="">- pilih -</option>
                    @foreach($suppliers as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Lokasi *</label>
                <select name="lokasi_id" class="form-control" required>
                    <option value="">- pilih -</option>
                    @foreach($lokasis as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
                @error('lokasi_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label>Kondisi *</label>
                <select name="kondisi_id" class="form-control" required>
                    <option value="">- pilih -</option>
                    @foreach($kondisis as $item)
                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                    @endforeach
                </select>
                @error('kondisi_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>
        </div>

        <div class="mb-3">
            <label>Pemilik Aset *</label>
            <select name="pemilik_id" class="form-control" required>
                <option value="">- pilih -</option>
                @foreach($pemiliks as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
            @error('pemilik_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label>Serial Number</label>
                <input type="text" name="serial_number" class="form-control" value="{{ old('serial_number') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Warna</label>
                <input type="text" name="warna" class="form-control" value="{{ old('warna') }}">
            </div>
            <div class="col-md-4 mb-3">
                <label>Tahun Perolehan</label>
                <input type="number" name="tahun_perolehan" class="form-control" value="{{ old('tahun_perolehan') }}">
            </div>
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="{{ old('harga_beli') }}">
        </div>

         <div class="mb-3">
            <label>Status Barang *</label>
            <select name="status" class="form-control" required>
                <option value="">- pilih -</option>
                <option value="ready" {{ old('status') == 'ready' ? 'selected' : '' }}>Ready</option>
                <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                <option value="rusak" {{ old('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                <option value="perawatan" {{ old('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
            </select>
            @error('status') <small class="text-danger">{{ $message }}</small> @enderror
        </div>


        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="form-control">{{ old('deskripsi') }}</textarea>
        </div>

        <div class="mb-3">
            <label>Foto (Opsional)</label>
            <input type="file" name="foto" accept="image/*" class="form-control">
            <small class="text-muted">Maks 2MB, jpg/jpeg/png</small>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('barangTetap.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
