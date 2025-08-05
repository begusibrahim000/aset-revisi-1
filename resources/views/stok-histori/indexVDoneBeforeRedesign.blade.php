@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Histori Pergerakan Stok</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Waktu</th>
                <th>Barang</th>
                <th>Jenis</th>
                <th>Jumlah</th>
                <th>Sumber</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $h)
            <tr>
                <td>{{ \Carbon\Carbon::parse($h->waktu)->format('d-m-Y H:i') }}</td>
                <td>{{ $h->barang->name }}</td>
                <td>{{ ucfirst($h->jenis) }}</td>
                <td>{{ $h->jumlah }}</td>
                <td>{{ $h->sumber }}</td>
                <td>{{ $h->keterangan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
