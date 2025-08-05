@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Brand</h4>
    <form action="{{ route('brand.update', $brand->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Brand</label>
            <input type="text" name="name" class="form-control" value="{{ $brand->name }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('brand.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
