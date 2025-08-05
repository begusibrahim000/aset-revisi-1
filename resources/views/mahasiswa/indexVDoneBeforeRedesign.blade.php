@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Data Mahasiswa</h4>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $mhs)
            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ ucfirst($mhs->status) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Belum ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
