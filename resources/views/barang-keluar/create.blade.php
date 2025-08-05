@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('barangKeluar.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-red-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Barang Keluar</h1>
                <p class="text-gray-600 mt-1">Catat pengeluaran barang consumable dari inventaris</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-red-100 p-2 rounded-lg">
                <i class="fas fa-sign-out-alt text-red-600 text-xl"></i>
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
                    <div class="bg-red-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Transaksi Barang Keluar</p>
                        <p class="text-gray-500 text-sm">Lengkapi detail pengeluaran barang</p>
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
            <form id="barangKeluarForm" action="{{ route('barangKeluar.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Section 1: Informasi Barang -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-pink-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-red-600 p-2 rounded-lg">
                                <i class="fas fa-box text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Informasi Barang</h2>
                                <p class="text-gray-600 text-sm">Pilih barang yang akan dikeluarkan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Barang -->
                        <div>
                            <label for="barang_consumable_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-cube text-red-600"></i>
                                    <span>Barang Consumable</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="barang_consumable_id"
                                    name="barang_consumable_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200 @error('barang_consumable_id') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">Pilih Barang Consumable</option>
                                @foreach($barangs as $item)
                                    <option value="{{ $item->id }}" 
                                            data-stok="{{ $item->stok }}"
                                            data-nama="{{ $item->nama }}"
                                            {{ old('barang_consumable_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_consumable_id')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                            
                            <!-- Stock Info -->
                            <div id="stockInfo" class="mt-3 hidden">
                                <div class="bg-gray-50 rounded-lg p-4">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div>
                                            <p class="text-sm text-gray-600">Stok Saat Ini</p>
                                            <p id="currentStock" class="text-lg font-bold text-gray-800">0</p>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">Stok Setelah Keluar</p>
                                            <p id="afterStock" class="text-lg font-bold text-gray-800">0</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Transaksi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-600 p-2 rounded-lg">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Detail Transaksi</h2>
                                <p class="text-gray-600 text-sm">Informasi waktu dan jumlah</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Keluar -->
                            <div>
                                <label for="tanggal_keluar" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar text-orange-600"></i>
                                        <span>Tanggal Keluar</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_keluar"
                                       name="tanggal_keluar"
                                       value="{{ old('tanggal_keluar', date('Y-m-d')) }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200 @error('tanggal_keluar') border-red-300 ring-2 ring-red-100 @enderror"
                                       required>
                                @error('tanggal_keluar')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <!-- Jumlah -->
                            <div>
                                <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-sort-numeric-up text-orange-600"></i>
                                        <span>Jumlah Keluar</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="number"
                                       id="jumlah"
                                       name="jumlah"
                                       value="{{ old('jumlah', 1) }}"
                                       min="1"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200 @error('jumlah') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Masukkan jumlah"
                                       required>
                                @error('jumlah')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Tujuan & Keperluan -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-red-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <i class="fas fa-building text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Tujuan & Keperluan</h2>
                                <p class="text-gray-600 text-sm">Departemen dan alasan penggunaan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Departemen -->
                        <div>
                            <label for="departemen_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-users text-purple-600"></i>
                                    <span>Departemen Tujuan</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="departemen_id"
                                    name="departemen_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200 @error('departemen_id') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">Pilih Departemen Tujuan</option>
                                @foreach($departemens as $item)
                                    <option value="{{ $item->id }}" {{ old('departemen_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('departemen_id')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                        
                        <!-- Keperluan -->
                        <div>
                            <label for="keperluan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-clipboard-list text-purple-600"></i>
                                    <span>Keperluan/Keterangan</span>
                                </div>
                            </label>
                            <input type="text"
                                   id="keperluan"
                                   name="keperluan"
                                   value="{{ old('keperluan') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Contoh: Kebutuhan operasional, maintenance, dll">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-red-600 to-pink-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-red-700 hover:to-pink-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Transaksi</span>
                        </button>
                        
                        <button type="button"
                                id="resetBtn"
                                class="group bg-yellow-100 text-yellow-700 px-8 py-3 rounded-xl font-semibold hover:bg-yellow-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Form</span>
                        </button>
                        
                        <a href="{{ route('barangKeluar.index') }}"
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
            <!-- Live Summary -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-red-100 p-2 rounded-lg">
                        <i class="fas fa-receipt text-red-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Ringkasan Transaksi</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-sm text-gray-600">Barang</p>
                        <p id="summaryBarang" class="font-medium text-gray-800">Belum dipilih</p>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-sm text-gray-600">Jumlah Keluar</p>
                        <p id="summaryJumlah" class="font-medium text-red-600">0</p>
                    </div>
                    <div class="border-b border-gray-100 pb-3">
                        <p class="text-sm text-gray-600">Departemen</p>
                        <p id="summaryDepartemen" class="font-medium text-gray-800">Belum dipilih</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Tanggal</p>
                        <p id="summaryTanggal" class="font-medium text-gray-800">{{ date('d-m-Y') }}</p>
                    </div>
                </div>
            </div>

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
                        <div class="bg-red-100 text-red-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Cek Stok</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan stok mencukupi sebelum input</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Departemen Tepat</p>
                            <p class="text-gray-600 text-xs mt-1">Pilih departemen tujuan dengan benar</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Keterangan Jelas</p>
                            <p class="text-gray-600 text-xs mt-1">Isi keperluan untuk tracking yang baik</p>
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
                        <span>Barang Consumable</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Tanggal Keluar</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Jumlah</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Departemen Tujuan</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-red-600 to-pink-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-line text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Hari Ini</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-red-100">Barang Keluar</span>
                        <span class="font-bold text-xl">{{ $todayOut ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-red-100">Total Departemen</span>
                        <span class="font-bold text-xl">{{ $departemens->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-red-100">Barang Tersedia</span>
                        <span class="font-bold text-xl">{{ $barangs->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-red-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Transaksi...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const barangKeluarForm = document.getElementById('barangKeluarForm');
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        // Form elements
        const barangSelect = document.getElementById('barang_consumable_id');
        const jumlahInput = document.getElementById('jumlah');
        const departemenSelect = document.getElementById('departemen_id');
        const tanggalInput = document.getElementById('tanggal_keluar');
        
        // Stock info elements
        const stockInfo = document.getElementById('stockInfo');
        const currentStock = document.getElementById('currentStock');
        const afterStock = document.getElementById('afterStock');
        
        // Summary elements
        const summaryBarang = document.getElementById('summaryBarang');
        const summaryJumlah = document.getElementById('summaryJumlah');
        const summaryDepartemen = document.getElementById('summaryDepartemen');
        const summaryTanggal = document.getElementById('summaryTanggal');
        
        // Update stock info when barang changes
        barangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const stok = parseInt(selectedOption.dataset.stok);
                const nama = selectedOption.dataset.nama;
                
                stockInfo.classList.remove('hidden');
                currentStock.textContent = stok;
                summaryBarang.textContent = nama;
                
                updateAfterStock();
            } else {
                stockInfo.classList.add('hidden');
                summaryBarang.textContent = 'Belum dipilih';
            }
        });
        
        // Update after stock when jumlah changes
        jumlahInput.addEventListener('input', function() {
            updateAfterStock();
            summaryJumlah.textContent = this.value || '0';
        });
        
        // Update summary when departemen changes
        departemenSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            summaryDepartemen.textContent = selectedOption.text || 'Belum dipilih';
        });
        
        // Update summary when tanggal changes
        tanggalInput.addEventListener('change', function() {
            const date = new Date(this.value);
            summaryTanggal.textContent = date.toLocaleDateString('id-ID');
        });
        
        function updateAfterStock() {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            if (selectedOption.value) {
                const stok = parseInt(selectedOption.dataset.stok);
                const jumlah = parseInt(jumlahInput.value) || 0;
                const after = stok - jumlah;
                
                afterStock.textContent = after;
                afterStock.className = `text-lg font-bold ${after < 0 ? 'text-red-600' : after < 10 ? 'text-yellow-600' : 'text-green-600'}`;
                
                // Validate stock
                if (after < 0) {
                    jumlahInput.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                    showNotification('Jumlah melebihi stok yang tersedia!', 'error');
                } else {
                    jumlahInput.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            }
        }
        
        // Form validation
        function validateForm() {
            const requiredFields = ['barang_consumable_id', 'tanggal_keluar', 'jumlah', 'departemen_id'];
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
            
            // Check stock validation
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            if (selectedOption.value) {
                const stok = parseInt(selectedOption.dataset.stok);
                const jumlah = parseInt(jumlahInput.value) || 0;
                if (jumlah > stok) {
                    isValid = false;
                    jumlahInput.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                }
            }
            
            return isValid;
        }
        
        // Form submission
        barangKeluarForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                showNotification('Mohon lengkapi semua field yang wajib diisi dan periksa stok!', 'error');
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
                barangKeluarForm.reset();
                stockInfo.classList.add('hidden');
                
                // Reset summary
                summaryBarang.textContent = 'Belum dipilih';
                summaryJumlah.textContent = '0';
                summaryDepartemen.textContent = 'Belum dipilih';
                summaryTanggal.textContent = new Date().toLocaleDateString('id-ID');
                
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
        document.getElementById('barang_consumable_id').focus();
        
        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                barangKeluarForm.dispatchEvent(new Event('submit'));
            }
            
            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('barangKeluar.index') }}";
            }
        });
        
        // Initialize summary with current date
        summaryTanggal.textContent = new Date().toLocaleDateString('id-ID');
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
