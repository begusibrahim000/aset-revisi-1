@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Pemilik Aset</h4>
    <form action="{{ route('pemilikAset.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama Pemilik</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pemilikAset.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
