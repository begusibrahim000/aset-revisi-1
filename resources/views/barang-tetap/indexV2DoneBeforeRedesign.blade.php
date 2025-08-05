@extends('layouts.app')
<!-- resources/views/barang-tetap/index.blade.php -->
@section('content')
<div class="container">
    <h4>Data Barang Tetap</h4>
    <a href="{{ route('barangTetap.create') }}" class="btn btn-primary mb-3">+ Tambah Barang</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
                <th>Status</th> {{-- Tambahan kolom status --}}
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama }}</td> {{-- Diperbaiki dari name -> nama --}}
                <td>{{ $item->kategori->name }}</td>
                <td>{{ $item->lokasi->name }}</td>
                <td>{{ $item->kondisi->name }}</td>
                <td>
                    <span class="badge bg-{{ $item->status == 'ready' ? 'success' : ($item->status == 'dipinjam' ? 'warning' : ($item->status == 'rusak' ? 'danger' : 'secondary')) }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td>
                    <a href="{{ route('barangTetap.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('barangTetap.destroy', $item->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus data?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
