@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('kondisi.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-orange-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Kondisi Baru</h1>
                <p class="text-gray-600 mt-1">Buat kondisi baru untuk sistem inventaris</p>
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
                    <div class="bg-orange-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Informasi Kondisi</p>
                        <p class="text-gray-500 text-sm">Masukkan detail kondisi barang</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 2 menit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Form Header -->
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
                    <div class="flex items-center space-x-3">
                        <div class="bg-orange-600 p-2 rounded-lg">
                            <i class="fas fa-clipboard-check text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Detail Kondisi</h2>
                            <p class="text-gray-600 text-sm">Lengkapi informasi kondisi dengan benar</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form id="kondisiForm" action="{{ route('kondisi.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <!-- Kondisi Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clipboard-check text-orange-600"></i>
                                <span>Nama Kondisi</span>
                                <span class="text-red-500">*</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 ring-2 ring-red-100 @enderror"
                                   placeholder="Masukkan nama kondisi (contoh: Baik, Rusak Ringan, Rusak Berat)"
                                   required>
                            
                            <!-- Character Counter -->
                            <div class="absolute right-3 top-3 text-sm text-gray-400">
                                <span id="charCount">0</span>/50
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
                                <p>Gunakan nama kondisi yang jelas dan mudah dipahami.</p>
                                <p class="mt-1">Contoh: Baik, Rusak Ringan, Rusak Berat, Dalam Perbaikan, dll.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                        <div class="flex items-center space-x-3 mb-3">
                            <i class="fas fa-eye text-gray-600"></i>
                            <h3 class="font-semibold text-gray-700">Preview Kondisi</h3>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 bg-white rounded-lg border">
                            <div id="kondisiAvatar" class="bg-gradient-to-br from-orange-500 to-red-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                ?
                            </div>
                            <div>
                                <p id="kondisiPreview" class="font-semibold text-gray-800">Nama Kondisi</p>
                                <p class="text-gray-500 text-sm">Kondisi ID: #<span id="kondisiId">0001</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-100">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Kondisi</span>
                        </button>
                        
                        <a href="{{ route('kondisi.index') }}"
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
                        <div class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Nama yang Deskriptif</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan nama kondisi yang menggambarkan status barang</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 text-green-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Standarisasi</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan standar kondisi yang konsisten</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-red-100 text-red-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Mudah Dipahami</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan kondisi mudah dipahami semua user</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Kondisi -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-history text-green-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Kondisi Terbaru</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-green-500 to-emerald-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            BA
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Baik</p>
                            <p class="text-gray-500 text-xs">2 jam lalu</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-yellow-500 to-orange-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            RR
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Rusak Ringan</p>
                            <p class="text-gray-500 text-xs">1 hari lalu</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-red-500 to-pink-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            RB
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Rusak Berat</p>
                            <p class="text-gray-500 text-xs">3 hari lalu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-orange-600 to-red-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Kondisi</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Total Kondisi</span>
                        <span class="font-bold text-xl">8</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Kondisi Aktif</span>
                        <span class="font-bold text-xl">7</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Bulan Ini</span>
                        <span class="font-bold text-xl">+2</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Kondisi...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const charCount = document.getElementById('charCount');
        const kondisiPreview = document.getElementById('kondisiPreview');
        const kondisiAvatar = document.getElementById('kondisiAvatar');
        const kondisiId = document.getElementById('kondisiId');
        const submitBtn = document.getElementById('submitBtn');
        const kondisiForm = document.getElementById('kondisiForm');
        const loadingOverlay = document.getElementById('loadingOverlay');

        // Character counter and live preview
        nameInput.addEventListener('input', function() {
            const value = this.value;
            const length = value.length;
            
            // Update character counter
            charCount.textContent = length;
            charCount.className = length > 40 ? 'text-red-500' : length > 30 ? 'text-yellow-500' : 'text-gray-400';
            
            // Update preview
            if (value.trim()) {
                kondisiPreview.textContent = value;
                kondisiAvatar.textContent = value.substring(0, 2).toUpperCase();
                
                // Generate random ID for preview
                const randomId = Math.floor(Math.random() * 9999) + 1;
                kondisiId.textContent = String(randomId).padStart(4, '0');
            } else {
                kondisiPreview.textContent = 'Nama Kondisi';
                kondisiAvatar.textContent = '?';
                kondisiId.textContent = '0001';
            }
            
            // Update submit button state
            updateSubmitButton();
        });

        // Form validation
        function updateSubmitButton() {
            const isValid = nameInput.value.trim().length >= 2;
            
            if (isValid) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('hover:from-orange-700', 'hover:to-red-700');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:from-orange-700', 'hover:to-red-700');
            }
        }

        // Form submission with loading
        kondisiForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!nameInput.value.trim()) {
                showNotification('Nama kondisi tidak boleh kosong!', 'error');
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
            
            if (type === 'error') {
                notification.classList.add('bg-red-100', 'border-l-4', 'border-red-500', 'text-red-700');
                notification.innerHTML = `
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-exclamation-circle"></i>
                        <span>${message}</span>
                    </div>
                `;
            }
            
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
        updateSubmitButton();
        
        // Auto-focus on name input
        nameInput.focus();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                if (!submitBtn.disabled) {
                    kondisiForm.dispatchEvent(new Event('submit'));
                }
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('kondisi.index') }}";
            }
        });

        // Add smooth animations
        document.addEventListener('DOMContentLoaded', function() {
            const elements = document.querySelectorAll('.animate-fade-in');
            elements.forEach((el, index) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    el.style.transition = 'all 0.5s ease';
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                }, index * 100);
            });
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
