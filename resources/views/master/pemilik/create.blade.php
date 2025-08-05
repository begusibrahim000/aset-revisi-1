@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('pemilikAset.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-emerald-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Pemilik Aset Baru</h1>
                <p class="text-gray-600 mt-1">Buat pemilik aset baru untuk sistem inventaris</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-emerald-100 p-2 rounded-lg">
                <i class="fas fa-plus-circle text-emerald-600 text-xl"></i>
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
                    <div class="bg-emerald-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Informasi Pemilik Aset</p>
                        <p class="text-gray-500 text-sm">Masukkan detail pemilik aset</p>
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
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-teal-50">
                    <div class="flex items-center space-x-3">
                        <div class="bg-emerald-600 p-2 rounded-lg">
                            <i class="fas fa-user-tie text-white"></i>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-800">Detail Pemilik Aset</h2>
                            <p class="text-gray-600 text-sm">Lengkapi informasi pemilik aset dengan benar</p>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form id="pemilikForm" action="{{ route('pemilikAset.store') }}" method="POST" class="p-6">
                    @csrf

                    <!-- Pemilik Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user-tie text-emerald-600"></i>
                                <span>Nama Pemilik Aset</span>
                                <span class="text-red-500">*</span>
                            </div>
                        </label>

                        <div class="relative">
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 ring-2 ring-red-100 @enderror"
                                   placeholder="Masukkan nama pemilik aset (contoh: PT. ABC, Yayasan XYZ, Pemerintah)"
                                   required>

                            <!-- Character Counter -->
                            <div class="absolute right-3 top-3 text-sm text-gray-400">
                                <span id="charCount">0</span>/100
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
                                <p>Gunakan nama pemilik aset yang jelas dan mudah dikenali.</p>
                                <p class="mt-1">Contoh: PT. Teknologi Maju, Yayasan Pendidikan, Pemerintah Daerah, dll.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Section -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                        <div class="flex items-center space-x-3 mb-3">
                            <i class="fas fa-eye text-gray-600"></i>
                            <h3 class="font-semibold text-gray-700">Preview Pemilik Aset</h3>
                        </div>

                        <div class="flex items-center space-x-3 p-3 bg-white rounded-lg border">
                            <div id="pemilikAvatar" class="bg-gradient-to-br from-emerald-500 to-teal-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                ?
                            </div>
                            <div>
                                <p id="pemilikPreview" class="font-semibold text-gray-800">Nama Pemilik Aset</p>
                                <p class="text-gray-500 text-sm">Pemilik ID: #<span id="pemilikId">0001</span></p>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-100">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-emerald-600 to-teal-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-emerald-700 hover:to-teal-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Pemilik Aset</span>
                        </button>

                        <a href="{{ route('pemilikAset.index') }}"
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
                        <div class="bg-emerald-100 text-emerald-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Nama yang Jelas</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan nama pemilik resmi yang mudah dikenali</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-teal-100 text-teal-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Hindari Duplikasi</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan pemilik belum ada dalam sistem</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 text-blue-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Format Konsisten</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan format penulisan yang konsisten</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Pemilik -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i class="fas fa-history text-green-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Pemilik Terbaru</h3>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            PT
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">PT. Teknologi Maju</p>
                            <p class="text-gray-500 text-xs">2 jam lalu</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-blue-500 to-cyan-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            YA
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Yayasan ABC</p>
                            <p class="text-gray-500 text-xs">1 hari lalu</p>
                        </div>
                    </div>

                    <div class="flex items-center space-x-3 p-2 rounded-lg hover:bg-gray-50 transition-colors">
                        <div class="bg-gradient-to-br from-purple-500 to-pink-600 w-8 h-8 rounded-lg flex items-center justify-center text-white font-bold text-xs">
                            PE
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800 text-sm">Pemerintah</p>
                            <p class="text-gray-500 text-xs">3 hari lalu</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-emerald-600 to-teal-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Pemilik</h3>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-100">Total Pemilik</span>
                        <span class="font-bold text-xl">18</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-100">Pemilik Aktif</span>
                        <span class="font-bold text-xl">16</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-100">Bulan Ini</span>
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
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-emerald-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Pemilik Aset...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const charCount = document.getElementById('charCount');
        const pemilikPreview = document.getElementById('pemilikPreview');
        const pemilikAvatar = document.getElementById('pemilikAvatar');
        const pemilikId = document.getElementById('pemilikId');
        const submitBtn = document.getElementById('submitBtn');
        const pemilikForm = document.getElementById('pemilikForm');
        const loadingOverlay = document.getElementById('loadingOverlay');

        // Character counter and live preview
        nameInput.addEventListener('input', function() {
            const value = this.value;
            const length = value.length;

            // Update character counter
            charCount.textContent = length;
            charCount.className = length > 80 ? 'text-red-500' : length > 60 ? 'text-yellow-500' : 'text-gray-400';

            // Update preview
            if (value.trim()) {
                pemilikPreview.textContent = value;
                pemilikAvatar.textContent = value.substring(0, 2).toUpperCase();

                // Generate random ID for preview
                const randomId = Math.floor(Math.random() * 9999) + 1;
                pemilikId.textContent = String(randomId).padStart(4, '0');
            } else {
                pemilikPreview.textContent = 'Nama Pemilik Aset';
                pemilikAvatar.textContent = '?';
                pemilikId.textContent = '0001';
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
                submitBtn.classList.add('hover:from-emerald-700', 'hover:to-teal-700');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('hover:from-emerald-700', 'hover:to-teal-700');
            }
        }

        // Form submission with loading
        pemilikForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!nameInput.value.trim()) {
                showNotification('Nama pemilik aset tidak boleh kosong!', 'error');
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
                    pemilikForm.dispatchEvent(new Event('submit'));
                }
            }

            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('pemilikAset.index') }}";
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
