@extends('layouts.app')
<!-- resources/views/barang-consumable/index.blade.php -->
@section('content')
<div class="container">
    <h4>Data Barang Habis Pakai</h4>

    <a href="{{ route('barangConsumable.create') }}" class="btn btn-primary mb-3">+ Tambah Barang</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Foto</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Supplier</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>
                    @if ($item->foto)
                        <img src="{{ asset('storage/foto_barang/' . $item->foto) }}" width="50" height="50" class="rounded" alt="Foto">
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->name }}</td>
                <td>{{ $item->kategori->name ?? '-' }}</td>
                <td>{{ $item->stok }}</td>
                <td>{{ $item->supplier->name ?? '-' }}</td>
                <td>
                    <a href="{{ route('barangConsumable.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('barangConsumable.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus barang ini?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
