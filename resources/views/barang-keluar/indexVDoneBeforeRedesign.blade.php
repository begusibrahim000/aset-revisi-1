@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Transaksi Barang Keluar</h4>

    <a href="{{ route('barangKeluar.create') }}" class="btn btn-primary mb-3">+ Barang Keluar</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Departemen</th>
                <th>Keperluan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') }}</td>
                <td>{{ $item->barang->nama ?? '-' }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->departemen->name ?? '-' }}</td>
                <td>{{ $item->keperluan }}</td>
                <td>
                    <form action="{{ route('barangKeluar.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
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
