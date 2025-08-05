@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('perawatan.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-teal-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Data Perawatan</h1>
                <p class="text-gray-600 mt-1">Catat perawatan dan perbaikan barang tetap</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-teal-100 p-2 rounded-lg">
                <i class="fas fa-tools text-teal-600 text-xl"></i>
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
                    <div class="bg-teal-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Data Perawatan Barang</p>
                        <p class="text-gray-500 text-sm">Lengkapi informasi perawatan dan kerusakan</p>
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
            <form id="perawatanForm" action="{{ route('perawatan.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Section 1: Informasi Barang -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-cyan-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-teal-600 p-2 rounded-lg">
                                <i class="fas fa-cog text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Informasi Barang</h2>
                                <p class="text-gray-600 text-sm">Pilih barang yang akan dirawat</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div>
                            <label for="barang_tetap_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-desktop text-teal-600"></i>
                                    <span>Barang Tetap</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="barang_tetap_id"
                                    name="barang_tetap_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200 @error('barang_tetap_id') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">Pilih Barang Tetap</option>
                                @foreach($barangs as $item)
                                    <option value="{{ $item->id }}" 
                                            data-nama="{{ $item->nama }}"
                                            data-serial="{{ $item->serial_number }}"
                                            data-kategori="{{ $item->kategori->name ?? '-' }}"
                                            data-lokasi="{{ $item->lokasi->name ?? '-' }}"
                                            {{ old('barang_tetap_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} - SN: {{ $item->serial_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_tetap_id')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>

                        <!-- Barang Preview -->
                        <div id="barangPreview" class="mt-4 p-4 bg-gray-50 rounded-xl hidden">
                            <div class="flex items-center space-x-4">
                                <div class="bg-teal-100 p-3 rounded-lg">
                                    <i class="fas fa-desktop text-teal-600 text-xl"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-semibold text-gray-800" id="previewNama">-</h4>
                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mt-2 text-sm text-gray-600">
                                        <div>
                                            <span class="font-medium">Serial:</span>
                                            <span id="previewSerial">-</span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Kategori:</span>
                                            <span id="previewKategori">-</span>
                                        </div>
                                        <div>
                                            <span class="font-medium">Lokasi:</span>
                                            <span id="previewLokasi">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Perawatan -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-cyan-50 to-blue-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-cyan-600 p-2 rounded-lg">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Detail Perawatan</h2>
                                <p class="text-gray-600 text-sm">Jadwal dan timeline perawatan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Masuk -->
                            <div>
                                <label for="tanggal_masuk" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-plus text-cyan-600"></i>
                                        <span>Tanggal Masuk</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_masuk"
                                       name="tanggal_masuk"
                                       value="{{ old('tanggal_masuk', date('Y-m-d')) }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200 @error('tanggal_masuk') border-red-300 ring-2 ring-red-100 @enderror"
                                       required>
                                @error('tanggal_masuk')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <!-- Tanggal Selesai -->
                            <div>
                                <label for="tanggal_selesai" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-check text-cyan-600"></i>
                                        <span>Tanggal Selesai</span>
                                        <span class="text-gray-400 text-xs">(Opsional)</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_selesai"
                                       name="tanggal_selesai"
                                       value="{{ old('tanggal_selesai') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200">
                            </div>
                        </div>

                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-flag text-cyan-600"></i>
                                    <span>Status Perawatan</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="status"
                                    name="status"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200 @error('status') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="perbaikan" {{ old('status', 'perbaikan') == 'perbaikan' ? 'selected' : '' }}>
                                    Perbaikan
                                </option>
                                <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>
                                    Selesai
                                </option>
                                <option value="batal" {{ old('status') == 'batal' ? 'selected' : '' }}>
                                    Batal
                                </option>
                            </select>
                            @error('status')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 3: Deskripsi Kerusakan -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-600 p-2 rounded-lg">
                                <i class="fas fa-exclamation-triangle text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Deskripsi Kerusakan</h2>
                                <p class="text-gray-600 text-sm">Detail masalah dan kerusakan yang ditemukan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div>
                            <label for="deskripsi_kerusakan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-clipboard-list text-orange-600"></i>
                                    <span>Deskripsi Detail</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <textarea id="deskripsi_kerusakan"
                                      name="deskripsi_kerusakan"
                                      rows="6"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200 resize-none @error('deskripsi_kerusakan') border-red-300 ring-2 ring-red-100 @enderror"
                                      placeholder="Jelaskan secara detail kerusakan atau masalah yang ditemukan pada barang ini. Contoh: Layar monitor berkedip-kedip, tidak bisa menyala, suara berisik, dll."
                                      required>{{ old('deskripsi_kerusakan') }}</textarea>
                            @error('deskripsi_kerusakan')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                            
                            <!-- Character Counter -->
                            <div class="mt-2 flex justify-between items-center text-sm text-gray-500">
                                <span>Jelaskan dengan detail untuk memudahkan proses perbaikan</span>
                                <span id="charCount">0 karakter</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-teal-600 to-cyan-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-teal-700 hover:to-cyan-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Data Perawatan</span>
                        </button>
                        
                        <button type="button"
                                id="resetBtn"
                                class="group bg-yellow-100 text-yellow-700 px-8 py-3 rounded-xl font-semibold hover:bg-yellow-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Form</span>
                        </button>
                        
                        <a href="{{ route('perawatan.index') }}"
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
                    <div class="bg-teal-100 p-2 rounded-lg">
                        <i class="fas fa-clipboard-check text-teal-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Ringkasan</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">Barang</p>
                        <p class="font-medium text-gray-800" id="summaryBarang">Belum dipilih</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 mb-1">Tgl Masuk</p>
                            <p class="font-medium text-gray-800" id="summaryTanggalMasuk">{{ date('d/m/Y') }}</p>
                        </div>
                        <div class="p-3 bg-gray-50 rounded-lg">
                            <p class="text-xs text-gray-500 mb-1">Status</p>
                            <p class="font-medium text-gray-800" id="summaryStatus">Perbaikan</p>
                        </div>
                    </div>
                    
                    <div class="p-3 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">Kerusakan</p>
                        <p class="font-medium text-gray-800" id="summaryKerusakan">Belum diisi</p>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-yellow-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips Perawatan</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-teal-100 text-teal-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Detail Kerusakan</p>
                            <p class="text-gray-600 text-xs mt-1">Jelaskan kerusakan sejelas mungkin untuk memudahkan perbaikan</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-cyan-100 text-cyan-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Status Tepat</p>
                            <p class="text-gray-600 text-xs mt-1">Pilih status sesuai kondisi saat ini</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Tanggal Selesai</p>
                            <p class="text-gray-600 text-xs mt-1">Isi tanggal selesai jika perbaikan sudah selesai</p>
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
                        <span>Barang Tetap</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Tanggal Masuk</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Status Perawatan</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Deskripsi Kerusakan</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-teal-600 to-cyan-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Hari Ini</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-teal-100">Perawatan Baru</span>
                        <span class="font-bold text-xl">{{ $todayCount ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-teal-100">Sedang Proses</span>
                        <span class="font-bold text-xl">{{ $processCount ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-teal-100">Selesai</span>
                        <span class="font-bold text-xl">{{ $completedCount ?? 0 }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-teal-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Data Perawatan...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const perawatanForm = document.getElementById('perawatanForm');
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        // Elements for live updates
        const barangSelect = document.getElementById('barang_tetap_id');
        const tanggalMasukInput = document.getElementById('tanggal_masuk');
        const tanggalSelesaiInput = document.getElementById('tanggal_selesai');
        const statusSelect = document.getElementById('status');
        const deskripsiTextarea = document.getElementById('deskripsi_kerusakan');
        const charCount = document.getElementById('charCount');
        
        // Preview elements
        const barangPreview = document.getElementById('barangPreview');
        const previewNama = document.getElementById('previewNama');
        const previewSerial = document.getElementById('previewSerial');
        const previewKategori = document.getElementById('previewKategori');
        const previewLokasi = document.getElementById('previewLokasi');
        
        // Summary elements
        const summaryBarang = document.getElementById('summaryBarang');
        const summaryTanggalMasuk = document.getElementById('summaryTanggalMasuk');
        const summaryStatus = document.getElementById('summaryStatus');
        const summaryKerusakan = document.getElementById('summaryKerusakan');

        // Barang selection handler
        barangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const nama = selectedOption.dataset.nama;
                const serial = selectedOption.dataset.serial;
                const kategori = selectedOption.dataset.kategori;
                const lokasi = selectedOption.dataset.lokasi;
                
                // Show preview
                previewNama.textContent = nama;
                previewSerial.textContent = serial || '-';
                previewKategori.textContent = kategori || '-';
                previewLokasi.textContent = lokasi || '-';
                barangPreview.classList.remove('hidden');
                
                // Update summary
                summaryBarang.textContent = nama;
            } else {
                barangPreview.classList.add('hidden');
                summaryBarang.textContent = 'Belum dipilih';
            }
        });

        // Tanggal masuk handler
        tanggalMasukInput.addEventListener('change', function() {
            if (this.value) {
                const date = new Date(this.value);
                summaryTanggalMasuk.textContent = date.toLocaleDateString('id-ID');
            } else {
                summaryTanggalMasuk.textContent = new Date().toLocaleDateString('id-ID');
            }
        });

        // Status handler
        statusSelect.addEventListener('change', function() {
            const statusText = this.options[this.selectedIndex].text;
            summaryStatus.textContent = statusText;
            
            // Show/hide tanggal selesai based on status
            if (this.value === 'selesai') {
                tanggalSelesaiInput.required = true;
                tanggalSelesaiInput.parentElement.querySelector('span').textContent = '*';
                tanggalSelesaiInput.parentElement.querySelector('.text-gray-400').classList.add('hidden');
            } else {
                tanggalSelesaiInput.required = false;
                tanggalSelesaiInput.parentElement.querySelector('span').textContent = '(Opsional)';
                tanggalSelesaiInput.parentElement.querySelector('.text-gray-400').classList.remove('hidden');
            }
        });

        // Deskripsi handler
        deskripsiTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCount.textContent = `${length} karakter`;
            
            // Update summary
            if (this.value.trim()) {
                const preview = this.value.length > 50 ? this.value.substring(0, 50) + '...' : this.value;
                summaryKerusakan.textContent = preview;
            } else {
                summaryKerusakan.textContent = 'Belum diisi';
            }
        });

        // Form validation
        function validateForm() {
            const requiredFields = ['barang_tetap_id', 'tanggal_masuk', 'status', 'deskripsi_kerusakan'];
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
            
            // Special validation for tanggal_selesai if status is selesai
            if (statusSelect.value === 'selesai' && !tanggalSelesaiInput.value) {
                isValid = false;
                tanggalSelesaiInput.classList.add('border-red-300', 'ring-2', 'ring-red-100');
            } else {
                tanggalSelesaiInput.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
            }
            
            return isValid;
        }

        // Form submission
        perawatanForm.addEventListener('submit', function(e) {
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
                perawatanForm.reset();
                barangPreview.classList.add('hidden');
                
                // Reset summary
                summaryBarang.textContent = 'Belum dipilih';
                summaryTanggalMasuk.textContent = new Date().toLocaleDateString('id-ID');
                summaryStatus.textContent = 'Perbaikan';
                summaryKerusakan.textContent = 'Belum diisi';
                charCount.textContent = '0 karakter';
                
                // Remove validation classes
                document.querySelectorAll('.border-red-300').forEach(el => {
                    el.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                });
                
                showNotification('Form berhasil direset', 'success');
            }
        });

        // Real-time validation
        document.querySelectorAll('input[required], select[required], textarea[required]').forEach(field => {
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
                perawatanForm.dispatchEvent(new Event('submit'));
            }
            
            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('perawatan.index') }}";
            }
        });

        // Initialize character count
        deskripsiTextarea.dispatchEvent(new Event('input'));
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
