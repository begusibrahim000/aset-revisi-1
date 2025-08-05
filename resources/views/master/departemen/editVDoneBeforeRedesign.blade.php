@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Departemen</h4>
    <form action="{{ route('departemen.update', $departemen->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Nama Departemen</label>
            <input type="text" name="name" value="{{ $departemen->name }}" class="form-control" required>
            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
