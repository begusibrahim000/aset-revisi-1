@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50 to-teal-50">
    <!-- Header Section -->
    <div class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-gradient-to-r from-teal-500 to-blue-600 rounded-lg shadow-lg">
                            <i class="fas fa-map-marker-alt text-white text-lg"></i>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-gray-900">Edit Lokasi</h1>
                            <p class="text-sm text-gray-500">Perbarui informasi lokasi penyimpanan</p>
                        </div>
                    </div>
                </div>
                
                <!-- Breadcrumb -->
                <nav class="flex items-center space-x-2 text-sm text-gray-500">
                    <a href="{{ route('dashboard') }}" class="hover:text-teal-600 transition-colors">
                        <i class="fas fa-home"></i>
                    </a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <a href="{{ route('lokasi.index') }}" class="hover:text-teal-600 transition-colors">Master Lokasi</a>
                    <i class="fas fa-chevron-right text-xs"></i>
                    <span class="text-gray-900 font-medium">Edit</span>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
            <!-- Card Header -->
            <div class="bg-gradient-to-r from-teal-500 to-blue-600 px-8 py-6">
                <div class="flex items-center space-x-3">
                    <div class="p-2 bg-white/20 rounded-lg backdrop-blur-sm">
                        <i class="fas fa-edit text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-white">Form Edit Lokasi</h2>
                        <p class="text-teal-100 text-sm mt-1">Perbarui data lokasi: {{ $lokasi->name }}</p>
                    </div>
                </div>
            </div>

            <!-- Form Content -->
            <div class="p-8">
                <form action="{{ route('lokasi.update', $lokasi->id) }}" method="POST" id="editLokasiForm" class="space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Nama Lokasi Field -->
                    <div class="space-y-2">
                        <label for="name" class="flex items-center text-sm font-semibold text-gray-700">
                            <i class="fas fa-warehouse text-teal-500 mr-2"></i>
                            Nama Lokasi
                            <span class="text-red-500 ml-1">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                            </div>
                            <input 
                                type="text" 
                                id="name"
                                name="name" 
                                value="{{ old('name', $lokasi->name) }}" 
                                class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-teal-500 transition-all duration-200 bg-gray-50 focus:bg-white @error('name') border-red-500 focus:ring-red-500 focus:border-red-500 @enderror" 
                                placeholder="Masukkan nama lokasi (contoh: Gudang A, Rak B1, dll)"
                                required
                                autocomplete="off">
                        </div>
                        @error('name')
                            <div class="flex items-center space-x-2 text-red-600 text-sm mt-2">
                                <i class="fas fa-exclamation-circle"></i>
                                <span>{{ $message }}</span>
                            </div>
                        @enderror
                        <p class="text-xs text-gray-500 mt-1">
                            <i class="fas fa-info-circle mr-1"></i>
                            Nama lokasi harus unik dan mudah diidentifikasi
                        </p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                        <a href="{{ route('lokasi.index') }}" 
                           class="inline-flex items-center px-6 py-3 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition-all duration-200 shadow-sm">
                            <i class="fas fa-arrow-left mr-2"></i>
                            Kembali
                        </a>
                        
                        <button type="submit" 
                                class="inline-flex items-center px-8 py-3 border border-transparent rounded-xl text-sm font-medium text-white bg-gradient-to-r from-teal-500 to-blue-600 hover:from-teal-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-500 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                            <i class="fas fa-save mr-2"></i>
                            Update Lokasi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Section -->
        <div class="mt-6 bg-gradient-to-r from-teal-50 to-blue-50 rounded-xl p-6 border border-teal-100">
            <div class="flex items-start space-x-3">
                <div class="p-2 bg-teal-100 rounded-lg">
                    <i class="fas fa-lightbulb text-teal-600"></i>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-teal-800 mb-2">Tips Edit Lokasi</h3>
                    <ul class="text-sm text-teal-700 space-y-1">
                        <li class="flex items-center"><i class="fas fa-check-circle text-teal-500 mr-2 text-xs"></i>Pastikan nama lokasi mudah diidentifikasi</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-teal-500 mr-2 text-xs"></i>Gunakan kode yang konsisten (contoh: GD-A, RAK-B1)</li>
                        <li class="flex items-center"><i class="fas fa-check-circle text-teal-500 mr-2 text-xs"></i>Hindari penggunaan karakter khusus yang tidak perlu</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-xl p-6 shadow-2xl">
        <div class="flex items-center space-x-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-teal-500"></div>
            <span class="text-gray-700 font-medium">Memperbarui lokasi...</span>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('editLokasiForm');
    const nameInput = document.getElementById('name');
    const loadingOverlay = document.getElementById('loadingOverlay');
    
    // Auto focus on name input
    nameInput.focus();
    nameInput.setSelectionRange(nameInput.value.length, nameInput.value.length);
    
    // Input formatting
    nameInput.addEventListener('input', function() {
        // Remove extra spaces
        this.value = this.value.replace(/\s+/g, ' ');
    });
    
    // Form submission
    form.addEventListener('submit', function(e) {
        // Trim input value
        nameInput.value = nameInput.value.trim();
        
        // Show loading overlay
        loadingOverlay.classList.remove('hidden');
        
        // Disable submit button to prevent double submission
        const submitBtn = form.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Memperbarui...';
    });
    
    // Keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        // Ctrl+S to save
        if (e.ctrlKey && e.key === 's') {
            e.preventDefault();
            form.submit();
        }
        
        // Escape to go back
        if (e.key === 'Escape') {
            window.location.href = "{{ route('lokasi.index') }}";
        }
    });
    
    // Add hover effects
    const buttons = document.querySelectorAll('button, a');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-1px)';
        });
        
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
        });
    });
});
</script>

<style>
/* Custom animations */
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

.bg-white {
    animation: fadeInUp 0.5s ease-out;
}

/* Input focus effects */
input:focus {
    box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.1);
}

/* Button hover effects */
button:hover, a:hover {
    transition: all 0.2s ease-in-out;
}

/* Loading animation */
@keyframes pulse {
    0%, 100% {
        opacity: 1;
    }
    50% {
        opacity: 0.5;
    }
}

.animate-pulse {
    animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
}
</style>
@endsection
