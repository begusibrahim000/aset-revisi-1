@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 p-4 sm:p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center gap-4 mb-4">
                <a href="{{ route('kategori.index') }}" class="inline-flex items-center justify-center w-10 h-10 bg-white rounded-lg shadow-sm border border-gray-200 hover:bg-gray-50 transition-colors duration-200">
                    <i class="fas fa-arrow-left text-gray-600"></i>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-edit text-white text-lg"></i>
                        </div>
                        Edit Kategori Barang
                    </h1>
                    <p class="text-gray-600 mt-2">Perbarui informasi kategori "{{ $kategori->name }}" dengan perubahan yang diperlukan</p>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="flex items-center gap-4 mb-6">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-yellow-600 text-white rounded-full flex items-center justify-center text-sm font-medium">1</div>
                    <span class="text-sm font-medium text-yellow-600">Edit Informasi</span>
                </div>
                <div class="flex-1 h-px bg-gray-200"></div>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-gray-200 text-gray-500 rounded-full flex items-center justify-center text-sm font-medium">2</div>
                    <span class="text-sm text-gray-500">Preview & Konfirmasi</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            <!-- Change Tracking Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Change Summary -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-blue-500 to-cyan-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-history"></i>
                            Ringkasan Perubahan
                        </h3>
                    </div>
                    <div class="p-4">
                        <div id="changesSummary" class="space-y-3">
                            <div class="text-center text-gray-500 py-4">
                                <i class="fas fa-info-circle text-2xl mb-2"></i>
                                <p class="text-sm">Belum ada perubahan</p>
                                <p class="text-xs text-gray-400">Mulai edit untuk melihat perubahan</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Original Data Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-gray-500 to-slate-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-database"></i>
                            Data Asli
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="space-y-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-r from-gray-400 to-slate-500 rounded-lg flex items-center justify-center text-white font-bold text-lg">
                                    {{ strtoupper(substr($kategori->name, 0, 1)) }}
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-900">{{ $kategori->name }}</h4>
                                    <p class="text-sm text-gray-500">Kategori ID: #{{ str_pad($kategori->id, 4, '0', STR_PAD_LEFT) }}</p>
                                </div>
                            </div>
                            
                            <div class="space-y-3 pt-4 border-t border-gray-200">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Nama Kategori</span>
                                    <span class="font-medium text-gray-900 text-sm">{{ $kategori->name }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Status</span>
                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Dibuat</span>
                                    <span class="font-medium text-gray-900 text-sm">{{ $kategori->created_at->format('d M Y') }}</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Terakhir Update</span>
                                    <span class="font-medium text-gray-900 text-sm">{{ $kategori->updated_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Audit Trail -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-purple-500 to-indigo-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-clipboard-list"></i>
                            Riwayat Audit
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="space-y-3">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-plus text-green-600 text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Kategori Dibuat</p>
                                    <p class="text-xs text-gray-500">{{ $kategori->created_at->format('d M Y, H:i') }}</p>
                                    <p class="text-xs text-gray-400">oleh Admin</p>
                                </div>
                            </div>
                            
                            @if($kategori->updated_at != $kategori->created_at)
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-edit text-yellow-600 text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Terakhir Diupdate</p>
                                    <p class="text-xs text-gray-500">{{ $kategori->updated_at->format('d M Y, H:i') }}</p>
                                    <p class="text-xs text-gray-400">oleh Admin</p>
                                </div>
                            </div>
                            @endif
                            
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-eye text-blue-600 text-xs"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-900">Sedang Diedit</p>
                                    <p class="text-xs text-gray-500">{{ now()->format('d M Y, H:i') }}</p>
                                    <p class="text-xs text-gray-400">oleh {{ Auth::user()->name ?? 'Admin' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <!-- Form Header -->
                    <div class="bg-gradient-to-r from-yellow-500 to-orange-600 px-6 py-4">
                        <h2 class="text-xl font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-edit"></i>
                            Form Edit Kategori
                        </h2>
                        <p class="text-yellow-100 text-sm mt-1">Perbarui informasi kategori dengan data yang akurat</p>
                    </div>

                    <!-- Form Content -->
                    <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" id="editCategoryForm" class="p-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- Category Name Field -->
                        <div class="space-y-6">
                            <div class="form-group">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-tag text-yellow-500 mr-2"></i>
                                    Nama Kategori
                                    <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="text" 
                                           id="name" 
                                           name="name" 
                                           value="{{ old('name', $kategori->name) }}"
                                           data-original="{{ $kategori->name }}"
                                           class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('name') border-red-500 @enderror" 
                                           placeholder="Masukkan nama kategori..."
                                           required
                                           maxlength="100"
                                           oninput="trackChanges(); updatePreview(); updateCharCount(); validateForm()">
                                    <div class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                        <span id="charCount" class="text-sm text-gray-400">{{ strlen($kategori->name) }}/100</span>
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
                                    <i class="fas fa-align-left text-yellow-500 mr-2"></i>
                                    Deskripsi Kategori
                                    <span class="text-gray-400 text-xs">(Opsional)</span>
                                </label>
                                <div class="relative">
                                    <textarea id="description" 
                                              name="description" 
                                              rows="4"
                                              data-original="{{ $kategori->description ?? '' }}"
                                              class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 resize-none" 
                                              placeholder="Tambahkan deskripsi untuk kategori ini..."
                                              maxlength="500"
                                              oninput="trackChanges(); updateDescCharCount(); updatePreview()">{{ old('description', $kategori->description ?? '') }}</textarea>
                                    <div class="absolute bottom-3 right-3">
                                        <span id="descCharCount" class="text-sm text-gray-400">{{ strlen($kategori->description ?? '') }}/500</span>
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
                                    <i class="fas fa-palette text-yellow-500 mr-2"></i>
                                    Pilih Icon Kategori
                                </label>
                                <div class="grid grid-cols-6 gap-3">
                                    <input type="hidden" id="selectedIcon" name="icon" value="{{ old('icon', $kategori->icon ?? 'fas fa-tag') }}" data-original="{{ $kategori->icon ?? 'fas fa-tag' }}">
                                    
                                    <button type="button" onclick="selectIcon('fas fa-tag', this)" class="icon-option {{ (old('icon', $kategori->icon ?? 'fas fa-tag') == 'fas fa-tag') ? 'active' : '' }} w-12 h-12 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-tag"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-box', this)" class="icon-option {{ (old('icon', $kategori->icon ?? '') == 'fas fa-box') ? 'active' : '' }} w-12 h-12 bg-gradient-to-r from-blue-400 to-cyan-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-box"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-cube', this)" class="icon-option {{ (old('icon', $kategori->icon ?? '') == 'fas fa-cube') ? 'active' : '' }} w-12 h-12 bg-gradient-to-r from-green-400 to-emerald-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-cube"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-layer-group', this)" class="icon-option {{ (old('icon', $kategori->icon ?? '') == 'fas fa-layer-group') ? 'active' : '' }} w-12 h-12 bg-gradient-to-r from-yellow-400 to-orange-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-layer-group"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-folder', this)" class="icon-option {{ (old('icon', $kategori->icon ?? '') == 'fas fa-folder') ? 'active' : '' }} w-12 h-12 bg-gradient-to-r from-red-400 to-pink-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-folder"></i>
                                    </button>
                                    <button type="button" onclick="selectIcon('fas fa-archive', this)" class="icon-option {{ (old('icon', $kategori->icon ?? '') == 'fas fa-archive') ? 'active' : '' }} w-12 h-12 bg-gradient-to-r from-gray-400 to-slate-500 rounded-lg flex items-center justify-center text-white hover:scale-105 transition-transform duration-200">
                                        <i class="fas fa-archive"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Change Detection Status -->
                            <div id="changeStatus" class="hidden">
                                <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                                    <div class="flex items-center gap-2 text-yellow-800">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <span class="font-medium">Ada perubahan yang belum disimpan!</span>
                                    </div>
                                    <div class="mt-2 text-sm text-yellow-700">
                                        <span id="changeCount">0</span> field telah diubah. Pastikan untuk menyimpan perubahan.
                                    </div>
                                </div>
                            </div>

                            <!-- Form Validation Status -->
                            <div id="validationStatus" class="hidden">
                                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                    <div class="flex items-center gap-2 text-green-800">
                                        <i class="fas fa-check-circle"></i>
                                        <span class="font-medium">Form sudah valid dan siap disimpan!</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-6 border-t border-gray-200">
                            <button type="submit" 
                                    id="submitBtn"
                                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gradient-to-r from-yellow-600 to-orange-600 hover:from-yellow-700 hover:to-orange-700 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                                <i class="fas fa-save mr-2"></i>
                                <span id="submitText">Update Kategori</span>
                                <div id="submitLoader" class="hidden ml-2">
                                    <div class="w-4 h-4 border-2 border-white border-t-transparent rounded-full animate-spin"></div>
                                </div>
                            </button>
                            <button type="button" 
                                    onclick="resetForm()"
                                    id="resetBtn"
                                    class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-gray-500 hover:bg-gray-600 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105 disabled:opacity-50">
                                <i class="fas fa-undo mr-2"></i>
                                Reset Perubahan
                            </button>
                            <a href="{{ route('kategori.index') }}" 
                               class="flex-1 inline-flex items-center justify-center px-6 py-3 bg-red-500 hover:bg-red-600 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105">
                                <i class="fas fa-times mr-2"></i>
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Live Preview Sidebar -->
            <div class="lg:col-span-1 space-y-6">
                <!-- Live Preview -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-eye"></i>
                            Preview Perubahan
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-3 mb-4">
                            <div id="previewIcon" class="w-12 h-12 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center text-white">
                                <i class="{{ old('icon', $kategori->icon ?? 'fas fa-tag') }}"></i>
                            </div>
                            <div>
                                <h4 id="previewName" class="text-lg font-semibold text-gray-900">{{ $kategori->name }}</h4>
                                <p class="text-sm text-gray-500">Kategori Barang</p>
                            </div>
                        </div>
                        <div id="previewDescription" class="text-sm text-gray-600 bg-gray-50 rounded-lg p-3 {{ empty($kategori->description) ? 'hidden' : '' }}">
                            <i class="fas fa-quote-left text-gray-400 mr-1"></i>
                            <span id="previewDescText">{{ $kategori->description ?? 'Deskripsi kategori akan muncul di sini...' }}</span>
                        </div>
                        <div class="mt-4 grid grid-cols-2 gap-3 text-center">
                            <div class="bg-blue-50 rounded-lg p-3">
                                <p class="text-2xl font-bold text-blue-600">{{ rand(5, 50) }}</p>
                                <p class="text-xs text-blue-600">Total Barang</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-3">
                                <p class="text-2xl font-bold text-green-600">Aktif</p>
                                <p class="text-xs text-green-600">Status</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Before/After Comparison -->
                <div id="comparisonCard" class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hidden">
                    <div class="bg-gradient-to-r from-indigo-500 to-purple-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-exchange-alt"></i>
                            Perbandingan
                        </h3>
                    </div>
                    <div class="p-4">
                        <div class="space-y-4">
                            <!-- Name Comparison -->
                            <div id="nameComparison" class="hidden">
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Kategori</label>
                                <div class="mt-2 space-y-2">
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-minus-circle text-red-500 text-sm"></i>
                                            <span class="text-sm text-red-700 font-medium">Sebelum:</span>
                                        </div>
                                        <p class="text-sm text-red-800 mt-1" id="nameOld">{{ $kategori->name }}</p>
                                    </div>
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-plus-circle text-green-500 text-sm"></i>
                                            <span class="text-sm text-green-700 font-medium">Sesudah:</span>
                                        </div>
                                        <p class="text-sm text-green-800 mt-1" id="nameNew">{{ $kategori->name }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Description Comparison -->
                            <div id="descComparison" class="hidden">
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Deskripsi</label>
                                <div class="mt-2 space-y-2">
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-minus-circle text-red-500 text-sm"></i>
                                            <span class="text-sm text-red-700 font-medium">Sebelum:</span>
                                        </div>
                                        <p class="text-sm text-red-800 mt-1" id="descOld">{{ $kategori->description ?? 'Tidak ada deskripsi' }}</p>
                                    </div>
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-plus-circle text-green-500 text-sm"></i>
                                            <span class="text-sm text-green-700 font-medium">Sesudah:</span>
                                        </div>
                                        <p class="text-sm text-green-800 mt-1" id="descNew">{{ $kategori->description ?? 'Tidak ada deskripsi' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Icon Comparison -->
                            <div id="iconComparison" class="hidden">
                                <label class="text-xs font-medium text-gray-500 uppercase tracking-wider">Icon</label>
                                <div class="mt-2 space-y-2">
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-minus-circle text-red-500 text-sm"></i>
                                            <span class="text-sm text-red-700 font-medium">Sebelum:</span>
                                        </div>
                                        <div class="flex items-center gap-2 mt-2">
                                            <div class="w-8 h-8 bg-gray-400 rounded-lg flex items-center justify-center text-white">
                                                <i id="iconOld" class="{{ $kategori->icon ?? 'fas fa-tag' }}"></i>
                                            </div>
                                            <span class="text-sm text-red-800">{{ $kategori->icon ?? 'fas fa-tag' }}</span>
                                        </div>
                                    </div>
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                                        <div class="flex items-center gap-2">
                                            <i class="fas fa-plus-circle text-green-500 text-sm"></i>
                                            <span class="text-sm text-green-700 font-medium">Sesudah:</span>
                                        </div>
                                        <div class="flex items-center gap-2 mt-2">
                                            <div class="w-8 h-8 bg-green-400 rounded-lg flex items-center justify-center text-white">
                                                <i id="iconNew" class="{{ $kategori->icon ?? 'fas fa-tag' }}"></i>
                                            </div>
                                            <span class="text-sm text-green-800" id="iconNewText">{{ $kategori->icon ?? 'fas fa-tag' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="bg-gradient-to-r from-red-500 to-pink-600 px-4 py-3">
                        <h3 class="text-lg font-semibold text-white flex items-center gap-2">
                            <i class="fas fa-bolt"></i>
                            Aksi Cepat
                        </h3>
                    </div>
                    <div class="p-4 space-y-3">
                        <button onclick="previewChanges()" class="w-full flex items-center gap-3 p-3 text-left hover:bg-blue-50 rounded-lg transition-colors duration-200 text-blue-600">
                            <i class="fas fa-eye"></i>
                            <span>Preview Semua Perubahan</span>
                        </button>
                        <button onclick="validateAllFields()" class="w-full flex items-center gap-3 p-3 text-left hover:bg-green-50 rounded-lg transition-colors duration-200 text-green-600">
                            <i class="fas fa-check-double"></i>
                            <span>Validasi Semua Field</span>
                        </button>
                        <button onclick="showAuditTrail()" class="w-full flex items-center gap-3 p-3 text-left hover:bg-purple-50 rounded-lg transition-colors duration-200 text-purple-600">
                            <i class="fas fa-history"></i>
                            <span>Lihat Riwayat Lengkap</span>
                        </button>
                        <button onclick="exportChanges()" class="w-full flex items-center gap-3 p-3 text-left hover:bg-yellow-50 rounded-lg transition-colors duration-200 text-yellow-600">
                            <i class="fas fa-download"></i>
                            <span>Export Log Perubahan</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal -->
<div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="confirmModalContent">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Perubahan</h3>
                    <p class="text-gray-500">Pastikan semua perubahan sudah benar</p>
                </div>
            </div>
            
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-4">
                <p class="text-yellow-800 text-sm">
                    Anda akan menyimpan <strong id="totalChanges">0</strong> perubahan pada kategori ini.
                    Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
            
            <div id="changesList" class="space-y-2 mb-4 max-h-32 overflow-y-auto">
                <!-- Changes will be populated here -->
            </div>
            
            <div class="flex gap-3">
                <button onclick="executeUpdate()" class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-save mr-2"></i>Ya, Simpan
                </button>
                <button onclick="closeModal('confirmModal')" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    Batal
                </button>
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
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Kategori Berhasil Diupdate!</h3>
            <p class="text-gray-600 mb-6">Perubahan telah disimpan dan kategori telah diperbarui dalam sistem.</p>
            <div class="flex gap-3">
                <button onclick="editAnother()" class="flex-1 bg-yellow-600 hover:bg-yellow-700 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>Edit Lagi
                </button>
                <button onclick="goToIndex()" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-list mr-2"></i>Lihat Semua
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Global variables for change tracking
let originalData = {
    name: '{{ $kategori->name }}',
    description: '{{ $kategori->description ?? '' }}',
    icon: '{{ $kategori->icon ?? 'fas fa-tag' }}'
};

let currentChanges = {};
let hasUnsavedChanges = false;

// Initialize form
document.addEventListener('DOMContentLoaded', function() {
    // Initialize character counters
    updateCharCount();
    updateDescCharCount();
    
    // Set up change tracking
    setupChangeTracking();
    
    // Initialize form validation
    validateForm();
    
    // Set up auto-save warning
    setupAutoSaveWarning();
});

// Character count functions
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

// Preview functions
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
        btn.classList.remove('active', 'ring-4', 'ring-yellow-200');
    });
    
    // Add active class to selected icon
    button.classList.add('active', 'ring-4', 'ring-yellow-200');
    
    // Update hidden input
    document.getElementById('selectedIcon').value = iconClass;
    
    // Update preview
    const previewIcon = document.getElementById('previewIcon');
    previewIcon.innerHTML = `<i class="${iconClass}"></i>`;
    
    // Track changes
    trackChanges();
}

// Change tracking functions
function setupChangeTracking() {
    const nameInput = document.getElementById('name');
    const descInput = document.getElementById('description');
    const iconInput = document.getElementById('selectedIcon');
    
    nameInput.addEventListener('input', trackChanges);
    descInput.addEventListener('input', trackChanges);
    iconInput.addEventListener('change', trackChanges);
}

function trackChanges() {
    const currentData = {
        name: document.getElementById('name').value,
        description: document.getElementById('description').value,
        icon: document.getElementById('selectedIcon').value
    };
    
    currentChanges = {};
    let changeCount = 0;
    
    // Check for changes
    Object.keys(originalData).forEach(key => {
        if (originalData[key] !== currentData[key]) {
            currentChanges[key] = {
                old: originalData[key],
                new: currentData[key]
            };
            changeCount++;
        }
    });
    
    hasUnsavedChanges = changeCount > 0;
    
    // Update UI
    updateChangesSummary();
    updateComparisonCard();
    updateChangeStatus(changeCount);
    updatePreview();
    validateForm();
}

function updateChangesSummary() {
    const summaryContainer = document.getElementById('changesSummary');
    
    if (Object.keys(currentChanges).length === 0) {
        summaryContainer.innerHTML = `
            <div class="text-center text-gray-500 py-4">
                <i class="fas fa-info-circle text-2xl mb-2"></i>
                <p class="text-sm">Belum ada perubahan</p>
                <p class="text-xs text-gray-400">Mulai edit untuk melihat perubahan</p>
            </div>
        `;
        return;
    }
    
    let summaryHTML = '';
    Object.keys(currentChanges).forEach(key => {
        const change = currentChanges[key];
        const fieldName = key === 'name' ? 'Nama' : key === 'description' ? 'Deskripsi' : 'Icon';
        
        summaryHTML += `
            <div class="flex items-start gap-3 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                <div class="w-6 h-6 bg-yellow-100 rounded-full flex items-center justify-center flex-shrink-0 mt-0.5">
                    <i class="fas fa-edit text-yellow-600 text-xs"></i>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-yellow-800">${fieldName} Diubah</p>
                    <p class="text-xs text-yellow-600 mt-1">
                        ${change.old || 'Kosong'} → ${change.new || 'Kosong'}
                    </p>
                </div>
            </div>
        `;
    });
    
    summaryContainer.innerHTML = summaryHTML;
}

function updateComparisonCard() {
    const comparisonCard = document.getElementById('comparisonCard');
    
    if (Object.keys(currentChanges).length === 0) {
        comparisonCard.classList.add('hidden');
        return;
    }
    
    comparisonCard.classList.remove('hidden');
    
    // Update name comparison
    if (currentChanges.name) {
        document.getElementById('nameComparison').classList.remove('hidden');
        document.getElementById('nameOld').textContent = currentChanges.name.old;
        document.getElementById('nameNew').textContent = currentChanges.name.new;
    } else {
        document.getElementById('nameComparison').classList.add('hidden');
    }
    
    // Update description comparison
    if (currentChanges.description) {
        document.getElementById('descComparison').classList.remove('hidden');
        document.getElementById('descOld').textContent = currentChanges.description.old || 'Tidak ada deskripsi';
        document.getElementById('descNew').textContent = currentChanges.description.new || 'Tidak ada deskripsi';
    } else {
        document.getElementById('descComparison').classList.add('hidden');
    }
    
    // Update icon comparison
    if (currentChanges.icon) {
        document.getElementById('iconComparison').classList.remove('hidden');
        document.getElementById('iconOld').className = currentChanges.icon.old;
        document.getElementById('iconNew').className = currentChanges.icon.new;
        document.getElementById('iconNewText').textContent = currentChanges.icon.new;
    } else {
        document.getElementById('iconComparison').classList.add('hidden');
    }
}

function updateChangeStatus(changeCount) {
    const changeStatus = document.getElementById('changeStatus');
    const changeCountSpan = document.getElementById('changeCount');
    
    if (changeCount > 0) {
        changeStatus.classList.remove('hidden');
        changeCountSpan.textContent = changeCount;
    } else {
        changeStatus.classList.add('hidden');
    }
}

// Form validation
function validateForm() {
    const name = document.getElementById('name').value.trim();
    const submitBtn = document.getElementById('submitBtn');
    const validationStatus = document.getElementById('validationStatus');
    
    if (name.length >= 2 && hasUnsavedChanges) {
        submitBtn.disabled = false;
        submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        validationStatus.classList.remove('hidden');
    } else {
        submitBtn.disabled = true;
        submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        validationStatus.classList.add('hidden');
    }
}

// Form actions
function resetForm() {
    if (!hasUnsavedChanges) {
        alert('Tidak ada perubahan untuk direset');
        return;
    }
    
    if (confirm('Yakin ingin mereset semua perubahan?')) {
        document.getElementById('name').value = originalData.name;
        document.getElementById('description').value = originalData.description;
        document.getElementById('selectedIcon').value = originalData.icon;
        
        // Reset icon selection
        document.querySelectorAll('.icon-option').forEach(btn => {
            btn.classList.remove('active', 'ring-4', 'ring-yellow-200');
        });
        
        const correctIcon = document.querySelector(`[onclick*="${originalData.icon}"]`);
        if (correctIcon) {
            correctIcon.classList.add('active', 'ring-4', 'ring-yellow-200');
        }
        
        // Reset preview
        document.getElementById('previewIcon').innerHTML = `<i class="${originalData.icon}"></i>`;
        
        // Reset tracking
        currentChanges = {};
        hasUnsavedChanges = false;
        
        // Update UI
        updateChangesSummary();
        updateComparisonCard();
        updateChangeStatus(0);
        updatePreview();
        updateCharCount();
        updateDescCharCount();
        validateForm();
    }
}

// Form submission
document.getElementById('editCategoryForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if (!hasUnsavedChanges) {
        alert('Tidak ada perubahan untuk disimpan');
        return;
    }
    
    showConfirmModal();
});

function showConfirmModal() {
    const modal = document.getElementById('confirmModal');
    const content = document.getElementById('confirmModalContent');
    const totalChanges = document.getElementById('totalChanges');
    const changesList = document.getElementById('changesList');
    
    totalChanges.textContent = Object.keys(currentChanges).length;
    
    // Populate changes list
    let changesHTML = '';
    Object.keys(currentChanges).forEach(key => {
        const change = currentChanges[key];
        const fieldName = key === 'name' ? 'Nama' : key === 'description' ? 'Deskripsi' : 'Icon';
        
        changesHTML += `
            <div class="text-sm text-gray-600">
                <strong>${fieldName}:</strong> ${change.old || 'Kosong'} → ${change.new || 'Kosong'}
            </div>
        `;
    });
    
    changesList.innerHTML = changesHTML;
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function executeUpdate() {
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const submitLoader = document.getElementById('submitLoader');
    
    submitBtn.disabled = true;
    submitText.textContent = 'Menyimpan...';
    submitLoader.classList.remove('hidden');
    
    closeModal('confirmModal');
    
    // Submit the form
    document.getElementById('editCategoryForm').submit();
}

// Modal functions
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    const content = document.getElementById(modalId + 'Content');
    
    modal.classList.remove('hidden');
    setTimeout(() => {
        content.classList.remove('scale-95', 'opacity-0');
        content.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    const content = document.getElementById(modalId + 'Content');
    
    content.classList.remove('scale-100', 'opacity-100');
    content.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Quick actions
function previewChanges() {
    if (Object.keys(currentChanges).length === 0) {
        alert('Tidak ada perubahan untuk dipreview');
        return;
    }
    
    let previewText = 'Preview Perubahan:\n\n';
    Object.keys(currentChanges).forEach(key => {
        const change = currentChanges[key];
        const fieldName = key === 'name' ? 'Nama' : key === 'description' ? 'Deskripsi' : 'Icon';
        previewText += `${fieldName}: ${change.old || 'Kosong'} → ${change.new || 'Kosong'}\n`;
    });
    
    alert(previewText);
}

function validateAllFields() {
    const name = document.getElementById('name').value.trim();
    let errors = [];
    
    if (name.length < 2) {
        errors.push('Nama kategori minimal 2 karakter');
    }
    
    if (name.length > 100) {
        errors.push('Nama kategori maksimal 100 karakter');
    }
    
    const description = document.getElementById('description').value;
    if (description.length > 500) {
        errors.push('Deskripsi maksimal 500 karakter');
    }
    
    if (errors.length > 0) {
        alert('Validasi gagal:\n' + errors.join('\n'));
    } else {
        alert('Semua field valid!');
    }
}

function showAuditTrail() {
    alert('Fitur audit trail akan ditampilkan di sini');
}

function exportChanges() {
    if (Object.keys(currentChanges).length === 0) {
        alert('Tidak ada perubahan untuk diexport');
        return;
    }
    
    const exportData = {
        kategori_id: {{ $kategori->id }},
        kategori_name: '{{ $kategori->name }}',
        timestamp: new Date().toISOString(),
        changes: currentChanges,
        user: '{{ Auth::user()->name ?? 'Admin' }}'
    };
    
    const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `kategori_changes_${Date.now()}.json`;
    a.click();
    window.URL.revokeObjectURL(url);
}

// Success modal actions
function editAnother() {
    window.location.reload();
}

function goToIndex() {
    window.location.href = '{{ route("kategori.index") }}';
}

// Auto-save warning
function setupAutoSaveWarning() {
    window.addEventListener('beforeunload', function(e) {
        if (hasUnsavedChanges) {
            e.preventDefault();
            e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Yakin ingin meninggalkan halaman?';
        }
    });
}

// Keyboard shortcuts
document.addEventListener('keydown', function(e) {
    if (e.ctrlKey && e.key === 's') {
        e.preventDefault();
        if (!document.getElementById('submitBtn').disabled) {
            showConfirmModal();
        }
    }
    
    if (e.ctrlKey && e.key === 'z') {
        e.preventDefault();
        resetForm();
    }
    
    if (e.key === 'Escape') {
        closeModal('confirmModal');
        closeModal('successModal');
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
    @keyframes pulse {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.5; }
    }
    .animate-pulse {
        animation: pulse 2s infinite;
    }
`;
document.head.appendChild(style);
</script>
@endsection
