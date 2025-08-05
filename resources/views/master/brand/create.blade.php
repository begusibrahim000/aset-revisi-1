@extends('layouts.app')
<!-- resources/views/master/brand/create.blade.php -->
@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('brand.index') }}" 
               class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-blue-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Brand Baru</h1>
                <p class="text-gray-600 mt-1">Buat brand baru untuk sistem inventaris</p>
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
                    <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Informasi Brand</p>
                        <p class="text-gray-500 text-sm">Masukkan detail brand</p>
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
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-purple-50">
                    <div class="flex items-center space-x-3">
                        <div class="bg-blue-600 p-2 rounded-lg">
                            <i class="fas fa-tag text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Detail Brand</h2>
                            <p class="text-gray-600 text-sm">Lengkapi informasi brand dengan benar</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form id="brandForm" action="{{ route('brand.store') }}" method="POST" class="p-6">
                    @csrf
                    
                    <!-- Brand Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-tag text-blue-600"></i>
                                <span>Nama Brand</span>
                                <span class="text-red-500">*</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Masukkan nama brand (contoh: Apple, Samsung, Dell)"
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
                                <p>Gunakan nama brand yang jelas dan mudah dikenali.</p>
                                <p class="mt-1">Contoh: Apple, Samsung, Microsoft, Canon, dll.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                        <div class="flex items-center space-x-3 mb-3">
                            <i class="fas fa-eye text-gray-600"></i>
                            <h3 class="font-semibold text-gray-700">Preview Brand</h3>
                        </div>
                        
                        <div class="flex items-center space-x-3 p-3 bg-white rounded-lg border">
                            <div id="brandAvatar" class="bg-gradient-to-br from-blue-500 to-purple-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                ?
                            </div>
                            <div>
                                <p id="brandPreview" class="font-semibold text-gray-800">Nama Brand</p>
                                <p class="text-gray-500 text-sm">Brand ID: #<span id="brandId">0001</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-100">
                        <button type="submit" 
                                id="submitBtn"
                                class="group bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Brand</span>
                        </button>
                        
                        <a href="{{ route('brand.index') }}" 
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
                        <div class="bg-blue-100 text-blue-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Nama yang Jelas</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan nama brand resmi yang mudah dikenali</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 text-green-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Hindari Duplikasi</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan brand belum ada dalam sistem</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Konsistensi</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan format penulisan yang konsisten</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Brands -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-history text-green-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Brand Terbaru</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-red-500 to-pink-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            AP
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Apple</p>
                            <p class="text-gray-500 text-xs">2 jam lalu</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-blue-500 to-cyan-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            SA
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Samsung</p>
                            <p class="text-gray-500 text-xs">1 hari lalu</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-green-500 to-emerald-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            DE
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Dell</p>
                            <p class="text-gray-500 text-xs">3 hari lalu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Brand</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-blue-100">Total Brand</span>
                        <span class="font-bold text-xl">24</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-100">Brand Aktif</span>
                        <span class="font-bold text-xl">22</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-100">Bulan Ini</span>
                        <span class="font-bold text-xl">+3</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Brand...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const charCount = document.getElementById('charCount');
        const brandPreview = document.getElementById('brandPreview');
        const brandAvatar = document.getElementById('brandAvatar');
        const brandId = document.getElementById('brandId');
        const submitBtn = document.getElementById('submitBtn');
        const brandForm = document.getElementById('brandForm');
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
                brandPreview.textContent = value;
                brandAvatar.textContent = value.substring(0, 2).toUpperCase();
                
                // Generate random ID for preview
                const randomId = Math.floor(Math.random() * 9999) + 1;
                brandId.textContent = String(randomId).padStart(4, '0');
            } else {
                brandPreview.textContent = 'Nama Brand';
                brandAvatar.textContent = '?';
                brandId.textContent = '0001';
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
                submitBtn.classList.add('hover:from-blue-700', 'hover:to-purple-700');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:from-blue-700', 'hover:to-purple-700');
            }
        }

        // Form submission with loading
        brandForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!nameInput.value.trim()) {
                showNotification('Nama brand tidak boleh kosong!', 'error');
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
                    brandForm.dispatchEvent(new Event('submit'));
                }
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('brand.index') }}";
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
