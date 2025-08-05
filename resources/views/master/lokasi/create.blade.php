@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center justify-center w-12 h-12 bg-gradient-to-r from-teal-500 to-blue-600 rounded-xl shadow-lg">
                        <i class="fas fa-map-marker-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Tambah Lokasi Barang</h1>
                        <p class="text-gray-600 mt-1">Tambahkan lokasi penyimpanan barang baru</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('lokasi.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors duration-200">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Form Header -->
            <div class="bg-gradient-to-r from-teal-500 to-blue-600 px-8 py-6">
                <div class="flex items-center">
                    <div class="flex items-center justify-center w-10 h-10 bg-white/20 rounded-lg mr-4">
                        <i class="fas fa-warehouse text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-white">Form Tambah Lokasi</h2>
                        <p class="text-teal-100 text-sm">Lengkapi informasi lokasi penyimpanan</p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <form action="{{ route('lokasi.store') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    <!-- Nama Lokasi Field -->
                    <div class="space-y-2">
                        <label for="name" class="flex items-center text-sm font-semibold text-gray-700">
                            <i class="fas fa-map-marker-alt text-teal-500 mr-2"></i>
                            Nama Lokasi
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <input 
                                type="text" 
                                id="name"
                                name="name" 
                                class="w-full px-4 py-3 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-colors duration-200 @error('name') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror" 
                                placeholder="Masukkan nama lokasi penyimpanan"
                                value="{{ old('name') }}"
                                required
                            >
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-warehouse text-gray-400"></i>
                            </div>
                        </div>
                        @error('name')
                            <div class="flex items-center mt-2 text-sm text-red-600">
                                <i class="fas fa-exclamation-circle mr-2"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Contoh: Gudang A, Rak B-1, Lantai 2, dll.
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <a href="{{ route('lokasi.index') }}" class="inline-flex items-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium rounded-xl transition-colors duration-200">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-600 hover:to-blue-700 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105">
                            <i class="fas fa-save mr-2"></i>
                            Simpan Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-gradient-to-r from-teal-50 to-blue-50 rounded-2xl p-6 border border-teal-100">
            <div class="flex items-start">
                <div class="flex items-center justify-center w-10 h-10 bg-teal-100 rounded-lg mr-4 flex-shrink-0">
                    <i class="fas fa-lightbulb text-teal-600"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900 mb-2">Tips Penamaan Lokasi</h3>
                    <ul class="text-sm text-gray-600 space-y-1">
                        <li class="flex items-center">
                            <i class="fas fa-check text-teal-500 mr-2 text-xs"></i>
                            Gunakan nama yang jelas dan mudah diingat
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-teal-500 mr-2 text-xs"></i>
                            Sertakan informasi spesifik seperti lantai, rak, atau zona
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-check text-teal-500 mr-2 text-xs"></i>
                            Hindari penggunaan karakter khusus yang tidak perlu
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-2xl p-8 flex items-center space-x-4 shadow-2xl">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-teal-500"></div>
        <span class="text-gray-700 font-medium">Menyimpan lokasi...</span>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('form');
    const loadingOverlay = document.getElementById('loadingOverlay');
    const nameInput = document.getElementById('name');

    // Show loading overlay on form submit
    form.addEventListener('submit', function() {
        loadingOverlay.classList.remove('hidden');
    });

    // Auto focus on name input
    nameInput.focus();

    // Input validation and formatting
    nameInput.addEventListener('input', function() {
        // Remove extra spaces
        this.value = this.value.replace(/\s+/g, ' ');
    });

    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + S to save
        if ((e.ctrlKey || e.metaKey) && e.key === 's') {
            e.preventDefault();
            form.submit();
        }
        
        // Escape to go back
        if (e.key === 'Escape') {
            window.location.href = "{{ route('lokasi.index') }}";
        }
    });
});
</script>
@endsection
