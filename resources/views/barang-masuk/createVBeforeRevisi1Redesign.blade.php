@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('barangMasuk.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-indigo-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Barang Masuk</h1>
                <p class="text-gray-600 mt-1">Catat transaksi barang masuk ke sistem inventaris</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-indigo-100 p-2 rounded-lg">
                <i class="fas fa-box-open text-indigo-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Progress Indicator -->
    <div class="mb-8">
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-indigo-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Transaksi Barang Masuk</p>
                        <p class="text-gray-500 text-sm">Lengkapi detail barang yang masuk</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 3-5 menit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-3">
            <form id="barangMasukForm" action="{{ route('barangMasuk.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Section 1: Informasi Barang -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-indigo-600 p-2 rounded-lg">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Informasi Barang</h2>
                                <p class="text-gray-600 text-sm">Pilih barang yang akan masuk</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Barang Selection -->
                        <div>
                            <label for="barang_consumable_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-cube text-indigo-600"></i>
                                    <span>Barang</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="barang_consumable_id"
                                    name="barang_consumable_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 @error('barang_consumable_id') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">- Pilih Barang -</option>
                                @foreach ($barangs as $item)
                                    <option value="{{ $item->id }}" data-stok="{{ $item->stok }}" {{ old('barang_consumable_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} (stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_consumable_id')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                            
                            <!-- Stock Info Display -->
                            <div id="stockInfo" class="mt-3 hidden">
                                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-info-circle text-blue-600"></i>
                                        <span class="text-sm font-medium text-blue-800">Stok Saat Ini:</span>
                                        <span id="currentStock" class="text-sm font-bold text-blue-900">0</span>
                                        <span class="text-sm text-blue-700">unit</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal & Jumlah -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="tanggal_masuk" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar text-indigo-600"></i>
                                        <span>Tanggal Masuk</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_masuk"
                                       name="tanggal_masuk"
                                       value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 @error('tanggal_masuk') border-red-300 ring-2 ring-red-100 @enderror"
                                       required>
                                @error('tanggal_masuk')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-sort-numeric-up text-indigo-600"></i>
                                        <span>Jumlah</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <div class="relative">
                                    <input type="number"
                                           id="jumlah"
                                           name="jumlah"
                                           value="{{ old('jumlah', 1) }}"
                                           min="1"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 @error('jumlah') border-red-300 ring-2 ring-red-100 @enderror"
                                           required>
                                    <div class="absolute right-3 top-3 text-gray-500 text-sm">
                                        unit
                                    </div>
                                </div>
                                @error('jumlah')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                                
                                <!-- New Stock Preview -->
                                <div id="newStockPreview" class="mt-2 hidden">
                                    <div class="text-sm text-gray-600">
                                        <span>Stok setelah masuk: </span>
                                        <span id="newStockValue" class="font-semibold text-green-600">0</span>
                                        <span>unit</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Transaksi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-pink-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <i class="fas fa-receipt text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Detail Transaksi</h2>
                                <p class="text-gray-600 text-sm">Informasi tambahan transaksi</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Harga Satuan & Supplier -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="harga_satuan" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-money-bill text-purple-600"></i>
                                        <span>Harga Satuan</span>
                                        <!-- <span class="text-gray-400 text-xs">(Opsional)</span> -->
                                    </div>
                                </label>
                                <div class="relative">
                                    <span class="absolute left-4 top-3.5 text-gray-500">Rp</span>
                                    <input type="number"
                                           id="harga_satuan"
                                           name="harga_satuan"
                                           value="{{ old('harga_satuan') }}"
                                           class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                           placeholder="0">
                                </div>
                                
                                <!-- Total Harga Preview -->
                                <div id="totalHargaPreview" class="mt-2 hidden">
                                    <div class="text-sm text-gray-600">
                                        <span>Total harga: </span>
                                        <span id="totalHargaValue" class="font-semibold text-green-600">Rp 0</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label for="supplier_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-truck text-purple-600"></i>
                                        <span>Supplier</span>
                                        <span class="text-gray-400 text-xs">(Opsional)</span>
                                    </div>
                                </label>
                                <select id="supplier_id"
                                        name="supplier_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                    <option value="">- Pilih Supplier -</option>
                                    @foreach ($suppliers as $item)
                                        <option value="{{ $item->id }}" {{ old('supplier_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-sticky-note text-purple-600"></i>
                                    <span>Keterangan</span>
                                    <span class="text-gray-400 text-xs">(Opsional)</span>
                                </div>
                            </label>
                            <textarea id="keterangan"
                                      name="keterangan"
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 resize-none"
                                      placeholder="Catatan tambahan untuk transaksi ini...">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Transaksi</span>
                        </button>
                        
                        <button type="button"
                                id="resetBtn"
                                class="group bg-yellow-100 text-yellow-700 px-8 py-3 rounded-xl font-semibold hover:bg-yellow-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Form</span>
                        </button>
                        
                        <a href="{{ route('barangMasuk.index') }}"
                           class="group bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-yellow-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips Transaksi</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-indigo-100 text-indigo-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Pilih Barang</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan barang yang dipilih sudah benar</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Cek Jumlah</p>
                            <p class="text-gray-600 text-xs mt-1">Sesuaikan dengan barang yang diterima</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 text-green-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Tanggal Akurat</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan tanggal sesuai penerimaan barang</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Required Fields -->
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-red-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <h3 class="font-bold text-red-800">Field Wajib</h3>
                </div>
                
                <div class="space-y-2 text-sm text-red-700">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Barang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Tanggal Masuk</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Jumlah</span>
                    </div>
                </div>
            </div>

            <!-- Transaction Summary -->
            <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                    <h3 class="font-bold">Ringkasan</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-indigo-100">Barang Dipilih</span>
                        <span id="selectedBarang" class="font-bold">-</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-indigo-100">Jumlah Masuk</span>
                        <span id="jumlahMasuk" class="font-bold">0 unit</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-indigo-100">Estimasi Total</span>
                        <span id="estimasiTotal" class="font-bold">Rp 0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Transaksi...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const form = document.getElementById('barangMasukForm');
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        // Form elements
        const barangSelect = document.getElementById('barang_consumable_id');
        const jumlahInput = document.getElementById('jumlah');
        const hargaInput = document.getElementById('harga_satuan');
        
        // Display elements
        const stockInfo = document.getElementById('stockInfo');
        const currentStock = document.getElementById('currentStock');
        const newStockPreview = document.getElementById('newStockPreview');
        const newStockValue = document.getElementById('newStockValue');
        const totalHargaPreview = document.getElementById('totalHargaPreview');
        const totalHargaValue = document.getElementById('totalHargaValue');
        
        // Sidebar elements
        const selectedBarang = document.getElementById('selectedBarang');
        const jumlahMasuk = document.getElementById('jumlahMasuk');
        const estimasiTotal = document.getElementById('estimasiTotal');

        // Barang selection handler
        barangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const stok = selectedOption.dataset.stok || 0;
                const namaBarang = selectedOption.text.split(' (stok:')[0];
                
                // Show stock info
                currentStock.textContent = stok;
                stockInfo.classList.remove('hidden');
                
                // Update sidebar
                selectedBarang.textContent = namaBarang;
                
                // Update calculations
                updateCalculations();
            } else {
                stockInfo.classList.add('hidden');
                newStockPreview.classList.add('hidden');
                selectedBarang.textContent = '-';
                updateCalculations();
            }
        });

        // Jumlah input handler
        jumlahInput.addEventListener('input', function() {
            updateCalculations();
        });

        // Harga input handler
        hargaInput.addEventListener('input', function() {
            updateCalculations();
        });

        // Update calculations function
        function updateCalculations() {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            const jumlah = parseInt(jumlahInput.value) || 0;
            const harga = parseInt(hargaInput.value) || 0;
            
            if (selectedOption.value && jumlah > 0) {
                const currentStokValue = parseInt(selectedOption.dataset.stok) || 0;
                const newStok = currentStokValue + jumlah;
                
                // Update new stock preview
                newStockValue.textContent = newStok;
                newStockPreview.classList.remove('hidden');
                
                // Update sidebar
                jumlahMasuk.textContent = jumlah + ' unit';
                
                // Update total harga
                if (harga > 0) {
                    const total = jumlah * harga;
                    totalHargaValue.textContent = 'Rp ' + total.toLocaleString('id-ID');
                    totalHargaPreview.classList.remove('hidden');
                    estimasiTotal.textContent = 'Rp ' + total.toLocaleString('id-ID');
                } else {
                    totalHargaPreview.classList.add('hidden');
                    estimasiTotal.textContent = 'Rp 0';
                }
            } else {
                newStockPreview.classList.add('hidden');
                totalHargaPreview.classList.add('hidden');
                jumlahMasuk.textContent = '0 unit';
                estimasiTotal.textContent = 'Rp 0';
            }
        }

        // Form validation
        function validateForm() {
            const requiredFields = ['barang_consumable_id', 'tanggal_masuk', 'jumlah'];
            let isValid = true;
            
            requiredFields.forEach(fieldName => {
                const field = document.getElementById(fieldName);
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                } else {
                    field.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });
            
            return isValid;
        }

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                showNotification('Mohon lengkapi semua field yang wajib diisi!', 'error');
                return;
            }
            
            // Show loading
            loadingOverlay.classList.remove('hidden');
            
            // Submit form
            setTimeout(() => {
                this.submit();
            }, 1000);
        });

        // Reset form
        resetBtn.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang sudah diisi akan hilang.')) {
                form.reset();
                
                // Reset displays
                stockInfo.classList.add('hidden');
                newStockPreview.classList.add('hidden');
                totalHargaPreview.classList.add('hidden');
                selectedBarang.textContent = '-';
                jumlahMasuk.textContent = '0 unit';
                estimasiTotal.textContent = 'Rp 0';
                
                // Remove validation classes
                document.querySelectorAll('.border-red-300').forEach(el => {
                    el.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                });
                
                showNotification('Form berhasil direset', 'success');
            }
        });

        // Real-time validation
        document.querySelectorAll('input[required], select[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                } else {
                    this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });
        });

        // Notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full`;
            
            const colors = {
                error: 'bg-red-100 border-l-4 border-red-500 text-red-700',
                success: 'bg-green-100 border-l-4 border-green-500 text-green-700',
                info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-700'
            };
            
            const icons = {
                error: 'fas fa-exclamation-circle',
                success: 'fas fa-check-circle',
                info: 'fas fa-info-circle'
            };
            
            notification.classList.add(...colors[type].split(' '));
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="${icons[type]}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            // Show notification
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            // Hide notification
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Auto-focus first field
        barangSelect.focus();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                form.dispatchEvent(new Event('submit'));
            }
            
            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('barangMasuk.index') }}";
            }
        });

        // Initialize calculations on page load
        if (barangSelect.value) {
            updateCalculations();
        }
    </script>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
    </style>
@endsection
