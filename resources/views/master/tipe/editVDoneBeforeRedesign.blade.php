@extends('layouts.app')
<!-- resources/views/master/brand/edit.blade.php -->
@section('content')
<div class="container">
    <h4>Edit Tipe Barang</h4>
    <form action="{{ route('tipe.update', $tipe->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Tipe</label>
            <input type="text" name="name" value="{{ $tipe->name }}" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('tipe.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
