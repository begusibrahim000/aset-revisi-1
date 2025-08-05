@extends('layouts.app')
<!-- resources/views/master/tipe/create.blade.php -->
@section('content')
<div class="container">
    <h4>Tambah Tipe Barang</h4>
    <form action="{{ route('tipe.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Tipe</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('tipe.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
