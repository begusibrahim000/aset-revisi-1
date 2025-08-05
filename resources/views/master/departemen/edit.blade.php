@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('departemen.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-cyan-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Departemen</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi departemen "{{ $departemen->name }}"</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-yellow-100 p-2 rounded-lg">
                <i class="fas fa-edit text-yellow-600 text-xl"></i>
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
                    <div class="bg-yellow-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        <i class="fas fa-edit text-sm"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Edit Departemen</p>
                        <p class="text-gray-500 text-sm">Modifikasi informasi departemen yang sudah ada</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-4 text-sm text-gray-500">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-calendar"></i>
                        <span>Dibuat: {{ $departemen->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock"></i>
                        <span>Diupdate: {{ $departemen->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <!-- Form Header -->
                <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-orange-50">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-600 p-2 rounded-lg">
                                <i class="fas fa-edit text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Edit Detail Departemen</h2>
                                <p class="text-gray-600 text-sm">Perbarui informasi departemen dengan hati-hati</p>
                            </div>
                        </div>
                        <div class="bg-white p-2 rounded-lg shadow-sm">
                            <span class="text-xs font-medium text-gray-500">ID: #{{ str_pad($departemen->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form id="departemenForm" action="{{ route('departemen.update', $departemen->id) }}" method="POST" class="p-6">
                    @csrf 
                    @method('PUT')

                    <!-- Original vs New Comparison -->
                    <div class="mb-6 p-4 bg-cyan-50 rounded-xl border border-cyan-200">
                        <div class="flex items-center space-x-2 mb-3">
                            <i class="fas fa-info-circle text-cyan-600"></i>
                            <h3 class="font-semibold text-cyan-800">Informasi Saat Ini</h3>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-cyan-500 to-blue-600 w-10 h-10 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($departemen->name, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $departemen->name }}</p>
                                <p class="text-gray-500 text-sm">Departemen ID: #{{ str_pad($departemen->id, 4, '0', STR_PAD_LEFT) }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Departemen Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-building text-yellow-600"></i>
                                <span>Nama Departemen Baru</span>
                                <span class="text-red-500">*</span>
                            </div>
                        </label>

                        <div class="relative">
                            <input type="text"
                                   id="name"
                                   name="name"
                                   value="{{ old('name', $departemen->name) }}"
                                   data-original="{{ $departemen->name }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 ring-2 ring-red-100 @enderror"
                                   placeholder="Masukkan nama departemen baru"
                                   required>

                            <!-- Character Counter -->
                            <div class="absolute right-3 top-3 text-sm text-gray-400">
                                <span id="charCount">{{ strlen(old('name', $departemen->name)) }}</span>/50
                            </div>
                        </div>

                        @error('name')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror

                        <!-- Change Indicator -->
                        <div id="changeIndicator" class="mt-2 hidden">
                            <div class="flex items-center space-x-2 text-orange-600 text-sm">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Nama departemen akan diubah dari "<span id="originalName">{{ $departemen->name }}</span>" menjadi "<span id="newName"></span>"</span>
                            </div>
                        </div>

                        <!-- Help Text -->
                        <div class="mt-2 flex items-start space-x-2 text-gray-500 text-sm">
                            <i class="fas fa-info-circle mt-0.5"></i>
                            <div>
                                <p>Pastikan nama departemen baru sudah benar sebelum menyimpan.</p>
                                <p class="mt-1">Perubahan ini akan mempengaruhi semua aset yang terkait dengan departemen ini.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Preview Comparison -->
                    <div class="mb-6">
                        <h3 class="font-semibold text-gray-700 mb-3 flex items-center space-x-2">
                            <i class="fas fa-eye text-gray-600"></i>
                            <span>Perbandingan Perubahan</span>
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Before -->
                            <div class="p-4 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200">
                                <div class="text-center mb-3">
                                    <span class="bg-gray-600 text-white px-3 py-1 rounded-full text-xs font-medium">SEBELUM</span>
                                </div>
                                <div class="flex items-center space-x-3 p-3 bg-white rounded-lg border">
                                    <div class="bg-gradient-to-br from-gray-400 to-gray-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                        {{ strtoupper(substr($departemen->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ $departemen->name }}</p>
                                        <p class="text-gray-500 text-sm">Departemen ID: #{{ str_pad($departemen->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- After -->
                            <div class="p-4 bg-yellow-50 rounded-xl border-2 border-dashed border-yellow-200">
                                <div class="text-center mb-3">
                                    <span class="bg-yellow-600 text-white px-3 py-1 rounded-full text-xs font-medium">SESUDAH</span>
                                </div>
                                <div class="flex items-center space-x-3 p-3 bg-white rounded-lg border">
                                    <div id="departemenAvatar" class="bg-gradient-to-br from-yellow-500 to-orange-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                                        {{ strtoupper(substr(old('name', $departemen->name), 0, 2)) }}
                                    </div>
                                    <div>
                                        <p id="departemenPreview" class="font-semibold text-gray-800">{{ old('name', $departemen->name) }}</p>
                                        <p class="text-gray-500 text-sm">Departemen ID: #{{ str_pad($departemen->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4 pt-6 border-t border-gray-100">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-yellow-600 to-orange-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-yellow-700 hover:to-orange-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Update Departemen</span>
                        </button>

                        <button type="button"
                                id="resetBtn"
                                class="group bg-cyan-100 text-cyan-700 px-8 py-3 rounded-xl font-semibold hover:bg-cyan-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset</span>
                        </button>

                        <a href="{{ route('departemen.index') }}"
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
            <!-- Departemen Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-cyan-100 p-2 rounded-lg">
                        <i class="fas fa-info-circle text-cyan-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Informasi Departemen</h3>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Departemen ID</span>
                        <span class="font-semibold text-gray-800">#{{ str_pad($departemen->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Dibuat</span>
                        <span class="font-semibold text-gray-800">{{ $departemen->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Terakhir Update</span>
                        <span class="font-semibold text-gray-800">{{ $departemen->updated_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 text-sm">Status</span>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Warning Card -->
            <div class="bg-orange-50 border border-orange-200 rounded-2xl p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-orange-800">Peringatan</h3>
                </div>

                <div class="space-y-3 text-sm text-orange-700">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Perubahan nama departemen akan mempengaruhi semua aset yang terkait</p>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Pastikan nama departemen baru sudah benar sebelum menyimpan</p>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Perubahan ini akan tercatat dalam log sistem</p>
                    </div>
                </div>
            </div>

            <!-- Usage Stats -->
            <div class="bg-gradient-to-br from-cyan-600 to-blue-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Penggunaan</h3>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-cyan-100">Total Aset</span>
                        <span class="font-bold text-xl">8</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-cyan-100">Aset Aktif</span>
                        <span class="font-bold text-xl">7</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-cyan-100">Dalam Perawatan</span>
                        <span class="font-bold text-xl">1</span>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-cyan-400">
                    <p class="text-cyan-100 text-xs">
                        <i class="fas fa-info-circle mr-1"></i>
                        Departemen ini mengelola 8 aset dalam sistem
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-edit text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Konfirmasi Perubahan</h3>
                        <p class="text-gray-600 text-sm">Pastikan perubahan sudah benar</p>
                    </div>
                </div>

                <div class="bg-gray-50 p-4 rounded-xl mb-6">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600 text-sm">Nama Lama:</span>
                            <span class="font-semibold text-gray-800" id="confirmOldName">{{ $departemen->name }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600 text-sm">Nama Baru:</span>
                            <span class="font-semibold text-yellow-600" id="confirmNewName"></span>
                        </div>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <button onclick="closeConfirmModal()"
                            class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <button onclick="executeUpdate()"
                            class="flex-1 bg-yellow-600 text-white py-2.5 rounded-xl font-medium hover:bg-yellow-700 transition-colors">
                        Ya, Update
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-yellow-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Mengupdate Departemen...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const charCount = document.getElementById('charCount');
        const departemenPreview = document.getElementById('departemenPreview');
        const departemenAvatar = document.getElementById('departemenAvatar');
        const changeIndicator = document.getElementById('changeIndicator');
        const newNameSpan = document.getElementById('newName');
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const departemenForm = document.getElementById('departemenForm');
        const confirmModal = document.getElementById('confirmModal');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const originalName = nameInput.dataset.original;

        // Character counter and live preview
        nameInput.addEventListener('input', function() {
            const value = this.value;
            const length = value.length;

            // Update character counter
            charCount.textContent = length;
            charCount.className = length > 40 ? 'text-red-500' : length > 30 ? 'text-yellow-500' : 'text-gray-400';

            // Update preview
            departemenPreview.textContent = value || 'Nama Departemen';
            departemenAvatar.textContent = value ? value.substring(0, 2).toUpperCase() : '?';

            // Show/hide change indicator
            if (value !== originalName && value.trim()) {
                changeIndicator.classList.remove('hidden');
                newNameSpan.textContent = value;
            } else {
                changeIndicator.classList.add('hidden');
            }

            // Update submit button state
            updateSubmitButton();
        });

        // Reset button
        resetBtn.addEventListener('click', function() {
            nameInput.value = originalName;
            nameInput.dispatchEvent(new Event('input'));
        });

        // Form validation
        function updateSubmitButton() {
            const isValid = nameInput.value.trim().length >= 2;
            const hasChanged = nameInput.value !== originalName;

            if (isValid && hasChanged) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Form submission with confirmation
        departemenForm.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!nameInput.value.trim()) {
                showNotification('Nama departemen tidak boleh kosong!', 'error');
                return;
            }

            if (nameInput.value === originalName) {
                showNotification('Tidak ada perubahan yang dilakukan!', 'warning');
                return;
            }

            // Show confirmation modal
            document.getElementById('confirmNewName').textContent = nameInput.value;
            confirmModal.classList.remove('hidden');
        });

        function closeConfirmModal() {
            confirmModal.classList.add('hidden');
        }

        function executeUpdate() {
            confirmModal.classList.add('hidden');
            loadingOverlay.classList.remove('hidden');

            // Simulate processing time (remove in production)
            setTimeout(() => {
                departemenForm.submit();
            }, 1000);
        }

        // Notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full`;

            const colors = {
                error: 'bg-red-100 border-l-4 border-red-500 text-red-700',
                warning: 'bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700',
                info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-700'
            };

            const icons = {
                error: 'fas fa-exclamation-circle',
                warning: 'fas fa-exclamation-triangle',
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
        updateSubmitButton();
        nameInput.focus();
        nameInput.setSelectionRange(nameInput.value.length, nameInput.value.length);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                if (!submitBtn.disabled) {
                    departemenForm.dispatchEvent(new Event('submit'));
                }
            }

            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }

            // Escape to go back
            if (e.key === 'Escape') {
                if (!confirmModal.classList.contains('hidden')) {
                    closeConfirmModal();
                } else {
                    window.location.href = "{{ route('departemen.index') }}";
                }
            }
        });

        // Auto-save draft (optional)
        let autoSaveTimer;
        nameInput.addEventListener('input', function() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                // Save to localStorage as draft
                localStorage.setItem('departemen_edit_draft_{{ $departemen->id }}', this.value);
            }, 1000);
        });

        // Load draft on page load
        const savedDraft = localStorage.getItem('departemen_edit_draft_{{ $departemen->id }}');
        if (savedDraft && savedDraft !== originalName) {
            nameInput.value = savedDraft;
            nameInput.dispatchEvent(new Event('input'));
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

        /* Highlight changes */
        .changed-field {
            background: linear-gradient(90deg, #fef3c7, #ffffff);
            border-color: #f59e0b;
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
