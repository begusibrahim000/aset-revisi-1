@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Tambah Lokasi Baru</h1>
            <p class="text-gray-600 mt-1">Buat lokasi penyimpanan baru untuk mengorganisir barang dengan lebih baik</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Progress Steps -->
    <div class="mb-8">
        <div class="flex items-center justify-center space-x-4">
            <div class="flex items-center">
                <div id="step1-indicator" class="w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-semibold">
                    1
                </div>
                <span class="ml-2 text-blue-600 font-medium">Informasi Dasar</span>
            </div>
            <div class="w-16 h-1 bg-gray-200 rounded">
                <div id="progress-bar-1" class="h-full bg-blue-600 rounded transition-all duration-500" style="width: 100%"></div>
            </div>
            <div class="flex items-center">
                <div id="step2-indicator" class="w-10 h-10 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center font-semibold">
                    2
                </div>
                <span class="ml-2 text-gray-500 font-medium">Konfigurasi</span>
            </div>
            <div class="w-16 h-1 bg-gray-200 rounded">
                <div id="progress-bar-2" class="h-full bg-blue-600 rounded transition-all duration-500" style="width: 0%"></div>
            </div>
            <div class="flex items-center">
                <div id="step3-indicator" class="w-10 h-10 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center font-semibold">
                    3
                </div>
                <span class="ml-2 text-gray-500 font-medium">Konfirmasi</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <form id="lokasiForm" action="{{ route('lokasi.store') }}" method="POST">
                    @csrf
                    
                    <!-- Step 1: Basic Information -->
                    <div id="step1" class="form-step">
                        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-info-circle text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">Informasi Dasar Lokasi</h3>
                                    <p class="text-gray-600 text-sm">Masukkan informasi dasar untuk lokasi penyimpanan</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Nama Lokasi -->
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-map-marker-alt text-blue-500 mr-2"></i>
                                    Nama Lokasi
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all @error('name') border-red-300 @enderror"
                                           placeholder="Contoh: Gudang A, Rak B-1, Lantai 2"
                                           required>
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                        <i id="name-check" class="fas fa-check text-green-500 hidden"></i>
                                        <i id="name-error" class="fas fa-exclamation-triangle text-red-500 hidden"></i>
                                    </div>
                                </div>
                                @error('name')
                                    <p class="text-red-500 text-sm flex items-center">
                                        <i class="fas fa-exclamation-circle mr-1"></i>
                                        {{ $message }}
                                    </p>
                                @enderror
                                <div class="flex items-center space-x-4 text-xs text-gray-500">
                                    <span id="char-count">0/100 karakter</span>
                                    <span class="flex items-center">
                                        <i class="fas fa-lightbulb mr-1"></i>
                                        Gunakan nama yang mudah diingat dan spesifik
                                    </span>
                                </div>
                            </div>

                            <!-- Kode Lokasi -->
                            <div class="space-y-2">
                                <label for="code" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-barcode text-blue-500 mr-2"></i>
                                    Kode Lokasi
                                    <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="code" 
                                           name="code" 
                                           value="{{ old('code') }}"
                                           class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                           placeholder="Contoh: GDA-001, RB1-A2"
                                           maxlength="20">
                                    <button type="button" 
                                            onclick="generateCode()" 
                                            class="absolute inset-y-0 right-0 px-3 text-blue-600 hover:text-blue-700 font-medium text-sm">
                                        Generate
                                    </button>
                                </div>
                                <p class="text-gray-500 text-xs">Kode unik untuk identifikasi cepat lokasi</p>
                            </div>

                            <!-- Deskripsi -->
                            <div class="space-y-2">
                                <label for="description" class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-align-left text-blue-500 mr-2"></i>
                                    Deskripsi Lokasi
                                    <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                <textarea id="description" 
                                          name="description" 
                                          rows="4"
                                          class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                          placeholder="Jelaskan detail lokasi, akses, atau informasi penting lainnya...">{{ old('description') }}</textarea>
                                <div class="flex justify-between text-xs text-gray-500">
                                    <span>Deskripsi membantu tim memahami lokasi dengan lebih baik</span>
                                    <span id="desc-count">0/500 karakter</span>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end">
                            <button type="button" 
                                    onclick="nextStep(2)" 
                                    id="step1-next"
                                    class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-blue-700 transition-colors flex items-center space-x-2 disabled:opacity-50 disabled:cursor-not-allowed">
                                <span>Lanjutkan</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2: Configuration -->
                    <div id="step2" class="form-step hidden">
                        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-cogs text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">Konfigurasi Lokasi</h3>
                                    <p class="text-gray-600 text-sm">Atur kapasitas dan pengaturan lokasi</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Kapasitas -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="capacity" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-warehouse text-blue-500 mr-2"></i>
                                        Kapasitas Maksimal
                                    </label>
                                    <div class="relative">
                                        <input type="number" 
                                               id="capacity" 
                                               name="capacity" 
                                               value="{{ old('capacity', 100) }}"
                                               min="1"
                                               max="10000"
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 text-sm">
                                            item
                                        </span>
                                    </div>
                                    <p class="text-gray-500 text-xs">Jumlah maksimal barang yang dapat disimpan</p>
                                </div>

                                <div class="space-y-2">
                                    <label for="area" class="block text-sm font-semibold text-gray-700">
                                        <i class="fas fa-expand-arrows-alt text-blue-500 mr-2"></i>
                                        Luas Area
                                        <span class="text-gray-400 text-xs">(Opsional)</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number" 
                                               id="area" 
                                               name="area" 
                                               value="{{ old('area') }}"
                                               step="0.1"
                                               min="0"
                                               class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                        <span class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-500 text-sm">
                                            m²
                                        </span>
                                    </div>
                                    <p class="text-gray-500 text-xs">Luas fisik area penyimpanan</p>
                                </div>
                            </div>

                            <!-- Tipe Lokasi -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-layer-group text-blue-500 mr-2"></i>
                                    Tipe Lokasi
                                </label>
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="type" value="warehouse" class="sr-only peer" checked>
                                        <div class="p-4 border-2 border-gray-200 rounded-xl text-center hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                            <i class="fas fa-warehouse text-2xl text-gray-400 peer-checked:text-blue-500 mb-2"></i>
                                            <p class="text-sm font-medium text-gray-700">Gudang</p>
                                        </div>
                                    </label>
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="type" value="rack" class="sr-only peer">
                                        <div class="p-4 border-2 border-gray-200 rounded-xl text-center hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                            <i class="fas fa-th-large text-2xl text-gray-400 peer-checked:text-blue-500 mb-2"></i>
                                            <p class="text-sm font-medium text-gray-700">Rak</p>
                                        </div>
                                    </label>
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="type" value="room" class="sr-only peer">
                                        <div class="p-4 border-2 border-gray-200 rounded-xl text-center hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                            <i class="fas fa-door-open text-2xl text-gray-400 peer-checked:text-blue-500 mb-2"></i>
                                            <p class="text-sm font-medium text-gray-700">Ruangan</p>
                                        </div>
                                    </label>
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="type" value="zone" class="sr-only peer">
                                        <div class="p-4 border-2 border-gray-200 rounded-xl text-center hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 transition-all">
                                            <i class="fas fa-map-marked-alt text-2xl text-gray-400 peer-checked:text-blue-500 mb-2"></i>
                                            <p class="text-sm font-medium text-gray-700">Zona</p>
                                        </div>
                                    </label>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="space-y-2">
                                <label class="block text-sm font-semibold text-gray-700">
                                    <i class="fas fa-toggle-on text-blue-500 mr-2"></i>
                                    Status Lokasi
                                </label>
                                <div class="flex items-center space-x-6">
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="status" value="active" class="sr-only peer" checked>
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full peer-checked:border-green-500 peer-checked:bg-green-500 flex items-center justify-center">
                                            <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100"></div>
                                        </div>
                                        <span class="ml-2 text-gray-700 font-medium">Aktif</span>
                                        <span class="ml-2 text-green-600 text-sm">Siap digunakan</span>
                                    </label>
                                    <label class="flex items-center cursor-pointer">
                                        <input type="radio" name="status" value="maintenance" class="sr-only peer">
                                        <div class="w-5 h-5 border-2 border-gray-300 rounded-full peer-checked:border-yellow-500 peer-checked:bg-yellow-500 flex items-center justify-center">
                                            <div class="w-2 h-2 bg-white rounded-full opacity-0 peer-checked:opacity-100"></div>
                                        </div>
                                        <span class="ml-2 text-gray-700 font-medium">Maintenance</span>
                                        <span class="ml-2 text-yellow-600 text-sm">Dalam perbaikan</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-between">
                            <button type="button" 
                                    onclick="prevStep(1)" 
                                    class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors flex items-center space-x-2">
                                <i class="fas fa-arrow-left"></i>
                                <span>Kembali</span>
                            </button>
                            <button type="button" 
                                    onclick="nextStep(3)" 
                                    class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-blue-700 transition-colors flex items-center space-x-2">
                                <span>Lanjutkan</span>
                                <i class="fas fa-arrow-right"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3: Confirmation -->
                    <div id="step3" class="form-step hidden">
                        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
                            <div class="flex items-center space-x-3">
                                <div class="bg-blue-100 p-2 rounded-lg">
                                    <i class="fas fa-check-circle text-blue-600"></i>
                                </div>
                                <div>
                                    <h3 class="text-lg font-bold text-gray-800">Konfirmasi Data</h3>
                                    <p class="text-gray-600 text-sm">Periksa kembali informasi lokasi sebelum menyimpan</p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6">
                            <div id="confirmation-content" class="space-y-4">
                                <!-- Content will be populated by JavaScript -->
                            </div>
                        </div>

                        <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-between">
                            <button type="button" 
                                    onclick="prevStep(2)" 
                                    class="bg-gray-100 text-gray-700 px-6 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors flex items-center space-x-2">
                                <i class="fas fa-arrow-left"></i>
                                <span>Kembali</span>
                            </button>
                            <button type="submit" 
                                    id="submitBtn"
                                    class="bg-green-600 text-white px-8 py-2.5 rounded-xl font-medium hover:bg-green-700 transition-colors flex items-center space-x-2">
                                <i class="fas fa-save"></i>
                                <span>Simpan Lokasi</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1">
            <!-- Live Preview -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                <div class="p-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-white">
                    <div class="flex items-center space-x-2">
                        <div class="bg-blue-100 p-1.5 rounded-lg">
                            <i class="fas fa-eye text-blue-600"></i>
                        </div>
                        <h4 class="font-semibold text-gray-800">Live Preview</h4>
                    </div>
                </div>
                <div class="p-4">
                    <div class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center">
                        <div id="preview-avatar" class="bg-gradient-to-br from-blue-500 to-teal-600 w-16 h-16 rounded-xl flex items-center justify-center text-white font-bold text-xl mx-auto mb-3">
                            ?
                        </div>
                        <h5 id="preview-name" class="font-bold text-gray-800 mb-1">Nama Lokasi</h5>
                        <p id="preview-code" class="text-gray-500 text-sm mb-2">Kode belum diisi</p>
                        <div class="flex items-center justify-center space-x-4 text-xs text-gray-500">
                            <span id="preview-capacity">
                                <i class="fas fa-warehouse mr-1"></i>
                                100 item
                            </span>
                            <span id="preview-type">
                                <i class="fas fa-layer-group mr-1"></i>
                                Gudang
                            </span>
                        </div>
                        <div class="mt-3">
                            <span id="preview-status" class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">
                                <i class="fas fa-check-circle mr-1"></i>
                                Aktif
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips -->
            <div class="bg-gradient-to-br from-blue-50 to-teal-50 rounded-2xl p-6 border border-blue-100">
                <div class="flex items-center space-x-2 mb-4">
                    <div class="bg-blue-100 p-1.5 rounded-lg">
                        <i class="fas fa-lightbulb text-blue-600"></i>
                    </div>
                    <h4 class="font-semibold text-gray-800">Tips Membuat Lokasi</h4>
                </div>
                <div class="space-y-3 text-sm text-gray-600">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check text-blue-500 mt-0.5"></i>
                        <span>Gunakan nama yang deskriptif dan mudah diingat</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check text-blue-500 mt-0.5"></i>
                        <span>Tentukan kapasitas berdasarkan ukuran fisik lokasi</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check text-blue-500 mt-0.5"></i>
                        <span>Pilih tipe lokasi yang sesuai untuk organisasi yang lebih baik</span>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-check text-blue-500 mt-0.5"></i>
                        <span>Tambahkan deskripsi untuk informasi tambahan</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-6">
                <div class="p-4 border-b border-gray-100">
                    <h4 class="font-semibold text-gray-800 flex items-center">
                        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                        Aksi Cepat
                    </h4>
                </div>
                <div class="p-4 space-y-2">
                    <button type="button" 
                            onclick="fillSampleData()" 
                            class="w-full text-left p-3 rounded-lg hover:bg-gray-50 transition-colors flex items-center space-x-3">
                        <i class="fas fa-magic text-purple-500"></i>
                        <span class="text-gray-700">Isi Data Contoh</span>
                    </button>
                    <button type="button" 
                            onclick="resetForm()" 
                            class="w-full text-left p-3 rounded-lg hover:bg-gray-50 transition-colors flex items-center space-x-3">
                        <i class="fas fa-undo text-orange-500"></i>
                        <span class="text-gray-700">Reset Form</span>
                    </button>
                    <a href="{{ route('lokasi.index') }}" 
                       class="w-full text-left p-3 rounded-lg hover:bg-gray-50 transition-colors flex items-center space-x-3">
                        <i class="fas fa-list text-blue-500"></i>
                        <span class="text-gray-700">Lihat Semua Lokasi</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
            <div class="p-6 text-center">
                <div class="bg-green-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-check text-green-600 text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-2">Lokasi Berhasil Dibuat!</h3>
                <p class="text-gray-600 mb-6">Lokasi baru telah ditambahkan ke sistem dan siap digunakan.</p>
                <div class="flex space-x-3">
                    <a href="{{ route('lokasi.index') }}" 
                       class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors text-center">
                        Lihat Semua
                    </a>
                    <a href="{{ route('lokasi.create') }}" 
                       class="flex-1 bg-blue-600 text-white py-2.5 rounded-xl font-medium hover:bg-blue-700 transition-colors text-center">
                        Buat Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentStep = 1;
        
        // Form validation
        function validateStep(step) {
            if (step === 1) {
                const name = document.getElementById('name').value.trim();
                return name.length >= 3;
            }
            return true;
        }

        // Step navigation
        function nextStep(step) {
            if (!validateStep(currentStep)) {
                showNotification('Mohon lengkapi field yang wajib diisi', 'error');
                return;
            }

            // Hide current step
            document.getElementById(`step${currentStep}`).classList.add('hidden');
            
            // Show next step
            document.getElementById(`step${step}`).classList.remove('hidden');
            
            // Update indicators
            updateStepIndicators(step);
            
            // Update progress bars
            updateProgressBars(step);
            
            // Update confirmation if step 3
            if (step === 3) {
                updateConfirmation();
            }
            
            currentStep = step;
        }

        function prevStep(step) {
            // Hide current step
            document.getElementById(`step${currentStep}`).classList.add('hidden');
            
            // Show previous step
            document.getElementById(`step${step}`).classList.remove('hidden');
            
            // Update indicators
            updateStepIndicators(step);
            
            // Update progress bars
            updateProgressBars(step);
            
            currentStep = step;
        }

        function updateStepIndicators(activeStep) {
            for (let i = 1; i <= 3; i++) {
                const indicator = document.getElementById(`step${i}-indicator`);
                if (i <= activeStep) {
                    indicator.className = 'w-10 h-10 bg-blue-600 text-white rounded-full flex items-center justify-center font-semibold';
                } else {
                    indicator.className = 'w-10 h-10 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center font-semibold';
                }
            }
        }

        function updateProgressBars(activeStep) {
            const bar1 = document.getElementById('progress-bar-1');
            const bar2 = document.getElementById('progress-bar-2');
            
            if (activeStep >= 2) {
                bar1.style.width = '100%';
            } else {
                bar1.style.width = '0%';
            }
            
            if (activeStep >= 3) {
                bar2.style.width = '100%';
            } else {
                bar2.style.width = '0%';
            }
        }

        // Live preview updates
        function updatePreview() {
            const name = document.getElementById('name').value || 'Nama Lokasi';
            const code = document.getElementById('code').value || 'Kode belum diisi';
            const capacity = document.getElementById('capacity').value || '100';
            const type = document.querySelector('input[name="type"]:checked')?.value || 'warehouse';
            const status = document.querySelector('input[name="status"]:checked')?.value || 'active';

            // Update preview elements
            document.getElementById('preview-name').textContent = name;
            document.getElementById('preview-code').textContent = code;
            document.getElementById('preview-capacity').innerHTML = `<i class="fas fa-warehouse mr-1"></i>${capacity} item`;
            
            // Update avatar
            const avatar = document.getElementById('preview-avatar');
            avatar.textContent = name.substring(0, 2).toUpperCase();
            
            // Update type
            const typeIcons = {
                warehouse: 'fas fa-warehouse',
                rack: 'fas fa-th-large',
                room: 'fas fa-door-open',
                zone: 'fas fa-map-marked-alt'
            };
            const typeLabels = {
                warehouse: 'Gudang',
                rack: 'Rak',
                room: 'Ruangan',
                zone: 'Zona'
            };
            document.getElementById('preview-type').innerHTML = `<i class="${typeIcons[type]} mr-1"></i>${typeLabels[type]}`;
            
            // Update status
            const statusElement = document.getElementById('preview-status');
            if (status === 'active') {
                statusElement.className = 'bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium';
                statusElement.innerHTML = '<i class="fas fa-check-circle mr-1"></i>Aktif';
            } else {
                statusElement.className = 'bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full text-xs font-medium';
                statusElement.innerHTML = '<i class="fas fa-tools mr-1"></i>Maintenance';
            }
        }

        // Character counters
        function updateCharCount() {
            const nameInput = document.getElementById('name');
            const descInput = document.getElementById('description');
            
            document.getElementById('char-count').textContent = `${nameInput.value.length}/100 karakter`;
            document.getElementById('desc-count').textContent = `${descInput.value.length}/500 karakter`;
        }

        // Generate code
        function generateCode() {
            const name = document.getElementById('name').value;
            if (name) {
                const words = name.split(' ');
                let code = '';
                words.forEach(word => {
                    if (word.length > 0) {
                        code += word.charAt(0).toUpperCase();
                    }
                });
                code += '-' + String(Math.floor(Math.random() * 999) + 1).padStart(3, '0');
                document.getElementById('code').value = code;
                updatePreview();
            } else {
                showNotification('Masukkan nama lokasi terlebih dahulu', 'warning');
            }
        }

        // Fill sample data
        function fillSampleData() {
            document.getElementById('name').value = 'Gudang Utama A';
            document.getElementById('code').value = 'GUA-001';
            document.getElementById('description').value = 'Gudang utama untuk penyimpanan barang elektronik dan peralatan kantor. Dilengkapi dengan sistem keamanan dan kontrol suhu.';
            document.getElementById('capacity').value = '500';
            document.getElementById('area').value = '150.5';
            
            updatePreview();
            updateCharCount();
            showNotification('Data contoh berhasil diisi', 'success');
        }

        // Reset form
        function resetForm() {
            if (confirm('Apakah Anda yakin ingin mereset semua data?')) {
                document.getElementById('lokasiForm').reset();
                currentStep = 1;
                
                // Reset steps
                document.querySelectorAll('.form-step').forEach(step => step.classList.add('hidden'));
                document.getElementById('step1').classList.remove('hidden');
                
                // Reset indicators and progress
                updateStepIndicators(1);
                updateProgressBars(1);
                
                // Reset preview
                updatePreview();
                updateCharCount();
                
                showNotification('Form berhasil direset', 'info');
            }
        }

        // Update confirmation
        function updateConfirmation() {
            const name = document.getElementById('name').value;
            const code = document.getElementById('code').value;
            const description = document.getElementById('description').value;
            const capacity = document.getElementById('capacity').value;
            const area = document.getElementById('area').value;
            const type = document.querySelector('input[name="type"]:checked')?.value;
            const status = document.querySelector('input[name="status"]:checked')?.value;

            const typeLabels = {
                warehouse: 'Gudang',
                rack: 'Rak',
                room: 'Ruangan',
                zone: 'Zona'
            };

            const statusLabels = {
                active: 'Aktif',
                maintenance: 'Maintenance'
            };

            const confirmationHTML = `
                <div class="bg-gray-50 rounded-xl p-4 space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 font-medium">Nama Lokasi</span>
                        <span class="font-semibold text-gray-800">${name}</span>
                    </div>
                    ${code ? `
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 font-medium">Kode Lokasi</span>
                        <span class="font-semibold text-gray-800">${code}</span>
                    </div>
                    ` : ''}
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 font-medium">Tipe</span>
                        <span class="font-semibold text-gray-800">${typeLabels[type]}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 font-medium">Kapasitas</span>
                        <span class="font-semibold text-gray-800">${capacity} item</span>
                    </div>
                    ${area ? `
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 font-medium">Luas Area</span>
                        <span class="font-semibold text-gray-800">${area} m²</span>
                    </div>
                    ` : ''}
                    <div class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-600 font-medium">Status</span>
                        <span class="font-semibold text-gray-800">${statusLabels[status]}</span>
                    </div>
                    ${description ? `
                    <div class="py-2">
                        <span class="text-gray-600 font-medium block mb-2">Deskripsi</span>
                        <p class="text-gray-800 text-sm bg-white p-3 rounded-lg">${description}</p>
                    </div>
                    ` : ''}
                </div>
            `;

            document.getElementById('confirmation-content').innerHTML = confirmationHTML;
        }

        // Form submission
        document.getElementById('lokasiForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            
            // Simulate API call
            setTimeout(() => {
                document.getElementById('successModal').classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Simpan Lokasi';
            }, 2000);
        });

        // Event listeners
        document.getElementById('name').addEventListener('input', function() {
            updatePreview();
            updateCharCount();
            
            // Validation feedback
            const checkIcon = document.getElementById('name-check');
            const errorIcon = document.getElementById('name-error');
            
            if (this.value.length >= 3) {
                checkIcon.classList.remove('hidden');
                errorIcon.classList.add('hidden');
                this.classList.remove('border-red-300');
                this.classList.add('border-green-300');
            } else {
                checkIcon.classList.add('hidden');
                errorIcon.classList.remove('hidden');
                this.classList.add('border-red-300');
                this.classList.remove('border-green-300');
            }
        });

        document.getElementById('code').addEventListener('input', updatePreview);
        document.getElementById('description').addEventListener('input', function() {
            updatePreview();
            updateCharCount();
        });
        document.getElementById('capacity').addEventListener('input', updatePreview);
        document.getElementById('area').addEventListener('input', updatePreview);

        // Radio button listeners
        document.querySelectorAll('input[name="type"]').forEach(radio => {
            radio.addEventListener('change', updatePreview);
        });

        document.querySelectorAll('input[name="status"]').forEach(radio => {
            radio.addEventListener('change', updatePreview);
        });

        // Notification system
        function showNotification(message, type = 'info') {
            const colors = {
                success: 'bg-green-100 border-green-500 text-green-700',
                error: 'bg-red-100 border-red-500 text-red-700',
                warning: 'bg-yellow-100 border-yellow-500 text-yellow-700',
                info: 'bg-blue-100 border-blue-500 text-blue-700'
            };

            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 ${colors[type]} border-l-4 p-4 rounded-r-xl shadow-lg z-50 max-w-sm`;
            notification.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-info-circle mr-2"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-current hover:opacity-70">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            updatePreview();
            updateCharCount();
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                // Close modals or go back
                const modal = document.getElementById('successModal');
                if (!modal.classList.contains('hidden')) {
                    modal.classList.add('hidden');
                }
            }
        });
    </script>

    <style>
        .form-step {
            animation: fadeInUp 0.3s ease-out;
        }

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

        .peer:checked ~ div {
            border-color: rgb(59 130 246);
            background-color: rgb(239 246 255);
        }

        .peer:checked ~ div i {
            color: rgb(59 130 246);
        }

        /* Custom radio buttons */
        input[type="radio"]:checked + div .w-2 {
            opacity: 1;
        }

        /* Smooth transitions */
        * {
            transition: all 0.2s ease;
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
