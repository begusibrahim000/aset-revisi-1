@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('barangTetap.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-blue-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Barang Tetap</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi "{{ $barang->nama }}"</p>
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
                        <p class="font-semibold text-gray-800">Edit Barang Tetap</p>
                        <p class="text-gray-500 text-sm">Modifikasi informasi aset yang sudah ada</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-4 text-sm text-gray-500">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-calendar"></i>
                        <span>Dibuat: {{ $barang->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock"></i>
                        <span>Update: {{ $barang->updated_at->format('d M Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-3">
            <form id="barangForm" action="{{ route('barangTetap.update', $barang->id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf 
                @method('PUT')
                
                <!-- Current Info Card -->
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-6">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-blue-100 p-2 rounded-lg">
                            <i class="fas fa-info-circle text-blue-600"></i>
                        </div>
                        <h3 class="font-semibold text-blue-800">Informasi Saat Ini</h3>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex items-center space-x-3">
                            <div class="bg-gradient-to-br from-blue-500 to-purple-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                {{ strtoupper(substr($barang->nama, 0, 2)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $barang->nama }}</p>
                                <p class="text-gray-500 text-sm">{{ $barang->kode }}</p>
                            </div>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Kategori</p>
                            <p class="font-medium text-gray-800">{{ $barang->kategori->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Lokasi</p>
                            <p class="font-medium text-gray-800">{{ $barang->lokasi->name ?? '-' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Section 1: Informasi Dasar -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-orange-50">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="bg-yellow-600 p-2 rounded-lg">
                                    <i class="fas fa-info-circle text-white"></i>
                                </div>
                                <div>
                                    <h2 class="text-xl font-bold text-gray-800">Informasi Dasar</h2>
                                    <p class="text-gray-600 text-sm">Perbarui data utama barang tetap</p>
                                </div>
                            </div>
                            <div class="bg-white p-2 rounded-lg shadow-sm">
                                <span class="text-xs font-medium text-gray-500">ID: #{{ str_pad($barang->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Kode & Nama -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="kode" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-barcode text-yellow-600"></i>
                                        <span>Kode Barang</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="kode"
                                       name="kode"
                                       value="{{ old('kode', $barang->kode) }}"
                                       data-original="{{ $barang->kode }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('kode') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Contoh: BRG-001, AST-2024-001"
                                       required>
                                @error('kode')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                                <div id="kode-change" class="mt-2 hidden">
                                    <div class="flex items-center space-x-2 text-orange-600 text-sm">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <span>Kode akan diubah dari "<span class="font-medium">{{ $barang->kode }}</span>" menjadi "<span id="kode-new" class="font-medium"></span>"</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div>
                                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-tag text-yellow-600"></i>
                                        <span>Nama Barang</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="nama"
                                       name="nama"
                                       value="{{ old('nama', $barang->nama) }}"
                                       data-original="{{ $barang->nama }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('nama') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Masukkan nama barang"
                                       required>
                                @error('nama')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                                <div id="nama-change" class="mt-2 hidden">
                                    <div class="flex items-center space-x-2 text-orange-600 text-sm">
                                        <i class="fas fa-exclamation-triangle"></i>
                                        <span>Nama akan diubah dari "<span class="font-medium">{{ $barang->nama }}</span>" menjadi "<span id="nama-new" class="font-medium"></span>"</span>
                                    </div>
                                </div>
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
                                <p class="text-gray-600 text-sm">Perbarui pengelompokan dan identifikasi barang</p>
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
                                        data-original="{{ $barang->kategori_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('kategori_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Kategori</option>
                                    @foreach($kategoris as $item)
                                        <option value="{{ $item->id }}" {{ (old('kategori_id', $barang->kategori_id) == $item->id) ? 'selected' : '' }}>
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
                                        data-original="{{ $barang->brand_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Pilih Brand (Opsional)</option>
                                    @foreach($brands as $item)
                                        <option value="{{ $item->id }}" {{ (old('brand_id', $barang->brand_id) == $item->id) ? 'selected' : '' }}>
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
                                        data-original="{{ $barang->tipe_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Pilih Tipe (Opsional)</option>
                                    @foreach($tipes as $item)
                                        <option value="{{ $item->id }}" {{ (old('tipe_id', $barang->tipe_id) == $item->id) ? 'selected' : '' }}>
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
                                        data-original="{{ $barang->supplier_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200">
                                    <option value="">Pilih Supplier (Opsional)</option>
                                    @foreach($suppliers as $item)
                                        <option value="{{ $item->id }}" {{ (old('supplier_id', $barang->supplier_id) == $item->id) ? 'selected' : '' }}>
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
                                <p class="text-gray-600 text-sm">Perbarui penempatan dan kondisi barang</p>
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
                                        data-original="{{ $barang->lokasi_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('lokasi_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Lokasi</option>
                                    @foreach($lokasis as $item)
                                        <option value="{{ $item->id }}" {{ (old('lokasi_id', $barang->lokasi_id) == $item->id) ? 'selected' : '' }}>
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
                                        data-original="{{ $barang->kondisi_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('kondisi_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Kondisi</option>
                                    @foreach($kondisis as $item)
                                        <option value="{{ $item->id }}" {{ (old('kondisi_id', $barang->kondisi_id) == $item->id) ? 'selected' : '' }}>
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
                                        data-original="{{ $barang->pemilik_id }}"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('pemilik_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Pemilik</option>
                                    @foreach($pemiliks as $item)
                                        <option value="{{ $item->id }}" {{ (old('pemilik_id', $barang->pemilik_id) == $item->id) ? 'selected' : '' }}>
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
                        
                        <!-- Status Barang -->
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
                                    data-original="{{ $barang->status }}"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('status') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">Pilih Status</option>
                                <option value="ready" {{ (old('status', $barang->status) == 'ready') ? 'selected' : '' }}>Ready</option>
                                <option value="dipinjam" {{ (old('status', $barang->status) == 'dipinjam') ? 'selected' : '' }}>Dipinjam</option>
                                <option value="rusak" {{ (old('status', $barang->status) == 'rusak') ? 'selected' : '' }}>Rusak</option>
                                <option value="perbaikan" {{ (old('status', $barang->status) == 'perbaikan') ? 'selected' : '' }}>Perbaikan</option>
                                <option value="perawatan" {{ (old('status', $barang->status) == 'perawatan') ? 'selected' : '' }}>Perawatan</option>
                                <option value="hilang" {{ (old('status', $barang->status) == 'hilang') ? 'selected' : '' }}>Hilang</option>
                            </select>
                            @error('status')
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
                                <p class="text-gray-600 text-sm">Perbarui spesifikasi dan informasi tambahan</p>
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
                                       value="{{ old('serial_number', $barang->serial_number) }}"
                                       data-original="{{ $barang->serial_number }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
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
                                       value="{{ old('warna', $barang->warna) }}"
                                       data-original="{{ $barang->warna }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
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
                                       value="{{ old('tahun_perolehan', $barang->tahun_perolehan) }}"
                                       data-original="{{ $barang->tahun_perolehan }}"
                                       min="1900"
                                       max="{{ date('Y') + 1 }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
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
                                       value="{{ old('harga_beli', $barang->harga_beli) }}"
                                       data-original="{{ $barang->harga_beli }}"
                                       class="w-full pl-12 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200"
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
                                      data-original="{{ $barang->deskripsi }}"
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 resize-none"
                                      placeholder="Deskripsi detail barang, spesifikasi, atau catatan khusus...">{{ old('deskripsi', $barang->deskripsi) }}</textarea>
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
                                <h2 class="text-xl font-bold text-gray-800">Update Foto</h2>
                                <p class="text-gray-600 text-sm">Ganti atau perbarui foto barang (opsional)</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        @if($barang->foto)
                            <!-- Current Photo -->
                            <div class="mb-6">
                                <h3 class="font-semibold text-gray-700 mb-3 flex items-center space-x-2">
                                    <i class="fas fa-image text-indigo-600"></i>
                                    <span>Foto Saat Ini</span>
                                </h3>
                                <div class="relative inline-block">
                                    <img src="{{ asset('storage/foto_barang/' . $barang->foto) }}" 
                                         alt="Current photo" 
                                         class="w-32 h-32 object-cover rounded-xl border-2 border-gray-200 shadow-sm">
                                    <div class="absolute inset-0 bg-black bg-opacity-0 hover:bg-opacity-20 transition-all duration-200 rounded-xl flex items-center justify-center">
                                        <i class="fas fa-search-plus text-white opacity-0 hover:opacity-100 transition-opacity"></i>
                                    </div>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Upload New Photo -->
                        <div class="border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-yellow-400 transition-colors">
                            <div id="upload-area" class="space-y-4">
                                <div class="bg-gray-100 p-4 rounded-full w-16 h-16 mx-auto flex items-center justify-center">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-gray-700">
                                        {{ $barang->foto ? 'Klik untuk ganti foto' : 'Klik untuk upload foto' }}
                                    </p>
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
                            <h3 class="font-semibold text-gray-700 mb-3 flex items-center space-x-2">
                                <i class="fas fa-eye text-indigo-600"></i>
                                <span>Preview Foto Baru</span>
                            </h3>
                            <div class="relative inline-block">
                                <img id="preview-image" class="w-32 h-32 object-cover rounded-xl border-2 border-yellow-300">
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
                                class="group bg-gradient-to-r from-yellow-600 to-orange-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-yellow-700 hover:to-orange-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Update Barang Tetap</span>
                        </button>
                        
                        <button type="button"
                                id="resetBtn"
                                class="group bg-blue-100 text-blue-700 px-8 py-3 rounded-xl font-semibold hover:bg-blue-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Perubahan</span>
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
            <!-- Barang Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-info-circle text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Informasi Barang</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">ID Barang</span>
                        <span class="font-semibold text-gray-800">#{{ str_pad($barang->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Dibuat</span>
                        <span class="font-semibold text-gray-800">{{ $barang->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Terakhir Update</span>
                        <span class="font-semibold text-gray-800">{{ $barang->updated_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 text-sm">Status</span>
                        <span class="bg-{{ $barang->status == 'ready' ? 'green' : ($barang->status == 'dipinjam' ? 'yellow' : 'red') }}-100 text-{{ $barang->status == 'ready' ? 'green' : ($barang->status == 'dipinjam' ? 'yellow' : 'red') }}-700 px-2 py-1 rounded-full text-xs font-medium">{{ ucfirst($barang->status) }}</span>
                    </div>
                </div>
            </div>

            <!-- Change Tracker -->
            <div id="changeTracker" class="bg-orange-50 border border-orange-200 rounded-2xl p-6 hidden">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-orange-800">Perubahan Terdeteksi</h3>
                </div>
                
                <div id="changeList" class="space-y-2 text-sm text-orange-700">
                    <!-- Changes will be populated here -->
                </div>
            </div>

            <!-- Warning Card -->
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-red-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <h3 class="font-bold text-red-800">Peringatan</h3>
                </div>
                
                <div class="space-y-3 text-sm text-red-700">
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Perubahan data akan mempengaruhi riwayat dan laporan</p>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Pastikan data baru sudah benar sebelum menyimpan</p>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Perubahan akan tercatat dalam log sistem</p>
                    </div>
                </div>
            </div>

            <!-- Usage Stats -->
            <div class="bg-gradient-to-br from-purple-600 to-blue-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Barang</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-purple-100">Kategori Sama</span>
                        <span class="font-bold text-xl">{{ $kategoriCount ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-purple-100">Lokasi Sama</span>
                        <span class="font-bold text-xl">{{ $lokasiCount ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-purple-100">Total Edit</span>
                        <span class="font-bold text-xl">{{ $editCount ?? 0 }}</span>
                    </div>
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
                        <h3 class="text-lg font-bold text-gray-800">Konfirmasi Update</h3>
                        <p class="text-gray-600 text-sm">Pastikan perubahan sudah benar</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl mb-6">
                    <p class="text-gray-700 mb-2">Anda akan mengupdate barang:</p>
                    <p class="font-bold text-gray-800">{{ $barang->nama }}</p>
                    <p class="text-gray-600 text-sm">Kode: {{ $barang->kode }}</p>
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
                    <p class="font-semibold text-gray-800">Mengupdate Barang Tetap...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const barangForm = document.getElementById('barangForm');
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const confirmModal = document.getElementById('confirmModal');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const changeTracker = document.getElementById('changeTracker');
        const changeList = document.getElementById('changeList');
        
        // File upload handling (same as create form)
        const uploadArea = document.getElementById('upload-area');
        const fileInput = document.getElementById('foto');
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');
        const removeImageBtn = document.getElementById('remove-image');

        // Track changes
        const originalValues = {};
        const changedFields = new Set();

        // Initialize original values
        document.querySelectorAll('input, select, textarea').forEach(field => {
            if (field.dataset.original !== undefined) {
                originalValues[field.name] = field.dataset.original;
            }
        });

        // Change tracking
        function trackChanges() {
            changedFields.clear();
            let hasChanges = false;

            document.querySelectorAll('input, select, textarea').forEach(field => {
                if (field.dataset.original !== undefined) {
                    const currentValue = field.value;
                    const originalValue = field.dataset.original || '';
                    
                    if (currentValue !== originalValue) {
                        changedFields.add(field.name);
                        hasChanges = true;
                        
                        // Show individual change indicators
                        const changeIndicator = document.getElementById(field.name + '-change');
                        if (changeIndicator) {
                            changeIndicator.classList.remove('hidden');
                            const newSpan = document.getElementById(field.name + '-new');
                            if (newSpan) {
                                newSpan.textContent = currentValue;
                            }
                        }
                    } else {
                        // Hide individual change indicators
                        const changeIndicator = document.getElementById(field.name + '-change');
                        if (changeIndicator) {
                            changeIndicator.classList.add('hidden');
                        }
                    }
                }
            });

            // Update change tracker
            if (hasChanges) {
                updateChangeTracker();
                changeTracker.classList.remove('hidden');
            } else {
                changeTracker.classList.add('hidden');
            }

            // Update submit button
            updateSubmitButton(hasChanges);
        }

        function updateChangeTracker() {
            changeList.innerHTML = '';
            changedFields.forEach(fieldName => {
                const field = document.querySelector(`[name="${fieldName}"]`);
                if (field) {
                    const label = field.closest('div').querySelector('label span:not(.text-red-500)').textContent;
                    const changeItem = document.createElement('div');
                    changeItem.className = 'flex items-center space-x-2';
                    changeItem.innerHTML = `
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>${label} akan diubah</span>
                    `;
                    changeList.appendChild(changeItem);
                }
            });
        }

        function updateSubmitButton(hasChanges) {
            if (hasChanges) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
        }

        // Add event listeners for change tracking
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('input', trackChanges);
            field.addEventListener('change', trackChanges);
        });

        // File upload handling (same as create)
        uploadArea.addEventListener('click', () => {
            fileInput.click();
        });

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    showNotification('Ukuran file terlalu besar! Maksimal 2MB', 'error');
                    return;
                }
                
                if (!file.type.startsWith('image/')) {
                    showNotification('File harus berupa gambar!', 'error');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        });

        removeImageBtn.addEventListener('click', function() {
            fileInput.value = '';
            previewContainer.classList.add('hidden');
        });

        // Form submission with confirmation
        barangForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (changedFields.size === 0 && !fileInput.files.length) {
                showNotification('Tidak ada perubahan yang dilakukan!', 'warning');
                return;
            }
            
            confirmModal.classList.remove('hidden');
        });

        function closeConfirmModal() {
            confirmModal.classList.add('hidden');
        }

        function executeUpdate() {
            confirmModal.classList.add('hidden');
            loadingOverlay.classList.remove('hidden');
            
            setTimeout(() => {
                barangForm.submit();
            }, 1000);
        }

        // Reset form
        resetBtn.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mereset semua perubahan?')) {
                // Reset all fields to original values
                document.querySelectorAll('input, select, textarea').forEach(field => {
                    if (field.dataset.original !== undefined) {
                        field.value = field.dataset.original;
                    }
                });
                
                // Reset file input
                fileInput.value = '';
                previewContainer.classList.add('hidden');
                
                // Re-track changes
                trackChanges();
                
                showNotification('Perubahan berhasil direset', 'success');
            }
        });

        // Notification function (same as create)
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full`;
            
            const colors = {
                error: 'bg-red-100 border-l-4 border-red-500 text-red-700',
                warning: 'bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700',
                success: 'bg-green-100 border-l-4 border-green-500 text-green-700',
                info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-700'
            };
            
            const icons = {
                error: 'fas fa-exclamation-circle',
                warning: 'fas fa-exclamation-triangle',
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
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Initialize
        trackChanges();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                if (!submitBtn.disabled) {
                    barangForm.dispatchEvent(new Event('submit'));
                }
            }
            
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }
            
            if (e.key === 'Escape') {
                if (!confirmModal.classList.contains('hidden')) {
                    closeConfirmModal();
                } else {
                    window.location.href = "{{ route('barangTetap.index') }}";
                }
            }
        });

        // Drag and drop for file upload
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            uploadArea.classList.add('border-yellow-400', 'bg-yellow-50');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('border-yellow-400', 'bg-yellow-50');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            uploadArea.classList.remove('border-yellow-400', 'bg-yellow-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                fileInput.dispatchEvent(new Event('change'));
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
        
        /* Highlight changed fields */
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
