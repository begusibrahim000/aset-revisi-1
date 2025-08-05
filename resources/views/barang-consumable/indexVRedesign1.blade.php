@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Barang Habis Pakai</h1>
            <p class="text-gray-600 mt-1">Kelola inventaris dan stok barang consumable</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i class="fas fa-boxes text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Success Alert -->
    @if(session('success'))
        <div id="success-alert" class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <div class="bg-green-100 p-2 rounded-full mr-3">
                    <i class="fas fa-check text-green-600"></i>
                </div>
                <div>
                    <p class="text-green-700 font-medium">Berhasil!</p>
                    <p class="text-green-600 text-sm">{{ session('success') }}</p>
                </div>
                <button onclick="closeAlert()" class="ml-auto text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-boxes text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Stok</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->sum('stok') }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-warehouse text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Stok Rendah</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return $item->stok <= 10; })->count() }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Stok Habis</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return $item->stok == 0; })->count() }}</p>
                </div>
                <div class="bg-red-100 p-3 rounded-xl">
                    <i class="fas fa-times-circle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Supplier Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->pluck('supplier_id')->filter()->unique()->count() }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-truck text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Low Stock Alert -->
    @php
        $lowStockItems = $data->filter(function($item) { return $item->stok <= 10 && $item->stok > 0; });
        $outOfStockItems = $data->filter(function($item) { return $item->stok == 0; });
    @endphp

    @if($lowStockItems->count() > 0 || $outOfStockItems->count() > 0)
        <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-2xl p-6">
            <div class="flex items-center space-x-3 mb-4">
                <div class="bg-yellow-100 p-2 rounded-lg">
                    <i class="fas fa-exclamation-triangle text-yellow-600"></i>
                </div>
                <div>
                    <h3 class="font-bold text-yellow-800">Peringatan Stok</h3>
                    <p class="text-yellow-700 text-sm">Beberapa barang memerlukan perhatian</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @if($outOfStockItems->count() > 0)
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4">
                        <h4 class="font-semibold text-red-800 mb-2 flex items-center space-x-2">
                            <i class="fas fa-times-circle"></i>
                            <span>Stok Habis ({{ $outOfStockItems->count() }} item)</span>
                        </h4>
                        <div class="space-y-1 max-h-32 overflow-y-auto">
                            @foreach($outOfStockItems->take(5) as $item)
                                <div class="text-red-700 text-sm">• {{ $item->name }}</div>
                            @endforeach
                            @if($outOfStockItems->count() > 5)
                                <div class="text-red-600 text-xs">dan {{ $outOfStockItems->count() - 5 }} lainnya...</div>
                            @endif
                        </div>
                    </div>
                @endif
                
                @if($lowStockItems->count() > 0)
                    <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                        <h4 class="font-semibold text-yellow-800 mb-2 flex items-center space-x-2">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span>Stok Rendah ({{ $lowStockItems->count() }} item)</span>
                        </h4>
                        <div class="space-y-1 max-h-32 overflow-y-auto">
                            @foreach($lowStockItems->take(5) as $item)
                                <div class="text-yellow-700 text-sm">• {{ $item->name }} ({{ $item->stok }} tersisa)</div>
                            @endforeach
                            @if($lowStockItems->count() > 5)
                                <div class="text-yellow-600 text-xs">dan {{ $lowStockItems->count() - 5 }} lainnya...</div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @endif

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Barang Habis Pakai</h2>
                    <p class="text-gray-600 text-sm mt-1">Kelola inventaris barang consumable dan stok</p>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Search -->
                    <div class="relative">
                        <input type="text"
                               id="searchInput"
                               placeholder="Cari barang, kode, atau supplier..."
                               class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all w-full sm:w-80">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                    </div>
                    
                    <!-- Filter Dropdown -->
                    <div class="flex space-x-2">
                        <div class="relative">
                            <select id="filterKategori" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                <option value="">Semua Kategori</option>
                                @foreach($data->pluck('kategori.name')->filter()->unique() as $kategori)
                                    <option value="{{ strtolower($kategori) }}">{{ $kategori }}</option>
                                @endforeach
                            </select>
                            <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                        </div>
                        
                        <div class="relative">
                            <select id="filterStok" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                                <option value="">Semua Stok</option>
                                <option value="habis">Stok Habis</option>
                                <option value="rendah">Stok Rendah</option>
                                <option value="normal">Stok Normal</option>
                            </select>
                            <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="flex space-x-2">
                        <button onclick="toggleBulkActions()" 
                                class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors flex items-center space-x-2">
                            <i class="fas fa-check-square"></i>
                            <span>Bulk</span>
                        </button>
                        
                        <button onclick="exportData()" 
                                class="bg-blue-100 text-blue-700 px-4 py-2.5 rounded-xl font-medium hover:bg-blue-200 transition-colors flex items-center space-x-2">
                            <i class="fas fa-download"></i>
                            <span>Export</span>
                        </button>
                        
                        <a href="{{ route('barangConsumable.create') }}"
                           class="group bg-gradient-to-r from-green-600 to-blue-600 text-white px-6 py-2.5 rounded-xl font-medium hover:from-green-700 hover:to-blue-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                            <span>Tambah Barang</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Bar (Hidden by default) -->
        <div id="bulkActionsBar" class="hidden bg-blue-50 border-b border-blue-200 p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <label class="flex items-center space-x-2">
                        <input type="checkbox" id="selectAll" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span class="text-sm font-medium text-gray-700">Pilih Semua</span>
                    </label>
                    <span id="selectedCount" class="text-sm text-gray-600">0 item dipilih</span>
                </div>
                
                <div class="flex items-center space-x-2">
                    <button onclick="bulkUpdateStock()" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors">
                        <i class="fas fa-edit mr-1"></i> Update Stok
                    </button>
                    <button onclick="bulkDelete()" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition-colors">
                        <i class="fas fa-trash mr-1"></i> Hapus
                    </button>
                    <button onclick="toggleBulkActions()" class="bg-gray-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-600 transition-colors">
                        <i class="fas fa-times mr-1"></i> Batal
                    </button>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <div id="bulkCheckboxHeader" class="hidden">
                                    <input type="checkbox" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </div>
                                <i class="fas fa-hashtag text-gray-400"></i>
                                <span>No</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-barcode text-gray-400"></i>
                                <span>Kode & Nama</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-tags text-gray-400"></i>
                                <span>Kategori</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-warehouse text-gray-400"></i>
                                <span>Stok</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-truck text-gray-400"></i>
                                <span>Supplier</span>
                            </div>
                        </th>
                        <th class="text-center py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center justify-center space-x-2">
                                <i class="fas fa-cogs text-gray-400"></i>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="barangTableBody" class="divide-y divide-gray-100">
                    @forelse ($data as $index => $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group" 
                            data-kategori="{{ strtolower($item->kategori->name ?? '') }}" 
                            data-stok="{{ $item->stok }}"
                            data-supplier="{{ strtolower($item->supplier->name ?? '') }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bulk-checkbox hidden">
                                        <input type="checkbox" class="item-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $item->id }}">
                                    </div>
                                    <div class="bg-green-100 text-green-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gradient-to-br from-green-500 to-blue-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($item->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 group-hover:text-green-600 transition-colors">
                                            {{ $item->name }}
                                        </p>
                                        <p class="text-gray-500 text-sm">Kode: {{ $item->kode }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-blue-100 p-2 rounded-lg">
                                        <i class="fas fa-tag text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item->kategori->name ?? '-' }}</p>
                                        <p class="text-gray-500 text-sm">Kategori</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $stokClass = 'bg-green-100 text-green-700';
                                    $stokIcon = 'fas fa-check-circle';
                                    $stokStatus = 'Normal';
                                    
                                    if ($item->stok == 0) {
                                        $stokClass = 'bg-red-100 text-red-700';
                                        $stokIcon = 'fas fa-times-circle';
                                        $stokStatus = 'Habis';
                                    } elseif ($item->stok <= 10) {
                                        $stokClass = 'bg-yellow-100 text-yellow-700';
                                        $stokIcon = 'fas fa-exclamation-triangle';
                                        $stokStatus = 'Rendah';
                                    }
                                @endphp
                                <div class="flex items-center space-x-2">
                                    <div class="{{ $stokClass }} p-2 rounded-lg">
                                        <i class="{{ $stokIcon }} text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-gray-800 text-lg">{{ number_format($item->stok) }}</p>
                                        <p class="text-xs {{ str_replace('bg-', 'text-', str_replace('-100', '-600', explode(' ', $stokClass)[0])) }}">{{ $stokStatus }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-purple-100 p-2 rounded-lg">
                                        <i class="fas fa-truck text-purple-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item->supplier->name ?? '-' }}</p>
                                        <p class="text-gray-500 text-sm">Supplier</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- Quick Stock Update -->
                                    <button onclick="quickStockUpdate({{ $item->id }}, '{{ $item->name }}', {{ $item->stok }})"
                                            class="group bg-green-100 hover:bg-green-200 text-green-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Update Stok">
                                        <i class="fas fa-plus-circle group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- View Button -->
                                    <button onclick="viewDetail({{ $item->id }}, '{{ $item->name }}', '{{ $item->kode }}', '{{ $item->kategori->name ?? '' }}', {{ $item->stok }}, '{{ $item->supplier->name ?? '' }}')"
                                            class="group bg-blue-100 hover:bg-blue-200 text-blue-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Lihat Detail">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('barangConsumable.edit', $item->id) }}"
                                       class="group bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                       title="Edit Barang">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ $item->name }}', '{{ $item->kode }}')"
                                            class="group bg-red-100 hover:bg-red-200 text-red-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Hapus Barang">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Hidden Form for Delete -->
                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ route('barangConsumable.destroy', $item->id) }}"
                                          method="POST"
                                          class="hidden">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 p-6 rounded-full">
                                        <i class="fas fa-boxes text-gray-400 text-4xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-600">Belum Ada Barang Habis Pakai</h3>
                                        <p class="text-gray-500 mt-1">Mulai dengan menambahkan barang consumable pertama Anda</p>
                                    </div>
                                    <a href="{{ route('barangConsumable.create') }}"
                                       class="bg-green-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-green-700 transition-colors flex items-center space-x-2">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Barang Pertama</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            <div class="flex items-center justify-between text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-info-circle"></i>
                    <span>Menampilkan <span id="visibleCount">{{ $data->count() }}</span> dari {{ $data->count() }} barang</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Total Stok: {{ number_format($data->sum('stok')) }}</span>
                    <span>•</span>
                    <span>Total: {{ $data->count() }} data</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center space-x-4">
                        <div class="bg-green-100 p-3 rounded-full">
                            <i class="fas fa-boxes text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Detail Barang Habis Pakai</h3>
                            <p class="text-gray-600 text-sm">Informasi lengkap barang consumable</p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Nama Barang</label>
                            <p id="detailNama" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Kode Barang</label>
                            <p id="detailKode" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Kategori</label>
                            <p id="detailKategori" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Stok Tersedia</label>
                            <p id="detailStok" class="text-2xl font-bold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Supplier</label>
                            <p id="detailSupplier" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stock Update Modal -->
    <div id="stockUpdateModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="bg-green-100 p-3 rounded-full">
                        <i class="fas fa-plus-circle text-green-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Update Stok</h3>
                        <p class="text-gray-600 text-sm">Perbarui jumlah stok barang</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl mb-6">
                    <p class="text-gray-700">Barang:</p>
                    <p class="font-bold text-gray-800" id="stockUpdateBarangName"></p>
                    <p class="text-gray-600 text-sm">Stok saat ini: <span id="stockUpdateCurrentStock" class="font-semibold"></span></p>
                </div>
                
                <form id="stockUpdateForm">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Stok Baru</label>
                        <input type="number" id="newStockAmount" min="0" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent" placeholder="Masukkan jumlah stok">
                    </div>
                    
                    <div class="flex space-x-3">
                        <button type="button" onclick="closeStockUpdateModal()"
                                class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-1 bg-green-600 text-white py-2.5 rounded-xl font-medium hover:bg-green-700 transition-colors">
                            Update Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Konfirmasi Hapus</h3>
                        <p class="text-gray-600 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl mb-6">
                    <p class="text-gray-700">Apakah Anda yakin ingin menghapus barang:</p>
                    <p class="font-bold text-gray-800 mt-1" id="barangNameToDelete"></p>
                    <p class="text-gray-600 text-sm mt-1">Kode: <span id="barangKodeToDelete"></span></p>
                </div>
                
                <div class="flex space-x-3">
                    <button onclick="closeDeleteModal()"
                            class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <button onclick="executeDelete()"
                            class="flex-1 bg-red-600 text-white py-2.5 rounded-xl font-medium hover:bg-red-700 transition-colors">
                        Ya, Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteFormId = null;
        let stockUpdateItemId = null;
        let bulkActionsEnabled = false;

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            filterTable();
        });

        // Filter functionality
        document.getElementById('filterKategori').addEventListener('change', function(e) {
            filterTable();
        });

        document.getElementById('filterStok').addEventListener('change', function(e) {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const kategoriFilter = document.getElementById('filterKategori').value.toLowerCase();
            const stokFilter = document.getElementById('filterStok').value;
            const tableRows = document.querySelectorAll('#barangTableBody tr');
            let visibleCount = 0;

            tableRows.forEach(row => {
                if (row.querySelector('td[colspan]')) return; // Skip empty state row

                const namaBarang = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const kategori = row.dataset.kategori;
                const supplier = row.dataset.supplier;
                const stok = parseInt(row.dataset.stok);

                const matchesSearch = namaBarang.includes(searchTerm) || 
                                    kategori.includes(searchTerm) || 
                                    supplier.includes(searchTerm);
                const matchesKategori = !kategoriFilter || kategori.includes(kategoriFilter);
                
                let matchesStok = true;
                if (stokFilter === 'habis') {
                    matchesStok = stok === 0;
                } else if (stokFilter === 'rendah') {
                    matchesStok = stok > 0 && stok <= 10;
                } else if (stokFilter === 'normal') {
                    matchesStok = stok > 10;
                }

                if (matchesSearch && matchesKategori && matchesStok) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('visibleCount').textContent = visibleCount;
        }

        // Bulk actions
        function toggleBulkActions() {
            bulkActionsEnabled = !bulkActionsEnabled;
            const bulkBar = document.getElementById('bulkActionsBar');
            const bulkCheckboxes = document.querySelectorAll('.bulk-checkbox');
            const bulkCheckboxHeader = document.getElementById('bulkCheckboxHeader');

            if (bulkActionsEnabled) {
                bulkBar.classList.remove('hidden');
                bulkCheckboxes.forEach(cb => cb.classList.remove('hidden'));
                bulkCheckboxHeader.classList.remove('hidden');
            } else {
                bulkBar.classList.add('hidden');
                bulkCheckboxes.forEach(cb => cb.classList.add('hidden'));
                bulkCheckboxHeader.classList.add('hidden');
                // Uncheck all
                document.querySelectorAll('.item-checkbox').forEach(cb => cb.checked = false);
                document.getElementById('selectAll').checked = false;
                updateSelectedCount();
            }
        }

        // Select all functionality
        document.getElementById('selectAll').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            checkboxes.forEach(cb => {
                if (cb.closest('tr').style.display !== 'none') {
                    cb.checked = this.checked;
                }
            });
            updateSelectedCount();
        });

        // Update selected count
        function updateSelectedCount() {
            const selectedCount = document.querySelectorAll('.item-checkbox:checked').length;
            document.getElementById('selectedCount').textContent = `${selectedCount} item dipilih`;
        }

        // Add event listeners to checkboxes
        document.addEventListener('change', function(e) {
            if (e.target.classList.contains('item-checkbox')) {
                updateSelectedCount();
            }
        });

        // View detail function
        function viewDetail(id, nama, kode, kategori, stok, supplier) {
            document.getElementById('detailNama').textContent = nama;
            document.getElementById('detailKode').textContent = kode;
            document.getElementById('detailKategori').textContent = kategori || '-';
            document.getElementById('detailStok').textContent = stok.toLocaleString();
            document.getElementById('detailSupplier').textContent = supplier || '-';
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Quick stock update
        function quickStockUpdate(id, nama, currentStock) {
            stockUpdateItemId = id;
            document.getElementById('stockUpdateBarangName').textContent = nama;
            document.getElementById('stockUpdateCurrentStock').textContent = currentStock.toLocaleString();
            document.getElementById('newStockAmount').value = currentStock;
            document.getElementById('stockUpdateModal').classList.remove('hidden');
        }

        function closeStockUpdateModal() {
            document.getElementById('stockUpdateModal').classList.add('hidden');
            stockUpdateItemId = null;
        }

        document.getElementById('stockUpdateForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const newStock = document.getElementById('newStockAmount').value;
            
            // Here you would typically send an AJAX request to update the stock
            // For now, we'll just show a notification
            showNotification(`Stok berhasil diupdate menjadi ${newStock}`, 'success');
            closeStockUpdateModal();
        });

        // Delete confirmation
        function confirmDelete(barangId, barangName, barangKode) {
            deleteFormId = `delete-form-${barangId}`;
            document.getElementById('barangNameToDelete').textContent = barangName;
            document.getElementById('barangKodeToDelete').textContent = barangKode;
            document.getElementById('deleteModal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').classList.add('hidden');
            deleteFormId = null;
        }

        function executeDelete() {
            if (deleteFormId) {
                document.getElementById(deleteFormId).submit();
            }
        }

        // Bulk operations
        function bulkUpdateStock() {
            const selectedItems = document.querySelectorAll('.item-checkbox:checked');
            if (selectedItems.length === 0) {
                showNotification('Pilih minimal satu item untuk diupdate', 'warning');
                return;
            }
            
            // Implement bulk stock update logic
            showNotification(`${selectedItems.length} item akan diupdate stoknya`, 'info');
        }

        function bulkDelete() {
            const selectedItems = document.querySelectorAll('.item-checkbox:checked');
            if (selectedItems.length === 0) {
                showNotification('Pilih minimal satu item untuk dihapus', 'warning');
                return;
            }
            
            if (confirm(`Apakah Anda yakin ingin menghapus ${selectedItems.length} item yang dipilih?`)) {
                // Implement bulk delete logic
                showNotification(`${selectedItems.length} item berhasil dihapus`, 'success');
            }
        }

        // Export functionality
        function exportData() {
            showNotification('Data sedang diekspor...', 'info');
            // Implement export logic
        }

        // Close alert
        function closeAlert() {
            document.getElementById('success-alert').style.display = 'none';
        }

        // Auto close alert after 5 seconds
        setTimeout(() => {
            const alert = document.getElementById('success-alert');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 300);
            }
        }, 5000);

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.id === 'detailModal') {
                closeDetailModal();
            }
            if (e.target.id === 'deleteModal') {
                closeDeleteModal();
            }
            if (e.target.id === 'stockUpdateModal') {
                closeStockUpdateModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDetailModal();
                closeDeleteModal();
                closeStockUpdateModal();
            }
        });

        // Notification function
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

        // Tooltip functionality
        document.querySelectorAll('.tooltip').forEach(element => {
            element.addEventListener('mouseenter', function() {
                const tooltip = document.createElement('div');
                tooltip.className = 'absolute bg-gray-800 text-white text-xs px-2 py-1 rounded shadow-lg z-10';
                tooltip.textContent = this.getAttribute('title');
                tooltip.style.bottom = '100%';
                tooltip.style.left = '50%';
                tooltip.style.transform = 'translateX(-50%)';
                tooltip.style.marginBottom = '5px';
                
                this.style.position = 'relative';
                this.appendChild(tooltip);
                this.removeAttribute('title');
            });
            
            element.addEventListener('mouseleave', function() {
                const tooltip = this.querySelector('.absolute');
                if (tooltip) {
                    tooltip.remove();
                }
            });
        });
    </script>

    <style>
        .tooltip {
            position: relative;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .group:hover .group-hover\:scale-110 {
            transform: scale(1.1);
        }

        .group:hover .group-hover\:rotate-90 {
            transform: rotate(90deg);
        }

        tr {
            animation: fadeInUp 0.3s ease-out;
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

        /* Stock level indicators */
        .stock-critical {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
            }
            50% {
                opacity: 0.5;
            }
        }
    </style>
@endsection
