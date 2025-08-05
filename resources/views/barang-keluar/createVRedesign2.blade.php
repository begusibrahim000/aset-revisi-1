@extends('layouts.app')

<!-- resources/views/barang-keluar/create.blade.php -->
@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-red-50 to-orange-50">
    <!-- Header Section -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="container mx-auto px-4 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <nav class="flex mb-2" aria-label="Breadcrumb">
                        <ol class="inline-flex items-center space-x-1 md:space-x-3">
                            <li class="inline-flex items-center">
                                <a href="{{ route('barangKeluar.index') }}" class="text-gray-500 hover:text-red-600 transition-colors">
                                    <i class="fas fa-arrow-up text-sm mr-2"></i>
                                    Barang Keluar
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
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">
                        Tambah Barang Keluar
                    </h1>
                    <p class="text-gray-600 mt-1">Catat transaksi barang keluar dari inventory</p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-medium">
                        <i class="fas fa-minus-circle mr-1"></i>
                        Form Transaksi
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <form action="{{ route('barangKeluar.store') }}" method="POST" id="barangKeluarForm">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- Main Form -->
                    <div class="lg:col-span-2">
                        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
                            <div class="bg-gradient-to-r from-red-500 to-orange-600 px-6 py-4">
                                <h2 class="text-xl font-semibold text-white flex items-center">
                                    <i class="fas fa-edit mr-3"></i>
                                    Informasi Transaksi
                                </h2>
                            </div>
                            
                            <div class="p-6 space-y-6">
                                <!-- Barang Selection -->
                                <div class="space-y-2">
                                    <label class="flex items-center text-sm font-semibold text-gray-700">
                                        <i class="fas fa-box text-red-500 mr-2"></i>
                                        Pilih Barang
                                        <span class="text-red-500 ml-1">*</span>
                                    </label>
                                    <select name="barang_consumable_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 bg-white" required id="barangSelect">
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
                                            <i class="fas fa-calendar text-red-500 mr-2"></i>
                                            Tanggal Keluar
                                            <span class="text-red-500 ml-1">*</span>
                                        </label>
                                        <input type="date" name="tanggal_keluar" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200" required value="{{ date('Y-m-d') }}">
                                    </div>
                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-sort-numeric-down text-red-500 mr-2"></i>
                                            Jumlah
                                            <span class="text-red-500 ml-1">*</span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" name="jumlah" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200" required min="1" value="1" id="jumlahInput">
                                            <span class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-500 text-sm" id="satuanText">pcs</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Departemen and Keperluan Row -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-building text-red-500 mr-2"></i>
                                            Departemen
                                            <span class="text-red-500 ml-1">*</span>
                                        </label>
                                        <select name="departemen_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200 bg-white" required>
                                            <option value="">-- Pilih Departemen --</option>
                                            @foreach ($departemens as $item)
                                                <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="space-y-2">
                                        <label class="flex items-center text-sm font-semibold text-gray-700">
                                            <i class="fas fa-clipboard-list text-red-500 mr-2"></i>
                                            Keperluan
                                            <span class="text-gray-400 text-xs ml-1">(Opsional)</span>
                                        </label>
                                        <input type="text" name="keperluan" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-all duration-200" placeholder="Untuk keperluan apa...">
                                    </div>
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
                                <div class="bg-gradient-to-r from-red-500 to-orange-600 px-4 py-3">
                                    <h3 class="text-lg font-semibold text-white flex items-center">
                                        <i class="fas fa-calculator mr-2"></i>
                                        Ringkasan
                                    </h3>
                                </div>
                                <div class="p-4 space-y-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Jumlah Keluar:</span>
                                        <span class="font-semibold text-red-600" id="jumlahKeluar">0 pcs</span>
                                    </div>
                                    <hr class="my-2">
                                    <div class="flex items-center justify-between">
                                        <span class="text-gray-600">Stok Setelah:</span>
                                        <span class="font-bold text-blue-600" id="stokSetelah">0 pcs</span>
                                    </div>
                                    <div id="stockWarning" class="hidden bg-yellow-50 border border-yellow-200 rounded-lg p-3">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                                            <span class="text-yellow-800 text-sm font-medium">Stok akan habis!</span>
                                        </div>
                                    </div>
                                    <div id="stockError" class="hidden bg-red-50 border border-red-200 rounded-lg p-3">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-times-circle text-red-600"></i>
                                            <span class="text-red-800 text-sm font-medium">Stok tidak mencukupi!</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6">
                                <div class="space-y-3">
                                    <button type="submit" class="w-full bg-gradient-to-r from-red-500 to-orange-600 hover:from-red-600 hover:to-orange-700 text-white font-semibold py-3 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 shadow-lg" id="submitBtn">
                                        <i class="fas fa-save mr-2"></i>
                                        Simpan Transaksi
                                    </button>
                                    <a href="{{ route('barangKeluar.index') }}" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-3 px-6 rounded-xl transition-all duration-200 text-center block">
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
    const barangInfoCard = document.getElementById('barangInfoCard');
    const calculationCard = document.getElementById('calculationCard');
    const submitBtn = document.getElementById('submitBtn');
    
    // Elements for displaying info
    const namaBarang = document.getElementById('namaBarang');
    const stokSaatIni = document.getElementById('stokSaatIni');
    const satuanBarang = document.getElementById('satuanBarang');
    const satuanText = document.getElementById('satuanText');
    const jumlahKeluar = document.getElementById('jumlahKeluar');
    const stokSetelah = document.getElementById('stokSetelah');
    const stockWarning = document.getElementById('stockWarning');
    const stockError = document.getElementById('stockError');

    function updateInfo() {
        const selectedOption = barangSelect.options[barangSelect.selectedIndex];
        
        if (selectedOption.value) {
            const nama = selectedOption.dataset.nama;
            const stok = parseInt(selectedOption.dataset.stok);
            const satuan = selectedOption.dataset.satuan || 'pcs';
            const jumlah = parseInt(jumlahInput.value) || 0;
            
            // Show cards
            barangInfoCard.style.display = 'block';
            calculationCard.style.display = 'block';
            
            // Update barang info
            namaBarang.textContent = nama;
            stokSaatIni.innerHTML = `<span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-sm">${stok} ${satuan}</span>`;
            satuanBarang.textContent = satuan;
            satuanText.textContent = satuan;
            
            // Update calculations
            jumlahKeluar.textContent = `${jumlah} ${satuan}`;
            const stokAkhir = stok - jumlah;
            stokSetelah.textContent = `${stokAkhir} ${satuan}`;
            
            // Update max attribute for jumlah input
            jumlahInput.setAttribute('max', stok);
            
            // Show warnings
            stockWarning.classList.add('hidden');
            stockError.classList.add('hidden');
            
            if (stokAkhir < 0) {
                stockError.classList.remove('hidden');
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            } else if (stokAkhir <= 5) {
                stockWarning.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        } else {
            barangInfoCard.style.display = 'none';
            calculationCard.style.display = 'none';
            satuanText.textContent = 'pcs';
            jumlahInput.removeAttribute('max');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }

    // Event listeners
    barangSelect.addEventListener('change', updateInfo);
    jumlahInput.addEventListener('input', updateInfo);
});
</script>
@endsection
