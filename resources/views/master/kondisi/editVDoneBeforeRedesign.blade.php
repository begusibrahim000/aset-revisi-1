@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Kondisi Barang</h4>
    <form action="{{ route('kondisi.update', $kondisi->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Kondisi</label>
            <input type="text" name="name" value="{{ $kondisi->name }}" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('kondisi.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
