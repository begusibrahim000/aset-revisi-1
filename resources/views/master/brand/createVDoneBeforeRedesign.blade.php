@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Brand</h4>
    <form action="{{ route('brand.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Brand</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('brand.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
