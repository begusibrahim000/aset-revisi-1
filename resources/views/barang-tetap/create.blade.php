@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('barangTetap.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-blue-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Tambah Barang Tetap</h1>
                <p class="text-gray-600 mt-1">Buat aset tetap baru untuk sistem inventaris</p>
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
                        <p class="font-semibold text-gray-800">Informasi Barang Tetap</p>
                        <p class="text-gray-500 text-sm">Lengkapi detail aset tetap</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 5-8 menit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-3">
            <form id="barangForm" action="{{ route('barangTetap.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                
                <!-- Section 1: Informasi Dasar -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-purple-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-600 p-2 rounded-lg">
                                <i class="fas fa-info-circle text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Informasi Dasar</h2>
                                <p class="text-gray-600 text-sm">Data utama barang tetap</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Kode & Nama -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="kode" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-barcode text-blue-600"></i>
                                        <span>Kode Barang</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="kode"
                                       name="kode"
                                       value="{{ old('kode') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('kode') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Contoh: BRG-001, AST-2024-001"
                                       required>
                                @error('kode')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <div>
                                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-tag text-blue-600"></i>
                                        <span>Nama Barang</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="nama"
                                       name="nama"
                                       value="{{ old('nama') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('nama') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Masukkan nama barang"
                                       required>
                                @error('nama')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Kategori & Klasifikasi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-green-50 to-blue-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-green-600 p-2 rounded-lg">
                                <i class="fas fa-tags text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Kategori & Klasifikasi</h2>
                                <p class="text-gray-600 text-sm">Pengelompokan dan identifikasi barang</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Kategori -->
                            <div>
                                <label for="kategori_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-folder text-green-600"></i>
                                        <span>Kategori</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <select id="kategori_id"
                                        name="kategori_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('kategori_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $item)
                                        <option value="{{ $item->id }}" {{ old('kategori_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kategori_id')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <!-- Brand -->
                            <div>
                                <label for="brand_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-award text-green-600"></i>
                                        <span>Brand</span>
                                    </div>
                                </label>
                                <select id="brand_id"
                                        name="brand_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Pilih Brand</option>
                                    @foreach($brands as $item)
                                        <option value="{{ $item->id }}" {{ old('brand_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tipe -->
                            <div>
                                <label for="tipe_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-list text-green-600"></i>
                                        <span>Tipe</span>
                                    </div>
                                </label>
                                <select id="tipe_id"
                                        name="tipe_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Pilih Tipe</option>
                                    @foreach($tipes as $item)
                                        <option value="{{ $item->id }}" {{ old('tipe_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Supplier -->
                            <div>
                                <label for="supplier_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-truck text-green-600"></i>
                                        <span>Supplier</span>
                                    </div>
                                </label>
                                <select id="supplier_id"
                                        name="supplier_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Pilih Supplier</option>
                                    @foreach($suppliers as $item)
                                        <option value="{{ $item->id }}" {{ old('supplier_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Lokasi & Status -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-600 p-2 rounded-lg">
                                <i class="fas fa-map-marker-alt text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Lokasi & Status</h2>
                                <p class="text-gray-600 text-sm">Penempatan dan kondisi barang</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Lokasi -->
                            <div>
                                <label for="lokasi_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-building text-orange-600"></i>
                                        <span>Lokasi</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <select id="lokasi_id"
                                        name="lokasi_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('lokasi_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($lokasis as $item)
                                        <option value="{{ $item->id }}" {{ old('lokasi_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('lokasi_id')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <!-- Kondisi -->
                            <div>
                                <label for="kondisi_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-clipboard-check text-orange-600"></i>
                                        <span>Kondisi</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <select id="kondisi_id"
                                        name="kondisi_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('kondisi_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Kondisi</option>
                                    @foreach($kondisis as $item)
                                        <option value="{{ $item->id }}" {{ old('kondisi_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('kondisi_id')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                            
                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-flag text-orange-600"></i>
                                        <span>Status Barang</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <select id="status"
                                        name="status"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('status') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Status</option>
                                    <option value="ready" {{ old('status') == 'ready' ? 'selected' : '' }}>Ready</option>
                                    <option value="dipinjam" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="rusak" {{ old('status') == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                    <option value="perbaikan" {{ old('status') == 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
                                    <option value="perawatan" {{ old('status') == 'perawatan' ? 'selected' : '' }}>Perawatan</option>
                                    <option value="hilang" {{ old('status') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                                </select>
                                @error('status')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>
                        
                        <!-- Pemilik Aset -->
                        <div>
                            <label for="pemilik_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-user-tie text-orange-600"></i>
                                    <span>Pemilik Aset</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="pemilik_id"
                                    name="pemilik_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('pemilik_id') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">Pilih Pemilik</option>
                                @foreach($pemiliks as $item)
                                    <option value="{{ $item->id }}" {{ old('pemilik_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pemilik_id')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Section 4: Detail Teknis -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-pink-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <i class="fas fa-cogs text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Detail Teknis</h2>
                                <p class="text-gray-600 text-sm">Spesifikasi dan informasi tambahan</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Serial Number -->
                            <div>
                                <label for="serial_number" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-hashtag text-purple-600"></i>
                                        <span>Serial Number</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="serial_number"
                                       name="serial_number"
                                       value="{{ old('serial_number') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       placeholder="SN123456789">
                            </div>
                            
                            <!-- Warna -->
                            <div>
                                <label for="warna" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-palette text-purple-600"></i>
                                        <span>Warna</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="warna"
                                       name="warna"
                                       value="{{ old('warna') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       placeholder="Hitam, Putih, Silver">
                            </div>
                            
                            <!-- Tahun Perolehan -->
                            <div>
                                <label for="tahun_perolehan" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar text-purple-600"></i>
                                        <span>Tahun Perolehan</span>
                                    </div>
                                </label>
                                <input type="number"
                                       id="tahun_perolehan"
                                       name="tahun_perolehan"
                                       value="{{ old('tahun_perolehan') }}"
                                       min="1900"
                                       max="{{ date('Y') + 1 }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       placeholder="{{ date('Y') }}">
                            </div>
                        </div>
                        
                        <!-- Harga Beli -->
                        <div>
                            <label for="harga_beli" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-money-bill text-purple-600"></i>
                                    <span>Harga Beli</span>
                                </div>
                            </label>
                            <div class="relative">
                                <span class="absolute left-4 top-3.5 text-gray-500">Rp</span>
                                <input type="number"
                                       id="harga_beli"
                                       name="harga_beli"
                                       value="{{ old('harga_beli') }}"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       placeholder="0">
                            </div>
                        </div>
                        
                        <!-- Deskripsi -->
                        <div>
                            <label for="deskripsi" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-align-left text-purple-600"></i>
                                    <span>Deskripsi</span>
                                </div>
                            </label>
                            <textarea id="deskripsi"
                                      name="deskripsi"
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 resize-none"
                                      placeholder="Deskripsi detail barang, spesifikasi, atau catatan khusus...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 5: Upload Foto -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-blue-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-indigo-600 p-2 rounded-lg">
                                <i class="fas fa-camera text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Upload Foto</h2>
                                <p class="text-gray-600 text-sm">Dokumentasi visual barang</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-blue-400 transition-colors">
                            <div id="upload-area" class="space-y-4">
                                <div class="bg-gray-100 p-4 rounded-full w-16 h-16 mx-auto flex items-center justify-center">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-gray-700">Klik untuk upload foto</p>
                                    <p class="text-gray-500 text-sm">atau drag & drop file di sini</p>
                                </div>
                                <div class="text-xs text-gray-400">
                                    <p>Format: JPG, JPEG, PNG</p>
                                    <p>Maksimal: 2MB</p>
                                </div>
                            </div>
                            <input type="file"
                                   id="foto"
                                   name="foto"
                                   accept="image/*"
                                   class="hidden">
                        </div>
                        <div id="preview-container" class="mt-4 hidden">
                            <div class="relative inline-block">
                                <img id="preview-image" class="w-32 h-32 object-cover rounded-xl border-2 border-gray-200">
                                <button type="button" id="remove-image" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-600 transition-colors">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-blue-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan Barang Tetap</span>
                        </button>
                        
                        <button type="button"
                                id="resetBtn"
                                class="group bg-yellow-100 text-yellow-700 px-8 py-3 rounded-xl font-semibold hover:bg-yellow-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Form</span>
                        </button>
                        
                        <a href="{{ route('barangTetap.index') }}"
                           class="group bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-yellow-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips Pengisian</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 text-blue-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Kode Unik</p>
                            <p class="text-gray-600 text-xs mt-1">Gunakan kode yang mudah diingat dan konsisten</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-green-100 text-green-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Data Master</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan data master sudah lengkap sebelum input</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Foto Berkualitas</p>
                            <p class="text-gray-600 text-xs mt-1">Upload foto yang jelas untuk identifikasi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Required Fields -->
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-red-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <h3 class="font-bold text-red-800">Field Wajib</h3>
                </div>
                
                <div class="space-y-2 text-sm text-red-700">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Kode Barang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Nama Barang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Kategori</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Lokasi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Kondisi</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Status Barang</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Pemilik Aset</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-blue-600 to-purple-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Sistem</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-blue-100">Total Barang</span>
                        <span class="font-bold text-xl">{{ $totalBarang ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-100">Kategori</span>
                        <span class="font-bold text-xl">{{ $kategoris->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-blue-100">Lokasi</span>
                        <span class="font-bold text-xl">{{ $lokasis->count() }}</span>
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
                    <p class="font-semibold text-gray-800">Menyimpan Barang Tetap...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const barangForm = document.getElementById('barangForm');
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        // File upload handling
        const uploadArea = document.getElementById('upload-area');
        const fileInput = document.getElementById('foto');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');
        const removeImageBtn = document.getElementById('remove-image');

        // Upload area click
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        // File input change
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Validate file size (2MB)
                if (file.size > 2 * 1024 * 1024) {
                    showNotification('Ukuran file terlalu besar! Maksimal 2MB', 'error');
                    return;
                }
                
                // Validate file type
                if (!file.type.startsWith('image/')) {
                    showNotification('File harus berupa gambar!', 'error');
                    return;
                }
                
                // Show preview
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                    uploadArea.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        // Remove image
        removeImageBtn.addEventListener('click', function() {
            fileInput.value = '';
            previewContainer.classList.add('hidden');
            uploadArea.classList.remove('hidden');
        });

        // Drag and drop
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('border-blue-400', 'bg-blue-50');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('border-blue-400', 'bg-blue-50');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('border-blue-400', 'bg-blue-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
            }
        });

        // Form validation
        function validateForm() {
            const requiredFields = ['kode', 'nama', 'kategori_id', 'lokasi_id', 'kondisi_id', 'status', 'pemilik_id'];
            let isValid = true;
            
            requiredFields.forEach(fieldName => {
                const field = document.getElementById(fieldName);
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                } else {
                    field.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });
            
            return isValid;
        }

        // Form submission
        barangForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                showNotification('Mohon lengkapi semua field yang wajib diisi!', 'error');
                return;
            }
            
            // Show loading
            loadingOverlay.classList.remove('hidden');
            
            // Submit form
            setTimeout(() => {
                this.submit();
            }, 1000);
        });

        // Reset form
        resetBtn.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang sudah diisi akan hilang.')) {
                barangForm.reset();
                removeImageBtn.click();
                
                // Remove validation classes
                document.querySelectorAll('.border-red-300').forEach(el => {
                    el.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                });
                
                showNotification('Form berhasil direset', 'success');
            }
        });

        // Real-time validation
        document.querySelectorAll('input[required], select[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                } else {
                    this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });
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

        // Auto-focus first field
        document.getElementById('kode').focus();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                barangForm.dispatchEvent(new Event('submit'));
            }
            
            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }
            
            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('barangTetap.index') }}";
            }
        });

        // Format currency input
        document.getElementById('harga_beli').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            e.target.value = value;
        });

        // Auto-generate kode suggestion
        document.getElementById('kategori_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const kategoriName = selectedOption.text;
                const prefix = kategoriName.substring(0, 3).toUpperCase();
                const year = new Date().getFullYear();
                const suggestion = `${prefix}-${year}-001`;
                
                const kodeField = document.getElementById('kode');
                if (!kodeField.value) {
                    kodeField.value = suggestion;
                    kodeField.focus();
                    kodeField.setSelectionRange(kodeField.value.length, kodeField.value.length);
                }
            }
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
        
        /* Upload area hover effect */
        #upload-area:hover {
            background-color: #f8fafc;
        }
    </style>
@endsection
