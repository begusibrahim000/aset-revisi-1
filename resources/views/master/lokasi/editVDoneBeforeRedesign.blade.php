@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Lokasi Barang</h4>
    <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Lokasi</label>
            <input type="text" name="name" value="{{ $lokasi->name }}" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
