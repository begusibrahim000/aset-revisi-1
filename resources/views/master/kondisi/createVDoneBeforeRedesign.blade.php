@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Kondisi Barang</h4>
    <form action="{{ route('kondisi.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Kondisi</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('kondisi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
