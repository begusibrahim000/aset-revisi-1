@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Transaksi Barang Masuk</h4>

    <a href="{{ route('barangMasuk.create') }}" class="btn btn-primary mb-3">+ Barang Masuk</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Supplier</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $item)
            <tr>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y') }}</td>
                <td>
                    {{ $item->barang->nama ?? $item->barangTetap->nama ?? '-' }}
                </td>
                <td>{{ $item->barang->nama ?? '-' }}</td>
                <td>{{ $item->jumlah }}</td>
                <td>{{ $item->supplier->name ?? '-' }}</td>
                <td>{{ $item->keterangan }}</td>
                <td>
                    <form action="{{ route('barangMasuk.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus transaksi ini?')">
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
