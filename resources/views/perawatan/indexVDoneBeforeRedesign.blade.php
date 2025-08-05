@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Data Perawatan Barang Tetap</h4>

    <a href="{{ route('perawatan.create') }}" class="btn btn-primary mb-3">+ Tambah Perawatan</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Barang</th>
                <th>Tgl Masuk</th>
                <th>Tgl Selesai</th>
                <th>Status</th>
                <th>Kerusakan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{ $item->barang->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y') }}</td>
                <td>{{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') : '-' }}</td>
                <td>{{ ucfirst($item->status) }}</td>
                <td>{{ $item->deskripsi_kerusakan }}</td>
                <td>
                    <form action="{{ route('perawatan.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
