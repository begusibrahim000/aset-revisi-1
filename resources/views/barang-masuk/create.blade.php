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
                <p class="text-gray-600 mt-1">Buat transaksi penerimaan barang baru untuk sistem inventaris</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-indigo-100 p-2 rounded-lg">
                <i class="fas fa-arrow-down text-indigo-600 text-xl"></i>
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
                        <p class="text-gray-500 text-sm">Lengkapi detail penerimaan barang</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 2-3 menit</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    @if ($errors->any())
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-start space-x-3">
                <div class="bg-red-100 p-2 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-red-800 mb-2">Terdapat kesalahan pada form:</p>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-red-700 text-sm flex items-center space-x-2">
                                <i class="fas fa-dot-circle text-xs"></i>
                                <span>{{ $error }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    @if (session('message'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="bg-red-100 p-2 rounded-lg">
                    <i class="fas fa-exclamation-circle text-red-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-800">Peringatan!</p>
                    <p class="text-red-700 text-sm">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-3">
            <form id="barangMasukForm" action="{{ route('barangMasuk.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Section 1: Jenis & Pilihan Barang -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-indigo-600 p-2 rounded-lg">
                                <i class="fas fa-boxes text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Pilihan Barang</h2>
                                <p class="text-gray-600 text-sm">Tentukan jenis dan barang yang akan diterima</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Jenis Barang -->
                        <div>
                            <label for="jenis_barang" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-layer-group text-indigo-600"></i>
                                    <span>Jenis Barang</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="jenis_barang" 
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                <option value="consumable">Barang Habis Pakai</option>
                                <option value="tetap">Barang Tetap</option>
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Pilih jenis barang yang akan diterima</span>
                            </div>
                        </div>

                        <!-- Form Barang Consumable -->
                        <div id="form_barang_consumable" class="transition-all duration-300">
                            <label for="barang_consumable_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-cube text-green-600"></i>
                                    <span>Barang Habis Pakai</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select name="barang_consumable_id" 
                                    id="barang_consumable_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                <option value="">- Pilih Barang Habis Pakai -</option>
                                @foreach ($barangs as $item)
                                    <option value="{{ $item->id }}" data-stok="{{ $item->stok }}">
                                        {{ $item->nama }} (Stok: {{ $item->stok }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Pilih barang consumable yang akan ditambah stoknya</span>
                            </div>
                        </div>

                        <!-- Form Barang Tetap -->
                        <div id="form_barang_tetap" class="d-none transition-all duration-300">
                            <label for="barang_tetap_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-desktop text-blue-600"></i>
                                    <span>Barang Tetap</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select name="barang_tetap_id" 
                                    id="barang_tetap_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                <option value="">- Pilih Barang Tetap -</option>
                                @foreach ($barangsTetap as $item)
                                    <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                @endforeach
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Pilih barang tetap yang akan diterima</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Transaksi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-cyan-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-600 p-2 rounded-lg">
                                <i class="fas fa-clipboard-list text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Detail Transaksi</h2>
                                <p class="text-gray-600 text-sm">Informasi penerimaan barang</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Masuk -->
                            <div>
                                <label for="tanggal_masuk" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-alt text-blue-600"></i>
                                        <span>Tanggal Masuk</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_masuk"
                                       name="tanggal_masuk"
                                       value="{{ date('Y-m-d') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                       required>
                                <div class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Tanggal penerimaan barang</span>
                                </div>
                            </div>
                            
                            <!-- Jumlah -->
                            <div>
                                <label for="jumlah" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-sort-numeric-up text-blue-600"></i>
                                        <span>Jumlah</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <div class="relative">
                                    <input type="number"
                                           id="jumlah"
                                           name="jumlah"
                                           value="1"
                                           min="1"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                           required>
                                    <div class="absolute right-3 top-3.5 text-gray-500 text-sm">
                                        unit
                                    </div>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Jumlah barang yang diterima</span>
                                </div>
                            </div>
                        </div>

                        <!-- Harga Satuan -->
                        <div>
                            <label for="harga_satuan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-money-bill text-blue-600"></i>
                                    <span>Harga Satuan</span>
                                </div>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-gray-500">Rp</span>
                                <input type="number"
                                       id="harga_satuan"
                                       name="harga_satuan"
                                       min="0"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                       placeholder="0">
                            </div>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Harga per unit barang (opsional)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Supplier & Keterangan -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-pink-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <i class="fas fa-truck text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Supplier & Keterangan</h2>
                                <p class="text-gray-600 text-sm">Informasi tambahan transaksi</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Supplier -->
                        <div>
                            <label for="supplier_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-building text-purple-600"></i>
                                    <span>Supplier</span>
                                </div>
                            </label>
                            <select name="supplier_id" 
                                    id="supplier_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                <option value="">- Pilih Supplier -</option>
                                @foreach ($suppliers as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Pilih supplier penyedia barang (opsional)</span>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div>
                            <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-sticky-note text-purple-600"></i>
                                    <span>Keterangan</span>
                                </div>
                            </label>
                            <textarea id="keterangan"
                                      name="keterangan"
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 resize-none"
                                      placeholder="Catatan tambahan tentang penerimaan barang ini..."></textarea>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Catatan atau keterangan tambahan (opsional)</span>
                            </div>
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
                            <span>Simpan</span>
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
            <!-- Current Selection Info -->
            <div id="selectionInfo" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-indigo-100 p-2 rounded-lg">
                        <i class="fas fa-info-circle text-indigo-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Informasi Pilihan</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Jenis Barang</span>
                        <span id="jenisBarangText" class="font-semibold text-gray-800">Barang Habis Pakai</span>
                    </div>
                    <div id="stokInfo" class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Stok Saat Ini</span>
                        <span id="stokText" class="font-semibold text-gray-800">-</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 text-sm">Total Harga</span>
                        <span id="totalHarga" class="font-semibold text-gray-800">Rp 0</span>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-yellow-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips Pengisian</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-indigo-100 text-indigo-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Pilih Jenis Barang</p>
                            <p class="text-gray-600 text-xs mt-1">Tentukan apakah barang habis pakai atau barang tetap</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 text-blue-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Periksa Stok</p>
                            <p class="text-gray-600 text-xs mt-1">Lihat stok saat ini sebelum menambah barang</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Isi Detail</p>
                            <p class="text-gray-600 text-xs mt-1">Lengkapi tanggal, jumlah, dan informasi lainnya</p>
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
                        <span>Jenis Barang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Pilihan Barang</span>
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

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Sistem</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-indigo-100">Barang Consumable</span>
                        <span class="font-bold text-xl">{{ count($barangs) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-indigo-100">Barang Tetap</span>
                        <span class="font-bold text-xl">{{ count($barangsTetap) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-indigo-100">Supplier</span>
                        <span class="font-bold text-xl">{{ count($suppliers) }}</span>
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
        // Original functionality - jenis barang toggle
        document.getElementById('jenis_barang').addEventListener('change', function () {
            let jenis = this.value;
            document.getElementById('form_barang_consumable').classList.toggle('d-none', jenis !== 'consumable');
            document.getElementById('form_barang_tetap').classList.toggle('d-none', jenis !== 'tetap');
            
            // Update sidebar info
            updateJenisBarangText(jenis);
            updateStokInfo();
            calculateTotal();
        });

        // Update jenis barang text in sidebar
        function updateJenisBarangText(jenis) {
            const jenisText = document.getElementById('jenisBarangText');
            if (jenis === 'consumable') {
                jenisText.textContent = 'Barang Habis Pakai';
            } else {
                jenisText.textContent = 'Barang Tetap';
            }
        }

        // Update stok info when barang consumable is selected
        document.getElementById('barang_consumable_id').addEventListener('change', function() {
            updateStokInfo();
            calculateTotal();
        });

        function updateStokInfo() {
            const jenisBarang = document.getElementById('jenis_barang').value;
            const stokText = document.getElementById('stokText');
            const stokInfo = document.getElementById('stokInfo');
            
            if (jenisBarang === 'consumable') {
                const selectedOption = document.getElementById('barang_consumable_id').selectedOptions[0];
                if (selectedOption && selectedOption.value) {
                    const stok = selectedOption.dataset.stok;
                    stokText.textContent = stok + ' unit';
                    
                    // Add color coding for stock levels
                    if (parseInt(stok) <= 0) {
                        stokText.className = 'font-semibold text-red-600';
                    } else if (parseInt(stok) <= 10) {
                        stokText.className = 'font-semibold text-yellow-600';
                    } else {
                        stokText.className = 'font-semibold text-green-600';
                    }
                } else {
                    stokText.textContent = '-';
                    stokText.className = 'font-semibold text-gray-800';
                }
                stokInfo.style.display = 'flex';
            } else {
                stokInfo.style.display = 'none';
            }
        }

        // Calculate total price
        function calculateTotal() {
            const jumlah = parseInt(document.getElementById('jumlah').value) || 0;
            const hargaSatuan = parseInt(document.getElementById('harga_satuan').value) || 0;
            const total = jumlah * hargaSatuan;
            
            document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        // Add event listeners for calculation
        document.getElementById('jumlah').addEventListener('input', calculateTotal);
        document.getElementById('harga_satuan').addEventListener('input', calculateTotal);

        // Form validation
        function validateForm() {
            const jenisBarang = document.getElementById('jenis_barang').value;
            let barangSelected = false;
            
            if (jenisBarang === 'consumable') {
                barangSelected = document.getElementById('barang_consumable_id').value !== '';
            } else {
                barangSelected = document.getElementById('barang_tetap_id').value !== '';
            }
            
            const tanggalMasuk = document.getElementById('tanggal_masuk').value;
            const jumlah = document.getElementById('jumlah').value;
            
            return barangSelected && tanggalMasuk && jumlah && parseInt(jumlah) > 0;
        }

        // Form submission
        document.getElementById('barangMasukForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                showNotification('Mohon lengkapi semua field yang wajib diisi!', 'error');
                return;
            }
            
            // Show loading
            document.getElementById('loadingOverlay').classList.remove('hidden');
            
            // Submit form
            setTimeout(() => {
                this.submit();
            }, 1000);
        });

        // Reset form
        document.getElementById('resetBtn').addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang sudah diisi akan hilang.')) {
                document.getElementById('barangMasukForm').reset();
                
                // Reset to default state
                document.getElementById('jenis_barang').value = 'consumable';
                document.getElementById('form_barang_consumable').classList.remove('d-none');
                document.getElementById('form_barang_tetap').classList.add('d-none');
                
                // Update sidebar
                updateJenisBarangText('consumable');
                updateStokInfo();
                calculateTotal();
                
                showNotification('Form berhasil direset', 'success');
            }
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
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Input validation
        document.getElementById('jumlah').addEventListener('input', function() {
            if (parseInt(this.value) < 1) {
                this.value = 1;
            }
        });

        document.getElementById('harga_satuan').addEventListener('input', function() {
            if (parseInt(this.value) < 0) {
                this.value = 0;
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateJenisBarangText('consumable');
            updateStokInfo();
            calculateTotal();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                document.getElementById('barangMasukForm').dispatchEvent(new Event('submit'));
            }
            
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                document.getElementById('resetBtn').click();
            }
            
            if (e.key === 'Escape') {
                window.location.href = "{{ route('barangMasuk.index') }}";
            }
        });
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

        /* Smooth transitions for form sections */
        #form_barang_consumable, #form_barang_tetap {
            transition: all 0.3s ease-in-out;
        }

        .d-none {
            display: none !important;
        }
    </style>
@endsection
