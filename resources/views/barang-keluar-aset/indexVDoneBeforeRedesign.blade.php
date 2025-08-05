@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Barang Keluar (Aset)</h4>

    <a href="{{ route('barangKeluarAset.create') }}" class="btn btn-primary mb-3">+ Catat Peminjaman</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Pengguna</th>
                <th>Departemen</th>
                <th>Status</th>
                <th>Keperluan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') }}</td>
                <td>{{ $item->barang->nama ?? '-' }}</td>
                <td>{{ $item->pengguna }}</td>
                <td>{{ $item->departemen->name ?? '-' }}</td>
                <td>{{ ucfirst($item->status) }}</td>
                <td>{{ $item->keperluan }}</td>
                <td>
                    <form action="{{ route('barangKeluarAset.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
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
