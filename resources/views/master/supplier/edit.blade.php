@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('supplier.index') }}" 
               class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-green-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Edit Supplier</h1>
                <p class="text-gray-600 mt-1">Perbarui informasi supplier "{{ $supplier->name }}"</p>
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
                        <p class="font-semibold text-gray-800">Edit Supplier</p>
                        <p class="text-gray-500 text-sm">Modifikasi informasi supplier yang sudah ada</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-4 text-sm text-gray-500">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-calendar"></i>
                        <span>Dibuat: {{ $supplier->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-clock"></i>
                        <span>Diupdate: {{ $supplier->updated_at->format('d M Y') }}</span>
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
                                <h2 class="text-xl font-bold text-gray-800">Edit Detail Supplier</h2>
                                <p class="text-gray-600 text-sm">Perbarui informasi supplier dengan hati-hati</p>
                            </div>
                        </div>
                        <div class="bg-white p-2 rounded-lg shadow-sm">
                            <span class="text-xs font-medium text-gray-500">ID: #{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Form Content -->
                <form id="supplierForm" action="{{ route('supplier.update', $supplier->id) }}" method="POST" class="p-6">
                    @csrf 
                    @method('PUT')
                    
                    <!-- Original vs New Comparison -->
                    <div class="mb-6 p-4 bg-blue-50 rounded-xl border border-blue-200">
                        <div class="flex items-center space-x-2 mb-3">
                            <i class="fas fa-info-circle text-blue-600"></i>
                            <h3 class="font-semibold text-blue-800">Informasi Saat Ini</h3>
                        </div>
                        <div class="bg-white p-4 rounded-lg border">
                            <div class="flex items-start space-x-4">
                                <div class="bg-gradient-to-br from-green-500 to-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                    {{ strtoupper(substr($supplier->name, 0, 2)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="mb-3">
                                        <p class="font-bold text-lg text-gray-800">{{ $supplier->name }}</p>
                                        <p class="text-gray-500 text-sm">Supplier ID: #{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                    
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-3 text-sm">
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-phone text-blue-600"></i>
                                            <span class="text-gray-600">{{ $supplier->contact ?: 'Tidak ada' }}</span>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <i class="fas fa-envelope text-purple-600"></i>
                                            <span class="text-gray-600">{{ $supplier->email ?: 'Tidak ada' }}</span>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3 flex items-start space-x-2 text-sm">
                                        <i class="fas fa-map-marker-alt text-orange-600 mt-0.5"></i>
                                        <span class="text-gray-600">{{ $supplier->address ?: 'Tidak ada alamat' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Supplier Name Field -->
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-building text-yellow-600"></i>
                                <span>Nama Supplier</span>
                                <span class="text-red-500">*</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="text" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $supplier->name) }}"
                                   data-original="{{ $supplier->name }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 @error('name') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Masukkan nama supplier"
                                   required>
                            
                            <!-- Character Counter -->
                            <div class="absolute right-3 top-3 text-sm text-gray-400">
                                <span id="nameCharCount">{{ strlen(old('name', $supplier->name)) }}</span>/100
                            </div>
                        </div>
                        
                        @error('name')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Change Indicator -->
                        <div id="nameChangeIndicator" class="mt-2 hidden">
                            <div class="flex items-center space-x-2 text-orange-600 text-sm">
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Nama akan diubah dari "<span id="originalName">{{ $supplier->name }}</span>" menjadi "<span id="newName"></span>"</span>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Field -->
                    <div class="mb-6">
                        <label for="contact" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-phone text-blue-600"></i>
                                <span>Nomor Kontak</span>
                                <span class="text-gray-400 text-xs">(Opsional)</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="text" 
                                   id="contact" 
                                   name="contact" 
                                   value="{{ old('contact', $supplier->contact) }}"
                                   data-original="{{ $supplier->contact }}"
                                   class="w-full px-4 py-3 pl-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 @error('contact') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Contoh: 021-1234567 atau 08123456789">
                            
                            <!-- Phone Icon -->
                            <div class="absolute left-3 top-3 text-blue-600">
                                <i class="fas fa-phone text-lg"></i>
                            </div>
                            
                            <!-- Format Indicator -->
                            <div id="contactFormat" class="absolute right-3 top-3 text-sm hidden">
                                <span class="text-green-500"><i class="fas fa-check"></i></span>
                            </div>
                        </div>
                        
                        @error('contact')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Change Indicator -->
                        <div id="contactChangeIndicator" class="mt-2 hidden">
                            <div class="flex items-center space-x-2 text-blue-600 text-sm">
                                <i class="fas fa-info-circle"></i>
                                <span>Kontak akan diubah dari "<span id="originalContact">{{ $supplier->contact ?: 'Kosong' }}</span>" menjadi "<span id="newContact"></span>"</span>
                            </div>
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-6">
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-envelope text-purple-600"></i>
                                <span>Email</span>
                                <span class="text-gray-400 text-xs">(Opsional)</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <input type="email" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $supplier->email) }}"
                                   data-original="{{ $supplier->email }}"
                                   class="w-full px-4 py-3 pl-12 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 @error('email') border-red-300 ring-2 ring-red-100 @enderror" 
                                   placeholder="Contoh: supplier@perusahaan.com">
                            
                            <!-- Email Icon -->
                            <div class="absolute left-3 top-3 text-purple-600">
                                <i class="fas fa-envelope text-lg"></i>
                            </div>
                            
                            <!-- Validation Indicator -->
                            <div id="emailValidation" class="absolute right-3 top-3 text-sm hidden">
                                <span class="text-green-500"><i class="fas fa-check"></i></span>
                            </div>
                        </div>
                        
                        @error('email')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Change Indicator -->
                        <div id="emailChangeIndicator" class="mt-2 hidden">
                            <div class="flex items-center space-x-2 text-purple-600 text-sm">
                                <i class="fas fa-info-circle"></i>
                                <span>Email akan diubah dari "<span id="originalEmail">{{ $supplier->email ?: 'Kosong' }}</span>" menjadi "<span id="newEmail"></span>"</span>
                            </div>
                        </div>
                    </div>

                    <!-- Address Field -->
                    <div class="mb-6">
                        <label for="address" class="block text-sm font-semibold text-gray-700 mb-3">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-map-marker-alt text-orange-600"></i>
                                <span>Alamat Lengkap</span>
                                <span class="text-gray-400 text-xs">(Opsional)</span>
                            </div>
                        </label>
                        
                        <div class="relative">
                            <textarea id="address" 
                                      name="address" 
                                      rows="4"
                                      data-original="{{ $supplier->address }}"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none @error('address') border-red-300 ring-2 ring-red-100 @enderror" 
                                      placeholder="Masukkan alamat lengkap supplier">{{ old('address', $supplier->address) }}</textarea>
                            
                            <!-- Character Counter -->
                            <div class="absolute right-3 bottom-3 text-sm text-gray-400">
                                <span id="addressCharCount">{{ strlen(old('address', $supplier->address)) }}</span>/500
                            </div>
                        </div>
                        
                        @error('address')
                            <div class="mt-2 flex items-center space-x-2 text-red-600">
                                <i class="fas fa-exclamation-circle text-sm"></i>
                                <span class="text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                        
                        <!-- Change Indicator -->
                        <div id="addressChangeIndicator" class="mt-2 hidden">
                            <div class="flex items-center space-x-2 text-orange-600 text-sm">
                                <i class="fas fa-info-circle"></i>
                                <span>Alamat akan diperbarui</span>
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
                                <div class="bg-white p-4 rounded-lg border">
                                    <div class="flex items-start space-x-3">
                                        <div class="bg-gradient-to-br from-gray-400 to-gray-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                            {{ strtoupper(substr($supplier->name, 0, 2)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-semibold text-gray-800 text-sm">{{ $supplier->name }}</p>
                                            <p class="text-gray-500 text-xs mb-2">ID: #{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</p>
                                            <div class="space-y-1 text-xs">
                                                <div class="flex items-center space-x-1">
                                                    <i class="fas fa-phone text-blue-500"></i>
                                                    <span class="text-gray-600">{{ $supplier->contact ?: 'Tidak ada' }}</span>
                                                </div>
                                                <div class="flex items-center space-x-1">
                                                    <i class="fas fa-envelope text-purple-500"></i>
                                                    <span class="text-gray-600">{{ Str::limit($supplier->email ?: 'Tidak ada', 20) }}</span>
                                                </div>
                                                <div class="flex items-start space-x-1">
                                                    <i class="fas fa-map-marker-alt text-orange-500 mt-0.5"></i>
                                                    <span class="text-gray-600">{{ Str::limit($supplier->address ?: 'Tidak ada', 30) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- After -->
                            <div class="p-4 bg-yellow-50 rounded-xl border-2 border-dashed border-yellow-200">
                                <div class="text-center mb-3">
                                    <span class="bg-yellow-600 text-white px-3 py-1 rounded-full text-xs font-medium">SESUDAH</span>
                                </div>
                                <div class="bg-white p-4 rounded-lg border">
                                    <div class="flex items-start space-x-3">
                                        <div id="supplierAvatar" class="bg-gradient-to-br from-yellow-500 to-orange-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                                            {{ strtoupper(substr(old('name', $supplier->name), 0, 2)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p id="supplierPreviewName" class="font-semibold text-gray-800 text-sm">{{ old('name', $supplier->name) }}</p>
                                            <p class="text-gray-500 text-xs mb-2">ID: #{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</p>
                                            <div class="space-y-1 text-xs">
                                                <div class="flex items-center space-x-1">
                                                    <i class="fas fa-phone text-blue-500"></i>
                                                    <span id="supplierPreviewContact" class="text-gray-600">{{ old('contact', $supplier->contact) ?: 'Tidak ada' }}</span>
                                                </div>
                                                <div class="flex items-center space-x-1">
                                                    <i class="fas fa-envelope text-purple-500"></i>
                                                    <span id="supplierPreviewEmail" class="text-gray-600">{{ Str::limit(old('email', $supplier->email) ?: 'Tidak ada', 20) }}</span>
                                                </div>
                                                <div class="flex items-start space-x-1">
                                                    <i class="fas fa-map-marker-alt text-orange-500 mt-0.5"></i>
                                                    <span id="supplierPreviewAddress" class="text-gray-600">{{ Str::limit(old('address', $supplier->address) ?: 'Tidak ada', 30) }}</span>
                                                </div>
                                            </div>
                                        </div>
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
                            <span>Update Supplier</span>
                        </button>
                        
                        <button type="button" 
                                id="resetBtn"
                                class="group bg-blue-100 text-blue-700 px-8 py-3 rounded-xl font-semibold hover:bg-blue-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset</span>
                        </button>
                        
                        <a href="{{ route('supplier.index') }}" 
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
            <!-- Supplier Info Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-info-circle text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Informasi Supplier</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Supplier ID</span>
                        <span class="font-semibold text-gray-800">#{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Dibuat</span>
                        <span class="font-semibold text-gray-800">{{ $supplier->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Terakhir Update</span>
                        <span class="font-semibold text-gray-800">{{ $supplier->updated_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 text-sm">Status</span>
                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Aktif</span>
                    </div>
                </div>
            </div>

            <!-- Change Summary -->
            <div id="changeSummary" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 hidden">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Ringkasan Perubahan</h3>
                </div>
                
                <div id="changesList" class="space-y-3">
                    <!-- Changes will be populated here -->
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
                        <p>Perubahan data supplier akan mempengaruhi semua transaksi terkait</p>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Pastikan informasi kontak masih valid dan dapat dihubungi</p>
                    </div>
                    <div class="flex items-start space-x-2">
                        <i class="fas fa-dot-circle mt-1 text-xs"></i>
                        <p>Perubahan ini akan tercatat dalam log audit sistem</p>
                    </div>
                </div>
            </div>

            <!-- Usage Stats -->
            <div class="bg-gradient-to-br from-green-600 to-emerald-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Penggunaan</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Total Transaksi</span>
                        <span class="font-bold text-xl">24</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Barang Masuk</span>
                        <span class="font-bold text-xl">18</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-green-100">Nilai Transaksi</span>
                        <span class="font-bold text-xl">125M</span>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-green-400">
                    <p class="text-green-100 text-xs">
                        <i class="fas fa-info-circle mr-1"></i>
                        Supplier ini memiliki 24 transaksi dalam sistem
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="bg-yellow-100 p-3 rounded-full">
                        <i class="fas fa-edit text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Konfirmasi Perubahan</h3>
                        <p class="text-gray-600 text-sm">Pastikan semua perubahan sudah benar</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl mb-6">
                    <h4 class="font-semibold text-gray-700 mb-3">Perubahan yang akan disimpan:</h4>
                    <div id="confirmChangesList" class="space-y-2">
                        <!-- Changes will be populated here -->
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
                    <p class="font-semibold text-gray-800">Mengupdate Supplier...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const contactInput = document.getElementById('contact');
        const emailInput = document.getElementById('email');
        const addressInput = document.getElementById('address');
        
        const nameCharCount = document.getElementById('nameCharCount');
        const addressCharCount = document.getElementById('addressCharCount');
        
        const supplierAvatar = document.getElementById('supplierAvatar');
        const supplierPreviewName = document.getElementById('supplierPreviewName');
        const supplierPreviewContact = document.getElementById('supplierPreviewContact');
        const supplierPreviewEmail = document.getElementById('supplierPreviewEmail');
        const supplierPreviewAddress = document.getElementById('supplierPreviewAddress');
        
        const submitBtn = document.getElementById('submitBtn');
        const resetBtn = document.getElementById('resetBtn');
        const supplierForm = document.getElementById('supplierForm');
        const confirmModal = document.getElementById('confirmModal');
        const loadingOverlay = document.getElementById('loadingOverlay');
        
        // Original values
        const originalValues = {
            name: nameInput.dataset.original,
            contact: contactInput.dataset.original || '',
            email: emailInput.dataset.original || '',
            address: addressInput.dataset.original || ''
        };

        // Character counters and live preview
        nameInput.addEventListener('input', function() {
            const length = this.value.length;
            nameCharCount.textContent = length;
            nameCharCount.className = length > 80 ? 'text-red-500' : length > 60 ? 'text-yellow-500' : 'text-gray-400';
            updatePreview();
            checkChanges();
        });

        addressInput.addEventListener('input', function() {
            const length = this.value.length;
            addressCharCount.textContent = length;
            addressCharCount.className = length > 400 ? 'text-red-500' : length > 300 ? 'text-yellow-500' : 'text-gray-400';
            updatePreview();
            checkChanges();
        });

        // Contact validation
        contactInput.addEventListener('input', function() {
            const value = this.value;
            const contactFormat = document.getElementById('contactFormat');
            
            const phoneRegex = /^(\+62|62|0)[\d\-\s]{8,15}$/;
            if (value && phoneRegex.test(value.replace(/\s/g, ''))) {
                contactFormat.classList.remove('hidden');
                contactFormat.innerHTML = '<span class="text-green-500"><i class="fas fa-check"></i></span>';
            } else if (value) {
                contactFormat.classList.remove('hidden');
                contactFormat.innerHTML = '<span class="text-red-500"><i class="fas fa-times"></i></span>';
            } else {
                contactFormat.classList.add('hidden');
            }
            
            updatePreview();
            checkChanges();
        });

        // Email validation
        emailInput.addEventListener('input', function() {
            const value = this.value;
            const emailValidation = document.getElementById('emailValidation');
            
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (value && emailRegex.test(value)) {
                emailValidation.classList.remove('hidden');
                emailValidation.innerHTML = '<span class="text-green-500"><i class="fas fa-check"></i></span>';
            } else if (value) {
                emailValidation.classList.remove('hidden');
                emailValidation.innerHTML = '<span class="text-red-500"><i class="fas fa-times"></i></span>';
            } else {
                emailValidation.classList.add('hidden');
            }
            
            updatePreview();
            checkChanges();
        });

        // Update preview
        function updatePreview() {
            const name = nameInput.value.trim();
            const contact = contactInput.value.trim();
            const email = emailInput.value.trim();
            const address = addressInput.value.trim();
            
            // Update avatar and name
            supplierAvatar.textContent = name ? name.substring(0, 2).toUpperCase() : '?';
            supplierPreviewName.textContent = name || 'Nama Supplier';
            
            // Update contact
            supplierPreviewContact.textContent = contact || 'Tidak ada';
            
            // Update email
            supplierPreviewEmail.textContent = email ? (email.length > 20 ? email.substring(0, 20) + '...' : email) : 'Tidak ada';
            
            // Update address
            supplierPreviewAddress.textContent = address ? (address.length > 30 ? address.substring(0, 30) + '...' : address) : 'Tidak ada';
        }

        // Check for changes
        function checkChanges() {
            const currentValues = {
                name: nameInput.value.trim(),
                contact: contactInput.value.trim(),
                email: emailInput.value.trim(),
                address: addressInput.value.trim()
            };
            
            const changes = [];
            let hasChanges = false;
            
            // Check each field for changes
            Object.keys(originalValues).forEach(field => {
                const original = originalValues[field];
                const current = currentValues[field];
                const indicator = document.getElementById(field + 'ChangeIndicator');
                
                if (original !== current) {
                    hasChanges = true;
                    indicator.classList.remove('hidden');
                    
                    // Update change indicators
                    if (field === 'name') {
                        document.getElementById('newName').textContent = current;
                    } else if (field === 'contact') {
                        document.getElementById('newContact').textContent = current || 'Kosong';
                    } else if (field === 'email') {
                        document.getElementById('newEmail').textContent = current || 'Kosong';
                    }
                    
                    // Add to changes array
                    changes.push({
                        field: field,
                        label: getFieldLabel(field),
                        original: original || 'Kosong',
                        current: current || 'Kosong'
                    });
                } else {
                    indicator.classList.add('hidden');
                }
            });
            
            // Update submit button
            submitBtn.disabled = !hasChanges || !nameInput.value.trim();
            
            if (hasChanges && nameInput.value.trim()) {
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            } else {
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
            }
            
            // Update change summary
            updateChangeSummary(changes);
        }

        function getFieldLabel(field) {
            const labels = {
                name: 'Nama Supplier',
                contact: 'Nomor Kontak',
                email: 'Email',
                address: 'Alamat'
            };
            return labels[field] || field;
        }

        function updateChangeSummary(changes) {
            const changeSummary = document.getElementById('changeSummary');
            const changesList = document.getElementById('changesList');
            
            if (changes.length > 0) {
                changeSummary.classList.remove('hidden');
                changesList.innerHTML = changes.map(change => `
                    <div class="flex items-start space-x-2 text-sm">
                        <i class="fas fa-arrow-right text-orange-600 mt-1"></i>
                        <div>
                            <p class="font-medium text-gray-800">${change.label}</p>
                            <p class="text-gray-600">"${change.original}" → "${change.current}"</p>
                        </div>
                    </div>
                `).join('');
            } else {
                changeSummary.classList.add('hidden');
            }
        }

        // Reset button
        resetBtn.addEventListener('click', function() {
            Object.keys(originalValues).forEach(field => {
                const input = document.getElementById(field);
                input.value = originalValues[field];
                input.dispatchEvent(new Event('input'));
            });
        });

        // Form submission with confirmation
        supplierForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!nameInput.value.trim()) {
                showNotification('Nama supplier tidak boleh kosong!', 'error');
                return;
            }
            
            // Check if there are changes
            const hasChanges = Object.keys(originalValues).some(field => {
                return originalValues[field] !== document.getElementById(field).value.trim();
            });
            
            if (!hasChanges) {
                showNotification('Tidak ada perubahan yang dilakukan!', 'warning');
                return;
            }
            
            // Show confirmation modal
            showConfirmationModal();
        });

        function showConfirmationModal() {
            const changes = [];
            
            Object.keys(originalValues).forEach(field => {
                const original = originalValues[field];
                const current = document.getElementById(field).value.trim();
                
                if (original !== current) {
                    changes.push({
                        field: field,
                        label: getFieldLabel(field),
                        original: original || 'Kosong',
                        current: current || 'Kosong'
                    });
                }
            });
            
            const confirmChangesList = document.getElementById('confirmChangesList');
            confirmChangesList.innerHTML = changes.map(change => `
                <div class="flex justify-between items-center text-sm py-1">
                    <span class="text-gray-600">${change.label}:</span>
                    <span class="font-medium text-gray-800">"${change.original}" → "${change.current}"</span>
                </div>
            `).join('');
            
            confirmModal.classList.remove('hidden');
        }

        function closeConfirmModal() {
            confirmModal.classList.add('hidden');
        }

        function executeUpdate() {
            confirmModal.classList.add('hidden');
            loadingOverlay.classList.remove('hidden');
            
            setTimeout(() => {
                supplierForm.submit();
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
        updatePreview();
        checkChanges();
        nameInput.focus();
        nameInput.setSelectionRange(nameInput.value.length, nameInput.value.length);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                if (!submitBtn.disabled) {
                    supplierForm.dispatchEvent(new Event('submit'));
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
                    window.location.href = "{{ route('supplier.index') }}";
                }
            }
        });

        // Auto-save draft
        let autoSaveTimer;
        function autoSaveDraft() {
            clearTimeout(autoSaveTimer);
            autoSaveTimer = setTimeout(() => {
                const formData = {
                    name: nameInput.value,
                    contact: contactInput.value,
                    email: emailInput.value,
                    address: addressInput.value
                };
                localStorage.setItem('supplier_edit_draft_{{ $supplier->id }}', JSON.stringify(formData));
            }, 1000);
        }

        [nameInput, contactInput, emailInput, addressInput].forEach(input => {
            input.addEventListener('input', autoSaveDraft);
        });

        // Load draft on page load
        const savedDraft = localStorage.getItem('supplier_edit_draft_{{ $supplier->id }}');
        if (savedDraft) {
            const draftData = JSON.parse(savedDraft);
            
            // Only load draft if it's different from original
            let hasDraftChanges = false;
            Object.keys(originalValues).forEach(field => {
                if (draftData[field] && draftData[field] !== originalValues[field]) {
                    hasDraftChanges = true;
                }
            });
            
            if (hasDraftChanges) {
                if (confirm('Ditemukan draft yang belum disimpan. Apakah Anda ingin memulihkannya?')) {
                    nameInput.value = draftData.name || originalValues.name;
                    contactInput.value = draftData.contact || originalValues.contact;
                    emailInput.value = draftData.email || originalValues.email;
                    addressInput.value = draftData.address || originalValues.address;
                    
                    [nameInput, contactInput, emailInput, addressInput].forEach(input => {
                        input.dispatchEvent(new Event('input'));
                    });
                }
            }
        }

        // Clear draft on successful submit
        supplierForm.addEventListener('submit', function() {
            localStorage.removeItem('supplier_edit_draft_{{ $supplier->id }}');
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
