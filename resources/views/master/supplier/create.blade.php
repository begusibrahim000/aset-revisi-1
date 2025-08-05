@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('supplier.index') }}" 
               class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-green-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Supplier Baru</h1>
                <p class="text-gray-600 mt-1">Daftarkan supplier baru untuk sistem pengadaan</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i class="fas fa-plus-circle text-green-600 text-xl"></i>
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
                    <div class="bg-green-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Informasi Supplier</p>
                        <p class="text-gray-500 text-sm">Lengkapi data supplier dengan detail</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 3-5 menit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Form Header -->
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-green-50 to-emerald-50">
                    <div class="flex items-center space-x-3">
                        <div class="bg-green-600 p-2 rounded-lg">
                            <i class="fas fa-truck text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Detail Supplier</h2>
                            <p class="text-gray-600 text-sm">Masukkan informasi supplier dengan lengkap dan akurat</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form id="supplierForm" action="{{ route('supplier.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <!-- Supplier Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-building text-green-600"></i>
                                <span>Nama Supplier</span>
                                <span class="text-red-500">*</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Masukkan nama perusahaan supplier (contoh: PT. Teknologi Maju)"
                                   required>
                            
                            <!-- Character Counter -->
                            <div class="absolute right-3 top-3 text-sm text-gray-400">
                                <span id="nameCharCount">0</span>/100
                            </div>
                        </div>
                        
                        @error('name')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Help Text -->
                        <div class="mt-2 flex items-start space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <div>
                                <p>Gunakan nama resmi perusahaan atau toko supplier.</p>
                                <p class="mt-1">Contoh: PT. Teknologi Maju, CV. Sumber Rejeki, Toko Elektronik Jaya</p>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Field -->
                    <div class="mb-6">
                        <label for="contact" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-phone text-blue-600"></i>
                                <span>Nomor Kontak</span>
                                <span class="text-gray-400 text-xs">(Opsional)</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="text" 
                                   id="contact" 
                                   name="contact" 
                                   value="{{ old('contact') }}"
                                   class="w-full px-4 py-3 pl-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('contact') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Contoh: 021-1234567 atau 08123456789">
                            
                            <!-- Phone Icon -->
                            <div class="absolute left-3 top-3 text-blue-600">
                                <i class="fas fa-phone text-lg"></i>
                            </div>
                            
                            <!-- Format Indicator -->
                            <div id="contactFormat" class="absolute right-3 top-3 text-sm hidden">
                                <span class="text-green-500"><i class="fas fa-check"></i></span>
                            </div>
                        </div>
                        
                        @error('contact')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Help Text -->
                        <div class="mt-2 flex items-start space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <div>
                                <p>Masukkan nomor telepon atau handphone yang bisa dihubungi.</p>
                                <p class="mt-1">Format: 021-1234567 (telepon) atau 08123456789 (handphone)</p>
                            </div>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-envelope text-purple-600"></i>
                                <span>Email</span>
                                <span class="text-gray-400 text-xs">(Opsional)</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email') }}"
                                   class="w-full px-4 py-3 pl-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 @error('email') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Contoh: supplier@perusahaan.com">
                            
                            <!-- Email Icon -->
                            <div class="absolute left-3 top-3 text-purple-600">
                                <i class="fas fa-envelope text-lg"></i>
                            </div>
                            
                            <!-- Validation Indicator -->
                            <div id="emailValidation" class="absolute right-3 top-3 text-sm hidden">
                                <span class="text-green-500"><i class="fas fa-check"></i></span>
                            </div>
                        </div>
                        
                        @error('email')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Help Text -->
                        <div class="mt-2 flex items-start space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <div>
                                <p>Email untuk komunikasi resmi dan pengiriman dokumen.</p>
                                <p class="mt-1">Pastikan email aktif dan dapat menerima pesan.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Address Field -->
                    <div class="mb-6">
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-map-marker-alt text-orange-600"></i>
                                <span>Alamat Lengkap</span>
                                <span class="text-gray-400 text-xs">(Opsional)</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <textarea id="address" 
                                      name="address" 
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('address') border-red-300 ring-2 ring-red-100 @enderror" 
                                      placeholder="Masukkan alamat lengkap supplier termasuk kode pos&#10;Contoh:&#10;Jl. Sudirman No. 123, Blok A&#10;Kelurahan Senayan, Kecamatan Kebayoran Baru&#10;Jakarta Selatan 12190">{{ old('address') }}</textarea>
                            
                            <!-- Character Counter -->
                            <div class="absolute right-3 bottom-3 text-sm text-gray-400">
                                <span id="addressCharCount">0</span>/500
                            </div>
                        </div>
                        
                        @error('address')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Help Text -->
                        <div class="mt-2 flex items-start space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <div>
                                <p>Alamat lengkap untuk pengiriman barang dan kunjungan.</p>
                                <p class="mt-1">Sertakan nama jalan, nomor, kelurahan, kecamatan, kota, dan kode pos.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                        <div class="flex items-center space-x-3 mb-3">
                            <i class="fas fa-eye text-gray-600"></i>
                            <h3 class="font-semibold text-gray-700">Preview Supplier</h3>
                        </div>
                        
                        <div class="bg-white p-4 rounded-lg border">
                            <div class="flex items-start space-x-4">
                                <div id="supplierAvatar" class="bg-gradient-to-br from-green-500 to-emerald-600 w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-xl flex-shrink-0">
                                    ?
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-3">
                                        <p id="supplierPreviewName" class="font-bold text-lg text-gray-800">Nama Supplier</p>
                                        <p class="text-gray-500 text-sm">Supplier ID: #<span id="supplierId">0001</span></p>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-phone text-blue-600"></i>
                                            <span id="supplierPreviewContact" class="text-gray-600">Belum diisi</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-envelope text-purple-600"></i>
                                            <span id="supplierPreviewEmail" class="text-gray-600">Belum diisi</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 flex items-start space-x-2 text-sm">
                                        <i class="fas fa-map-marker-alt text-orange-600 mt-0.5"></i>
                                        <span id="supplierPreviewAddress" class="text-gray-600">Alamat belum diisi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-100">
                        <button type="submit" 
                                id="submitBtn"
                                class="group bg-gradient-to-r from-green-600 to-emerald-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-green-700 hover:to-emerald-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Supplier</span>
                        </button>
                        
                        <button type="button" 
                                id="resetBtn"
                                class="group bg-blue-100 text-blue-700 px-8 py-3 rounded-xl font-semibold hover:bg-blue-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Form</span>
                        </button>
                        
                        <a href="{{ route('supplier.index') }}" 
                           class="group bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Form Progress -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-tasks text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Progress Form</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-gray-600">Kelengkapan Data</span>
                        <span id="progressPercentage" class="text-sm font-semibold text-blue-600">0%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div id="progressBar" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                    </div>
                    
                    <div class="space-y-2 mt-4">
                        <div id="checkName" class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-circle text-xs"></i>
                            <span>Nama Supplier</span>
                        </div>
                        <div id="checkContact" class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-circle text-xs"></i>
                            <span>Nomor Kontak</span>
                        </div>
                        <div id="checkEmail" class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-circle text-xs"></i>
                            <span>Email</span>
                        </div>
                        <div id="checkAddress" class="flex items-center space-x-2 text-sm text-gray-400">
                            <i class="fas fa-circle text-xs"></i>
                            <span>Alamat</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-yellow-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips & Panduan</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 text-green-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Data Lengkap</p>
                            <p class="text-gray-600 text-xs mt-1">Isi semua field untuk informasi supplier yang komprehensif</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 text-blue-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Verifikasi Kontak</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan nomor telepon dan email dapat dihubungi</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Alamat Detail</p>
                            <p class="text-gray-600 text-xs mt-1">Sertakan alamat lengkap untuk memudahkan pengiriman</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            4
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Nama Resmi</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan nama resmi perusahaan sesuai dokumen</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Suppliers -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-history text-green-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Supplier Terbaru</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-blue-500 to-cyan-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            PT
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">PT. Teknologi Maju</p>
                            <p class="text-gray-500 text-xs">2 jam lalu</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-green-500 to-emerald-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            CV
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">CV. Sumber Rejeki</p>
                            <p class="text-gray-500 text-xs">1 hari lalu</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            TO
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Toko Elektronik Jaya</p>
                            <p class="text-gray-500 text-xs">3 hari lalu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-green-600 to-emerald-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Supplier</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Total Supplier</span>
                        <span class="font-bold text-xl">47</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Aktif</span>
                        <span class="font-bold text-xl">45</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Bulan Ini</span>
                        <span class="font-bold text-xl">+8</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Supplier...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const contactInput = document.getElementById('contact');
        const emailInput = document.getElementById('email');
        const addressInput = document.getElementById('address');
        
        const nameCharCount = document.getElementById('nameCharCount');
        const addressCharCount = document.getElementById('addressCharCount');
        
        const supplierAvatar = document.getElementById('supplierAvatar');
        const supplierPreviewName = document.getElementById('supplierPreviewName');
        const supplierPreviewContact = document.getElementById('supplierPreviewContact');
        const supplierPreviewEmail = document.getElementById('supplierPreviewEmail');
        const supplierPreviewAddress = document.getElementById('supplierPreviewAddress');
        const supplierId = document.getElementById('supplierId');
        
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const supplierForm = document.getElementById('supplierForm');
        const loadingOverlay = document.getElementById('loadingOverlay');

        // Character counters
        nameInput.addEventListener('input', function() {
            const length = this.value.length;
            nameCharCount.textContent = length;
            nameCharCount.className = length > 80 ? 'text-red-500' : length > 60 ? 'text-yellow-500' : 'text-gray-400';
            updatePreview();
            updateProgress();
        });

        addressInput.addEventListener('input', function() {
            const length = this.value.length;
            addressCharCount.textContent = length;
            addressCharCount.className = length > 400 ? 'text-red-500' : length > 300 ? 'text-yellow-500' : 'text-gray-400';
            updatePreview();
            updateProgress();
        });

        // Contact validation
        contactInput.addEventListener('input', function() {
            const value = this.value;
            const contactFormat = document.getElementById('contactFormat');
            
            // Simple phone validation
            const phoneRegex = /^(\+62|62|0)[\d\-\s]{8,15}$/;
            if (value && phoneRegex.test(value.replace(/\s/g, ''))) {
                contactFormat.classList.remove('hidden');
                contactFormat.innerHTML = '<span class="text-green-500"><i class="fas fa-check"></i></span>';
            } else if (value) {
                contactFormat.classList.remove('hidden');
                contactFormat.innerHTML = '<span class="text-red-500"><i class="fas fa-times"></i></span>';
            } else {
                contactFormat.classList.add('hidden');
            }
            
            updatePreview();
            updateProgress();
        });

        // Email validation
        emailInput.addEventListener('input', function() {
            const value = this.value;
            const emailValidation = document.getElementById('emailValidation');
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (value && emailRegex.test(value)) {
                emailValidation.classList.remove('hidden');
                emailValidation.innerHTML = '<span class="text-green-500"><i class="fas fa-check"></i></span>';
            } else if (value) {
                emailValidation.classList.remove('hidden');
                emailValidation.innerHTML = '<span class="text-red-500"><i class="fas fa-times"></i></span>';
            } else {
                emailValidation.classList.add('hidden');
            }
            
            updatePreview();
            updateProgress();
        });

        // Update preview
        function updatePreview() {
            const name = nameInput.value.trim();
            const contact = contactInput.value.trim();
            const email = emailInput.value.trim();
            const address = addressInput.value.trim();
            
            // Update avatar and name
            if (name) {
                supplierAvatar.textContent = name.substring(0, 2).toUpperCase();
                supplierPreviewName.textContent = name;
                
                // Generate random ID for preview
                const randomId = Math.floor(Math.random() * 9999) + 1;
                supplierId.textContent = String(randomId).padStart(4, '0');
            } else {
                supplierAvatar.textContent = '?';
                supplierPreviewName.textContent = 'Nama Supplier';
                supplierId.textContent = '0001';
            }
            
            // Update contact
            supplierPreviewContact.textContent = contact || 'Belum diisi';
            
            // Update email
            supplierPreviewEmail.textContent = email || 'Belum diisi';
            
            // Update address
            supplierPreviewAddress.textContent = address || 'Alamat belum diisi';
        }

        // Update progress
        function updateProgress() {
            const fields = [
                { element: nameInput, check: 'checkName', required: true },
                { element: contactInput, check: 'checkContact', required: false },
                { element: emailInput, check: 'checkEmail', required: false },
                { element: addressInput, check: 'checkAddress', required: false }
            ];
            
            let filledFields = 0;
            let totalFields = fields.length;
            
            fields.forEach(field => {
                const checkElement = document.getElementById(field.check);
                const isFilled = field.element.value.trim().length > 0;
                
                if (isFilled) {
                    filledFields++;
                    checkElement.classList.remove('text-gray-400');
                    checkElement.classList.add('text-green-600');
                    checkElement.querySelector('i').className = 'fas fa-check-circle text-xs';
                } else {
                    checkElement.classList.remove('text-green-600');
                    checkElement.classList.add('text-gray-400');
                    checkElement.querySelector('i').className = 'fas fa-circle text-xs';
                }
            });
            
            const percentage = Math.round((filledFields / totalFields) * 100);
            document.getElementById('progressPercentage').textContent = percentage + '%';
            document.getElementById('progressBar').style.width = percentage + '%';
            
            // Update submit button
            const isValid = nameInput.value.trim().length >= 2;
            submitBtn.disabled = !isValid;
            
            if (isValid) {
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Reset form
        resetBtn.addEventListener('click', function() {
            supplierForm.reset();
            updatePreview();
            updateProgress();
            
            // Hide validation indicators
            document.getElementById('contactFormat').classList.add('hidden');
            document.getElementById('emailValidation').classList.add('hidden');
            
            // Reset character counters
            nameCharCount.textContent = '0';
            addressCharCount.textContent = '0';
            nameCharCount.className = 'text-gray-400';
            addressCharCount.className = 'text-gray-400';
        });

        // Form submission
        supplierForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!nameInput.value.trim()) {
                showNotification('Nama supplier tidak boleh kosong!', 'error');
                return;
            }
            
            // Show loading
            loadingOverlay.classList.remove('hidden');
            
            // Simulate processing time (remove in production)
            setTimeout(() => {
                this.submit();
            }, 1000);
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

        // Initialize
        updatePreview();
        updateProgress();
        nameInput.focus();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                if (!submitBtn.disabled) {
                    supplierForm.dispatchEvent(new Event('submit'));
                }
            }
            
            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('supplier.index') }}";
            }
        });

        // Auto-save draft
        let autoSaveTimer;
        function autoSaveDraft() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                const formData = {
                    name: nameInput.value,
                    contact: contactInput.value,
                    email: emailInput.value,
                    address: addressInput.value
                };
                localStorage.setItem('supplier_create_draft', JSON.stringify(formData));
            }, 1000);
        }

        // Add auto-save to all inputs
        [nameInput, contactInput, emailInput, addressInput].forEach(input => {
            input.addEventListener('input', autoSaveDraft);
        });

        // Load draft on page load
        const savedDraft = localStorage.getItem('supplier_create_draft');
        if (savedDraft) {
            const draftData = JSON.parse(savedDraft);
            nameInput.value = draftData.name || '';
            contactInput.value = draftData.contact || '';
            emailInput.value = draftData.email || '';
            addressInput.value = draftData.address || '';
            
            // Trigger updates
            nameInput.dispatchEvent(new Event('input'));
            contactInput.dispatchEvent(new Event('input'));
            emailInput.dispatchEvent(new Event('input'));
            addressInput.dispatchEvent(new Event('input'));
        }

        // Clear draft on successful submit
        supplierForm.addEventListener('submit', function() {
            localStorage.removeItem('supplier_create_draft');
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
    </style>
@endsection
