@extends('layouts.app')
<!-- resources/views/barang-masuk/create.blade.php -->
@section('content')
<div class="container">
    <h4>Tambah Barang Masuk</h4>

    <form action="{{ route('barangMasuk.store') }}" method="POST">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('message'))
            <div class="alert alert-danger">{{ session('message') }}</div>
        @endif



        <!-- revisi 1 -->
        <div class="mb-3">
            <label>Jenis Barang *</label>
            <select id="jenis_barang" class="form-control">
                <option value="consumable">Barang Habis Pakai</option>
                <option value="tetap">Barang Tetap</option>
            </select>
        </div>

        <div class="mb-3" id="form_barang_consumable">
            <label>Barang Habis Pakai *</label>
            <select name="barang_consumable_id" class="form-control">
                <option value="">- Pilih Barang -</option>
                @foreach ($barangs as $item)
                    <option value="{{ $item->id }}">{{ $item->nama }} (stok: {{ $item->stok }})</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 d-none" id="form_barang_tetap">
            <label>Barang Tetap *</label>
            <select name="barang_tetap_id" class="form-control">
                <option value="">- Pilih Barang -</option>
                @foreach ($barangsTetap as $item)
                    <!-- <option value="{{ $item->id }}">{{ $item->nama }} (stok: {{ $item->stok }})</option> -->
                    <option value="{{ $item->id }}">{{ $item->nama }})</option>
                @endforeach
            </select>
        </div>
        <!-- end revisi 1 -->

        <div class="mb-3">
            <label>Tanggal Masuk *</label>
            <input type="date" name="tanggal_masuk" class="form-control" required value="{{ date('Y-m-d') }}">
        </div>

        <div class="mb-3">
            <label>Jumlah *</label>
            <input type="number" name="jumlah" class="form-control" required min="1" value="1">
        </div>

        <div class="mb-3">
            <label>Harga Satuan</label>
            <input type="number" name="harga_satuan" class="form-control">
        </div>

        <div class="mb-3">
            <label>Supplier</label>
            <select name="supplier_id" class="form-control">
                <option value="">- Pilih Supplier -</option>
                @foreach ($suppliers as $item)
                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('barangMasuk.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>

<!-- revisi 1 - jika jenis barang pilih barang consumable maka input barang consumable muncul dan begitu jgua sebeliknya  -->
<script>
    document.getElementById('jenis_barang').addEventListener('change', function () {
        let jenis = this.value;
        document.getElementById('form_barang_consumable').classList.toggle('d-none', jenis !== 'consumable');
        document.getElementById('form_barang_tetap').classList.toggle('d-none', jenis !== 'tetap');
    });
</script>
@endsection
