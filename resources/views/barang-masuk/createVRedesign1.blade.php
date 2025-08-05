@extends('layouts.app')
<!-- resources/views/barang-masuk/create.blade.php -->
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-50">
    <!-- Header Section -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <nav class="flex mb-2" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="{{ route('barangMasuk.index') }}" class="text-gray-500 hover:text-indigo-600 transition-colors">
                                    <i class="fas fa-arrow-down text-sm mr-2"></i>
                                    Barang Masuk
                                </a>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <i class="fas fa-chevron-right text-gray-400 text-xs mx-2"></i>
                                    <span class="text-gray-700 font-medium">Tambah Transaksi</span>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                        Tambah Barang Masuk
                    </h1>
                    <p class="text-gray-600 mt-1">Catat transaksi barang masuk ke inventory</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-plus-circle mr-1"></i>
                        Form Transaksi
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <form action="{{ route('barangMasuk.store') }}" method="POST" id="barangMasukForm">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-6 py-4">
                                <h2 class="text-xl font-semibold text-white flex items-center">
                                    <i class="fas fa-edit mr-3"></i>
                                    Informasi Transaksi
                                </h2>
                            </div>
                            
                            <div class="p-6 space-y-6">
                                <!-- Barang Selection -->
                                <div class="space-y-2">
                                    <label class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-box text-indigo-500 mr-2"></i>
                                        Pilih Barang
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <select name="barang_consumable_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white" required id="barangSelect">
                                        <option value="">-- Pilih Barang --</option>
                                        @foreach ($barangs as $item)
                                            <option value="{{ $item->id }}" data-stok="{{ $item->stok }}" data-nama="{{ $item->nama }}" data-satuan="{{ $item->satuan ?? 'pcs' }}">
                                                {{ $item->nama }} (Stok: {{ $item->stok }} {{ $item->satuan ?? 'pcs' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Date and Quantity Row -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-calendar text-indigo-500 mr-2"></i>
                                            Tanggal Masuk
                                            <span class="text-red-500 ml-1">*</span>
                                        </label>
                                        <input type="date" name="tanggal_masuk" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" required value="{{ date('Y-m-d') }}">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-sort-numeric-up text-indigo-500 mr-2"></i>
                                            Jumlah
                                            <span class="text-red-500 ml-1">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" name="jumlah" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" required min="1" value="1" id="jumlahInput">
                                            <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm" id="satuanText">pcs</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Price and Supplier Row -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-money-bill-wave text-indigo-500 mr-2"></i>
                                            Harga Satuan
                                            <span class="text-gray-400 text-xs ml-1">(Opsional)</span>
                                        </label>
                                        <div class="relative">
                                            <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500">Rp</span>
                                            <input type="number" name="harga_satuan" class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200" id="hargaInput" placeholder="0">
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-truck text-indigo-500 mr-2"></i>
                                            Supplier
                                            <span class="text-gray-400 text-xs ml-1">(Opsional)</span>
                                        </label>
                                        <select name="supplier_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 bg-white">
                                            <option value="">-- Pilih Supplier --</option>
                                            @foreach ($suppliers as $item)
                                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Keterangan -->
                                <div class="space-y-2">
                                    <label class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-sticky-note text-indigo-500 mr-2"></i>
                                        Keterangan
                                        <span class="text-gray-400 text-xs ml-1">(Opsional)</span>
                                    </label>
                                    <textarea name="keterangan" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-all duration-200 resize-none" placeholder="Tambahkan catatan atau keterangan..."></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sidebar Info -->
                    <div class="lg:col-span-1">
                        <div class="sticky top-8 space-y-6">
                            <!-- Barang Info Card -->
                            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden" id="barangInfoCard" style="display: none;">
                                <div class="bg-gradient-to-r from-blue-500 to-indigo-600 px-4 py-3">
                                    <h3 class="text-lg font-semibold text-white flex items-center">
                                        <i class="fas fa-info-circle mr-2"></i>
                                        Info Barang
                                    </h3>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Nama Barang:</span>
                                        <span class="font-semibold text-gray-800" id="namaBarang">-</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Stok Saat Ini:</span>
                                        <span class="font-semibold" id="stokSaatIni">-</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Satuan:</span>
                                        <span class="font-semibold text-gray-800" id="satuanBarang">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Calculation Card -->
                            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden" id="calculationCard" style="display: none;">
                                <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-4 py-3">
                                    <h3 class="text-lg font-semibold text-white flex items-center">
                                        <i class="fas fa-calculator mr-2"></i>
                                        Ringkasan
                                    </h3>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Jumlah Masuk:</span>
                                        <span class="font-semibold text-green-600" id="jumlahMasuk">0 pcs</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Total Harga:</span>
                                        <span class="font-semibold text-gray-800" id="totalHarga">Rp 0</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Stok Setelah:</span>
                                        <span class="font-bold text-blue-600" id="stokSetelah">0 pcs</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6">
                                <div class="space-y-3">
                                    <button type="submit" class="w-full bg-gradient-to-r from-indigo-500 to-purple-600 hover:from-indigo-600 hover:to-purple-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg">
                                        <i class="fas fa-save mr-2"></i>
                                        Simpan Transaksi
                                    </button>
                                    <a href="{{ route('barangMasuk.index') }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition-all duration-200 text-center block">
                                        <i class="fas fa-arrow-left mr-2"></i>
                                        Kembali
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const barangSelect = document.getElementById('barangSelect');
    const jumlahInput = document.getElementById('jumlahInput');
    const hargaInput = document.getElementById('hargaInput');
    const barangInfoCard = document.getElementById('barangInfoCard');
    const calculationCard = document.getElementById('calculationCard');
    
    // Elements for displaying info
    const namaBarang = document.getElementById('namaBarang');
    const stokSaatIni = document.getElementById('stokSaatIni');
    const satuanBarang = document.getElementById('satuanBarang');
    const satuanText = document.getElementById('satuanText');
    const jumlahMasuk = document.getElementById('jumlahMasuk');
    const totalHarga = document.getElementById('totalHarga');
    const stokSetelah = document.getElementById('stokSetelah');

    function updateInfo() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        
        if (selectedOption.value) {
            const nama = selectedOption.dataset.nama;
            const stok = parseInt(selectedOption.dataset.stok);
            const satuan = selectedOption.dataset.satuan || 'pcs';
            const jumlah = parseInt(jumlahInput.value) || 0;
            const harga = parseFloat(hargaInput.value) || 0;
            
            // Show cards
            barangInfoCard.style.display = 'block';
            calculationCard.style.display = 'block';
            
            // Update barang info
            namaBarang.textContent = nama;
            stokSaatIni.innerHTML = `<span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">${stok} ${satuan}</span>`;
            satuanBarang.textContent = satuan;
            satuanText.textContent = satuan;
            
            // Update calculations
            jumlahMasuk.textContent = `${jumlah} ${satuan}`;
            totalHarga.textContent = `Rp ${(jumlah * harga).toLocaleString('id-ID')}`;
            stokSetelah.textContent = `${stok + jumlah} ${satuan}`;
        } else {
            barangInfoCard.style.display = 'none';
            calculationCard.style.display = 'none';
            satuanText.textContent = 'pcs';
        }
    }

    // Event listeners
    barangSelect.addEventListener('change', updateInfo);
    jumlahInput.addEventListener('input', updateInfo);
    hargaInput.addEventListener('input', updateInfo);
});
</script>
@endsection
