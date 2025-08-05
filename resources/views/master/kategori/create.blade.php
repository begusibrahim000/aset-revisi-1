@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 p-4 sm:p-6">
    <div class="max-w-4xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <a href="{{ route('kategori.index') }}" class="inline-flex items-center justify-center w-10 h-10 bg-white rounded-lg shadow-sm border border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                    <i class="fas fa-arrow-left text-gray-600"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-plus text-white text-lg"></i>
                        </div>
                        Tambah Kategori Barang
                    </h1>
                    <p class="text-gray-600 mt-2">Buat kategori baru untuk mengorganisir barang inventory</p>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-purple-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                    <span class="text-sm font-medium text-purple-600">Informasi Dasar</span>
                </div>
                <div class="flex-1 h-px bg-gray-200"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">2</div>
                    <span class="text-sm text-gray-500">Preview & Konfirmasi</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Main Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-edit"></i>
                            Form Kategori Baru
                        </h2>
                        <p class="text-purple-100 text-sm mt-1">Lengkapi informasi kategori dengan detail yang akurat</p>
                    </div>

                    <!-- Form Content -->
                    <form action="{{ route('kategori.store') }}" method="POST" id="categoryForm" class="p-6">
                        @csrf
                        
                        <!-- Category Name Field -->
                        <div class="space-y-6">
                            <div class="form-group">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-tag text-purple-500 mr-2"></i>
                                    Nama Kategori
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name') }}"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror" 
                                           placeholder="Masukkan nama kategori..."
                                           required
                                           maxlength="100"
                                           oninput="updatePreview(); updateCharCount(); validateForm()">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span id="charCount" class="text-sm text-gray-400">0/100</span>
                                    </div>
                                </div>
                                @error('name')
                                    <div class="mt-2 flex items-center gap-2 text-red-600 text-sm">
                                        <i class="fas fa-exclamation-circle"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                                <div class="mt-2 text-sm text-gray-500">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Gunakan nama yang jelas dan mudah dipahami untuk kategori barang
                                </div>
                            </div>

                            <!-- Description Field (Optional) -->
                            <div class="form-group">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-align-left text-purple-500 mr-2"></i>
                                    Deskripsi Kategori
                                    <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                <div class="relative">
                                    <textarea id="description" 
                                              name="description" 
                                              rows="4"
                                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 resize-none" 
                                              placeholder="Tambahkan deskripsi untuk kategori ini..."
                                              maxlength="500"
                                              oninput="updateDescCharCount(); updatePreview()">{{ old('description') }}</textarea>
                                    <div class="absolute bottom-3 right-3">
                                        <span id="descCharCount" class="text-sm text-gray-400">0/500</span>
                                    </div>
                                </div>
                                <div class="mt-2 text-sm text-gray-500">
                                    <i class="fas fa-lightbulb mr-1"></i>
                                    Deskripsi membantu tim memahami jenis barang yang masuk dalam kategori ini
                                </div>
                            </div>

                            <!-- Category Icon Selection -->
                            <div class="form-group">
                                <label class="block text-sm font-medium text-gray-700 mb-3">
                                    <i class="fas fa-palette text-purple-500 mr-2"></i>
                                    Pilih Icon Kategori
                                </label>
                                <div class="grid grid-cols-6 gap-3">
                                    <input type="hidden" id="selectedIcon" name="icon" value="fas fa-tag">
                                    <button type="button" onclick="selectIcon('fas fa-tag', this)" class="icon-option active w-12 h-12 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-tag"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-box', this)" class="icon-option w-12 h-12 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-box"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-cube', this)" class="icon-option w-12 h-12 bg-gradient-to-r from-green-400 to-emerald-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-cube"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-layer-group', this)" class="icon-option w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-layer-group"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-folder', this)" class="icon-option w-12 h-12 bg-gradient-to-r from-red-400 to-pink-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-folder"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-archive', this)" class="icon-option w-12 h-12 bg-gradient-to-r from-gray-400 to-slate-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-archive"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Form Validation Status -->
                            <div id="validationStatus" class="hidden">
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex items-center gap-2 text-green-800">
                                        <i class="fas fa-check-circle"></i>
                                        <span class="font-medium">Form sudah lengkap dan siap disimpan!</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-6 border-t border-gray-200">
                            <button type="submit" 
                                    id="submitBtn"
                                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed"
                                    disabled>
                                <i class="fas fa-save mr-2"></i>
                                <span id="submitText">Simpan Kategori</span>
                                <div id="submitLoader" class="hidden ml-2">
                                    <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                </div>
                            </button>
                            <a href="{{ route('kategori.index') }}" 
                               class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Live Preview -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-eye"></i>
                            Live Preview
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-3 mb-4">
                            <div id="previewIcon" class="w-12 h-12 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white">
                                <i class="fas fa-tag"></i>
                            </div>
                            <div>
                                <h4 id="previewName" class="text-lg font-semibold text-gray-900">Nama Kategori</h4>
                                <p class="text-sm text-gray-500">Kategori Barang</p>
                            </div>
                        </div>
                        <div id="previewDescription" class="text-sm text-gray-600 bg-gray-50 rounded-lg p-3 hidden">
                            <i class="fas fa-quote-left text-gray-400 mr-1"></i>
                            <span id="previewDescText">Deskripsi kategori akan muncul di sini...</span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                            <div class="bg-blue-50 rounded-lg p-3">
                                <p class="text-2xl font-bold text-blue-600">0</p>
                                <p class="text-xs text-blue-600">Total Barang</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-3">
                                <p class="text-2xl font-bold text-green-600">Baru</p>
                                <p class="text-xs text-green-600">Status</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tips & Guidelines -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-lightbulb"></i>
                            Tips & Panduan
                        </h3>
                    </div>
                    <div class="p-4 space-y-4">
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-check text-green-600 text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm">Nama yang Jelas</h4>
                                <p class="text-xs text-gray-600 mt-1">Gunakan nama yang mudah dipahami dan spesifik</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-info text-blue-600 text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm">Konsistensi</h4>
                                <p class="text-xs text-gray-600 mt-1">Pastikan nama kategori konsisten dengan yang sudah ada</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-purple-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-palette text-purple-600 text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm">Icon yang Tepat</h4>
                                <p class="text-xs text-gray-600 mt-1">Pilih icon yang merepresentasikan kategori dengan baik</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="w-6 h-6 bg-orange-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                                <i class="fas fa-exclamation text-orange-600 text-xs"></i>
                            </div>
                            <div>
                                <h4 class="font-medium text-gray-900 text-sm">Hindari Duplikasi</h4>
                                <p class="text-xs text-gray-600 mt-1">Pastikan nama kategori belum ada sebelumnya</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-chart-bar"></i>
                            Statistik Kategori
                        </h3>
                    </div>
                    <div class="p-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Total Kategori</span>
                            <span class="font-semibold text-gray-900">{{ $totalKategori ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Kategori Aktif</span>
                            <span class="font-semibold text-green-600">{{ $totalKategori ?? 0 }}</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-600">Ditambah Bulan Ini</span>
                            <span class="font-semibold text-blue-600">{{ rand(1, 5) }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <div class="text-xs text-gray-500 text-center">
                                Kategori baru akan langsung aktif setelah disimpan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="successModalContent">
        <div class="p-6 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-green-600 text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Kategori Berhasil Dibuat!</h3>
            <p class="text-gray-600 mb-6">Kategori baru telah ditambahkan ke sistem dan siap digunakan.</p>
            <div class="flex gap-3">
                <button onclick="createAnother()" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-plus mr-2"></i>Buat Lagi
                </button>
                <button onclick="goToIndex()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-list mr-2"></i>Lihat Semua
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation and interactivity
function updateCharCount() {
    const input = document.getElementById('name');
    const counter = document.getElementById('charCount');
    const length = input.value.length;
    counter.textContent = `${length}/100`;
    
    if (length > 80) {
        counter.classList.add('text-red-500');
        counter.classList.remove('text-gray-400');
    } else {
        counter.classList.remove('text-red-500');
        counter.classList.add('text-gray-400');
    }
}

function updateDescCharCount() {
    const textarea = document.getElementById('description');
    const counter = document.getElementById('descCharCount');
    const length = textarea.value.length;
    counter.textContent = `${length}/500`;
    
    if (length > 400) {
        counter.classList.add('text-red-500');
        counter.classList.remove('text-gray-400');
    } else {
        counter.classList.remove('text-red-500');
        counter.classList.add('text-gray-400');
    }
}

function updatePreview() {
    const name = document.getElementById('name').value || 'Nama Kategori';
    const description = document.getElementById('description').value;
    
    document.getElementById('previewName').textContent = name;
    
    const previewDesc = document.getElementById('previewDescription');
    const previewDescText = document.getElementById('previewDescText');
    
    if (description.trim()) {
        previewDescText.textContent = description;
        previewDesc.classList.remove('hidden');
    } else {
        previewDesc.classList.add('hidden');
    }
}

function selectIcon(iconClass, button) {
    // Remove active class from all icons
    document.querySelectorAll('.icon-option').forEach(btn => {
        btn.classList.remove('active', 'ring-4', 'ring-purple-200');
    });
    
    // Add active class to selected icon
    button.classList.add('active', 'ring-4', 'ring-purple-200');
    
    // Update hidden input
    document.getElementById('selectedIcon').value = iconClass;
    
    // Update preview
    const previewIcon = document.getElementById('previewIcon');
    previewIcon.innerHTML = `<i class="${iconClass}"></i>`;
}

function validateForm() {
    const name = document.getElementById('name').value.trim();
    const submitBtn = document.getElementById('submitBtn');
    const validationStatus = document.getElementById('validationStatus');
    
    if (name.length >= 2) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        validationStatus.classList.remove('hidden');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        validationStatus.classList.add('hidden');
    }
}

// Form submission with loading state
document.getElementById('categoryForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitLoader = document.getElementById('submitLoader');
    
    submitBtn.disabled = true;
    submitText.textContent = 'Menyimpan...';
    submitLoader.classList.remove('hidden');
    
    // Simulate processing time (remove in production)
    setTimeout(() => {
        // Form will submit normally
    }, 1000);
});

// Auto-focus on name input
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('name').focus();
    
    // Initialize character counters
    updateCharCount();
    updateDescCharCount();
});

// Modal functions
function showSuccessModal() {
    const modal = document.getElementById('successModal');
    const content = document.getElementById('successModalContent');
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function createAnother() {
    window.location.reload();
}

function goToIndex() {
    window.location.href = '{{ route("kategori.index") }}';
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        if (!document.getElementById('submitBtn').disabled) {
            document.getElementById('categoryForm').submit();
        }
    }
    if (e.key === 'Escape') {
        const modal = document.getElementById('successModal');
        if (!modal.classList.contains('hidden')) {
            modal.classList.add('hidden');
        }
    }
});

// Real-time validation feedback
document.getElementById('name').addEventListener('input', function() {
    const value = this.value.trim();
    const feedback = document.createElement('div');
    
    // Remove existing feedback
    const existingFeedback = this.parentNode.querySelector('.validation-feedback');
    if (existingFeedback) {
        existingFeedback.remove();
    }
    
    if (value.length > 0 && value.length < 2) {
        feedback.className = 'validation-feedback mt-2 flex items-center gap-2 text-orange-600 text-sm';
        feedback.innerHTML = '<i class="fas fa-exclamation-triangle"></i><span>Nama kategori minimal 2 karakter</span>';
        this.parentNode.appendChild(feedback);
    } else if (value.length >= 2) {
        feedback.className = 'validation-feedback mt-2 flex items-center gap-2 text-green-600 text-sm';
        feedback.innerHTML = '<i class="fas fa-check-circle"></i><span>Nama kategori valid</span>';
        this.parentNode.appendChild(feedback);
    }
});

// Smooth animations
const style = document.createElement('style');
style.textContent = `
    .icon-option.active {
        transform: scale(1.1);
    }
    .form-group {
        transition: all 0.3s ease;
    }
    .form-group:focus-within {
        transform: translateY(-2px);
    }
`;
document.head.appendChild(style);
</script>
@endsection
