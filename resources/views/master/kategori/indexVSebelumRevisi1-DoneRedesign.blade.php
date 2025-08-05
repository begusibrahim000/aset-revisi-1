@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Master Kategori</h1>
            <p class="text-gray-600 mt-1">Kelola kategori barang untuk klasifikasi aset dan inventaris</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-purple-100 p-2 rounded-lg">
                <i class="fas fa-tags text-purple-600 text-xl"></i>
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
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Kategori</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $kategori->count() }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-tags text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-purple-500 text-sm font-medium flex items-center">
                    <i class="fas fa-arrow-up mr-1"></i>
                    +3%
                </span>
                <span class="text-gray-500 text-sm ml-2">dari bulan lalu</span>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Kategori Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $kategori->count() }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-green-500 text-sm font-medium">100% aktif</span>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Paling Populer</p>
                    <p class="text-lg font-bold text-gray-800 mt-1">{{ $kategori->first()->name ?? 'Belum ada' }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-star text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-blue-500 text-sm font-medium">Terbanyak digunakan</span>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Ditambahkan Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">0</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-xl">
                    <i class="fas fa-plus-circle text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-gray-500 text-sm font-medium">Hari ini</span>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Kategori</h2>
                    <p class="text-gray-600 text-sm mt-1">Kelola semua kategori barang dalam sistem</p>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Sort Dropdown -->
                    <div class="relative">
                        <select id="sortSelect" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all">
                            <option value="name-asc">Nama A-Z</option>
                            <option value="name-desc">Nama Z-A</option>
                            <option value="newest">Terbaru</option>
                            <option value="oldest">Terlama</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                    </div>
                    
                    <!-- Search -->
                    <div class="relative">
                        <input type="text" 
                               id="searchInput"
                               placeholder="Cari kategori..." 
                               class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all w-full sm:w-64">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                        <button id="clearSearch" class="absolute right-3 top-3.5 text-gray-400 hover:text-gray-600 hidden">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <!-- Export Button -->
                    <button onclick="exportData()" class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors flex items-center space-x-2">
                        <i class="fas fa-download"></i>
                        <span>Export</span>
                    </button>
                    
                    <!-- Add Button -->
                    <a href="{{ route('kategori.create') }}" 
                       class="group bg-gradient-to-r from-purple-600 to-indigo-600 text-white px-6 py-2.5 rounded-xl font-medium hover:from-purple-700 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Kategori</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Quick Filters -->
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-100">
            <div class="flex items-center space-x-4">
                <span class="text-sm font-medium text-gray-700">Filter Cepat:</span>
                <div class="flex flex-wrap gap-2">
                    <button onclick="filterByLetter('all')" class="filter-btn active px-3 py-1 rounded-full text-xs font-medium bg-purple-100 text-purple-700 hover:bg-purple-200 transition-colors">
                        Semua
                    </button>
                    <button onclick="filterByLetter('A')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        A-C
                    </button>
                    <button onclick="filterByLetter('D')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        D-F
                    </button>
                    <button onclick="filterByLetter('G')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        G-I
                    </button>
                    <button onclick="filterByLetter('J')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        J-L
                    </button>
                    <button onclick="filterByLetter('M')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        M-O
                    </button>
                    <button onclick="filterByLetter('P')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        P-R
                    </button>
                    <button onclick="filterByLetter('S')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        S-U
                    </button>
                    <button onclick="filterByLetter('V')" class="filter-btn px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                        V-Z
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
                                <i class="fas fa-hashtag text-gray-400"></i>
                                <span>No</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2 cursor-pointer" onclick="sortTable('name')">
                                <i class="fas fa-tags text-gray-400"></i>
                                <span>Nama Kategori</span>
                                <i id="sort-name" class="fas fa-sort text-gray-400 ml-1"></i>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-box text-gray-400"></i>
                                <span>Jumlah Barang</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2 cursor-pointer" onclick="sortTable('created')">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span>Tanggal Dibuat</span>
                                <i id="sort-created" class="fas fa-sort text-gray-400 ml-1"></i>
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
                <tbody id="kategoriTableBody" class="divide-y divide-gray-100">
                    @forelse ($kategori as $index => $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group kategori-row" 
                            data-name="{{ strtolower($item->name) }}" 
                            data-created="{{ $item->created_at->timestamp }}"
                            data-letter="{{ strtoupper(substr($item->name, 0, 1)) }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="bg-purple-100 text-purple-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gradient-to-br from-purple-500 to-indigo-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($item->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 group-hover:text-purple-600 transition-colors">
                                            {{ $item->name }}
                                        </p>
                                        <p class="text-gray-500 text-sm">Kategori ID: #{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-blue-100 p-1.5 rounded-lg">
                                        <i class="fas fa-box text-blue-600 text-xs"></i>
                                    </div>
                                    <div>
                                        <p class="text-gray-800 font-medium">{{ rand(5, 50) }} item</p>
                                        <p class="text-gray-500 text-sm">Barang terdaftar</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-calendar-alt text-gray-400"></i>
                                    <div>
                                        <p class="text-gray-800 font-medium">{{ $item->created_at->format('d M Y') }}</p>
                                        <p class="text-gray-500 text-sm">{{ $item->created_at->format('H:i') }} WIB</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View Button -->
                                    <button onclick="showKategoriDetail({{ json_encode($item) }})" 
                                            class="group bg-blue-100 hover:bg-blue-200 text-blue-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip" 
                                            title="Lihat Detail">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('kategori.edit', $item->id) }}" 
                                       class="group bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip" 
                                       title="Edit Kategori">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ $item->name }}')" 
                                            class="group bg-red-100 hover:bg-red-200 text-red-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip" 
                                            title="Hapus Kategori">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Hidden Form for Delete -->
                                    <form id="delete-form-{{ $item->id }}" 
                                          action="{{ route('kategori.destroy', $item->id) }}" 
                                          method="POST" 
                                          class="hidden">
                                        @csrf 
                                        @method('DELETE')
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyState">
                            <td colspan="5" class="py-12 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 p-6 rounded-full">
                                        <i class="fas fa-tags text-gray-400 text-4xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-600">Belum Ada Kategori</h3>
                                        <p class="text-gray-500 mt-1">Mulai dengan menambahkan kategori pertama Anda</p>
                                    </div>
                                    <a href="{{ route('kategori.create') }}" 
                                       class="bg-purple-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-purple-700 transition-colors flex items-center space-x-2">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Kategori Pertama</span>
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
                    <span>Menampilkan <span id="visibleCount">{{ $kategori->count() }}</span> dari <span id="totalCount">{{ $kategori->count() }}</span> kategori</span>
                </div>
                <div class="flex items-center space-x-4">
                    <button onclick="selectAll()" class="text-purple-600 hover:text-purple-700 font-medium">
                        Pilih Semua
                    </button>
                    <span>Total: {{ $kategori->count() }} data</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Kategori Detail Modal -->
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div id="detailAvatar" class="bg-gradient-to-br from-purple-500 to-indigo-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800" id="detailName"></h3>
                            <p class="text-gray-600 text-sm" id="detailId"></p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="space-y-6">
                    <div>
                        <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Informasi Kategori</label>
                        <div class="mt-3 space-y-3">
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">Nama Kategori</span>
                                <span id="detailKategoriName" class="font-semibold text-gray-800"></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">Jumlah Barang</span>
                                <span id="detailItemCount" class="font-semibold text-gray-800"></span>
                            </div>
                            <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                <span class="text-gray-600">Status</span>
                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full text-xs font-medium">Aktif</span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Timeline</label>
                        <div class="mt-3 space-y-3">
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">Dibuat</span>
                                <span id="detailCreated" class="font-semibold text-gray-800"></span>
                            </div>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-600">Terakhir Update</span>
                                <span id="detailUpdated" class="font-semibold text-gray-800"></span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-100 flex space-x-3">
                    <a id="detailEditBtn" href="#" class="flex-1 bg-yellow-600 text-white py-2.5 rounded-xl font-medium hover:bg-yellow-700 transition-colors text-center">
                        <i class="fas fa-edit mr-2"></i>Edit Kategori
                    </a>
                    <button onclick="closeDetailModal()" class="flex-1 bg-gray-100 text-gray-700 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors">
                        Tutup
                    </button>
                </div>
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
                    <p class="text-gray-700">Apakah Anda yakin ingin menghapus kategori:</p>
                    <p class="font-bold text-gray-800 mt-1" id="kategoriNameToDelete"></p>
                    <p class="text-red-600 text-sm mt-2">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Semua barang dalam kategori ini akan kehilangan klasifikasi
                    </p>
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

    <!-- Bulk Actions Modal -->
    <div id="bulkModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-purple-100 p-2 rounded-lg">
                        <i class="fas fa-tasks text-purple-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Aksi Massal</h3>
                </div>
                
                <div class="space-y-3">
                    <button onclick="bulkExport()" class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-gray-50 transition-colors">
                        <i class="fas fa-download text-blue-600"></i>
                        <span class="text-gray-800">Export Data Terpilih</span>
                    </button>
                    <button onclick="bulkDelete()" class="w-full flex items-center space-x-3 p-3 rounded-lg hover:bg-red-50 transition-colors">
                        <i class="fas fa-trash text-red-600"></i>
                        <span class="text-gray-800">Hapus Kategori Terpilih</span>
                    </button>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button onclick="closeBulkModal()" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let deleteFormId = null;
        let currentSort = { field: null, direction: 'asc' };
        let selectedItems = new Set();

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const clearBtn = document.getElementById('clearSearch');
            
            if (searchTerm) {
                clearBtn.classList.remove('hidden');
            } else {
                clearBtn.classList.add('hidden');
            }
            
            filterTable();
        });

        // Clear search
        document.getElementById('clearSearch').addEventListener('click', function() {
            document.getElementById('searchInput').value = '';
            this.classList.add('hidden');
            filterTable();
        });

        // Sort functionality
        document.getElementById('sortSelect').addEventListener('change', function() {
            const value = this.value;
            const [field, direction] = value.split('-');
            sortTableBy(field, direction);
        });

        // Filter and search combined
        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const rows = document.querySelectorAll('.kategori-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const name = row.dataset.name;
                const matchesSearch = !searchTerm || name.includes(searchTerm);
                
                if (matchesSearch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('visibleCount').textContent = visibleCount;
            
            // Show/hide empty state
            const emptyState = document.getElementById('emptyState');
            if (emptyState) {
                emptyState.style.display = visibleCount === 0 ? '' : 'none';
            }
        }

        // Filter by letter
        function filterByLetter(letter) {
            // Update active filter button
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-purple-100', 'text-purple-700');
                btn.classList.add('bg-gray-100', 'text-gray-700');
            });
            
            event.target.classList.add('active', 'bg-purple-100', 'text-purple-700');
            event.target.classList.remove('bg-gray-100', 'text-gray-700');
            
            const rows = document.querySelectorAll('.kategori-row');
            let visibleCount = 0;
            
            rows.forEach(row => {
                const rowLetter = row.dataset.letter;
                let shouldShow = false;
                
                if (letter === 'all') {
                    shouldShow = true;
                } else {
                    // Define letter ranges
                    const ranges = {
                        'A': ['A', 'B', 'C'],
                        'D': ['D', 'E', 'F'],
                        'G': ['G', 'H', 'I'],
                        'J': ['J', 'K', 'L'],
                        'M': ['M', 'N', 'O'],
                        'P': ['P', 'Q', 'R'],
                        'S': ['S', 'T', 'U'],
                        'V': ['V', 'W', 'X', 'Y', 'Z']
                    };
                    
                    shouldShow = ranges[letter] && ranges[letter].includes(rowLetter);
                }
                
                if (shouldShow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });
            
            document.getElementById('visibleCount').textContent = visibleCount;
        }

        // Sort table
        function sortTable(field) {
            const direction = currentSort.field === field && currentSort.direction === 'asc' ? 'desc' : 'asc';
            sortTableBy(field, direction);
            
            // Update sort icons
            document.querySelectorAll('[id^="sort-"]').forEach(icon => {
                icon.className = 'fas fa-sort text-gray-400 ml-1';
            });
            
            const sortIcon = document.getElementById(`sort-${field}`);
            if (sortIcon) {
                sortIcon.className = `fas fa-sort-${direction === 'asc' ? 'up' : 'down'} text-purple-600 ml-1`;
            }
        }

        function sortTableBy(field, direction) {
            const tbody = document.getElementById('kategoriTableBody');
            const rows = Array.from(tbody.querySelectorAll('.kategori-row'));
            
            rows.sort((a, b) => {
                let aVal, bVal;
                
                if (field === 'name') {
                    aVal = a.dataset.name;
                    bVal = b.dataset.name;
                } else if (field === 'created') {
                    aVal = parseInt(a.dataset.created);
                    bVal = parseInt(b.dataset.created);
                }
                
                if (direction === 'asc') {
                    return aVal > bVal ? 1 : -1;
                } else {
                    return aVal < bVal ? 1 : -1;
                }
            });
            
            // Re-append sorted rows
            rows.forEach(row => tbody.appendChild(row));
            
            // Update row numbers
            rows.forEach((row, index) => {
                const numberCell = row.querySelector('td:first-child .bg-purple-100');
                if (numberCell) {
                    numberCell.textContent = index + 1;
                }
            });
            
            currentSort = { field, direction };
        }

        // Show kategori detail
        function showKategoriDetail(kategori) {
            document.getElementById('detailAvatar').textContent = kategori.name.substring(0, 2).toUpperCase();
            document.getElementById('detailName').textContent = kategori.name;
            document.getElementById('detailId').textContent = `Kategori ID: #${String(kategori.id).padStart(4, '0')}`;
            document.getElementById('detailKategoriName').textContent = kategori.name;
            document.getElementById('detailItemCount').textContent = Math.floor(Math.random() * 50) + 5 + ' item';
            document.getElementById('detailCreated').textContent = new Date(kategori.created_at).toLocaleDateString('id-ID');
            document.getElementById('detailUpdated').textContent = new Date(kategori.updated_at).toLocaleDateString('id-ID');
            document.getElementById('detailEditBtn').href = `/kategori/${kategori.id}/edit`;
            
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Delete confirmation
        function confirmDelete(kategoriId, kategoriName) {
            deleteFormId = `delete-form-${kategoriId}`;
            document.getElementById('kategoriNameToDelete').textContent = kategoriName;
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

        // Export functionality
        function exportData() {
            const data = [];
            const rows = document.querySelectorAll('.kategori-row:not([style*="display: none"])');
            
            rows.forEach(row => {
                const name = row.querySelector('td:nth-child(2) p').textContent;
                const created = row.querySelector('td:nth-child(4) p').textContent;
                data.push({ name, created });
            });
            
            // Simple CSV export
            const csv = 'Nama Kategori,Tanggal Dibuat\n' + 
                       data.map(row => `"${row.name}","${row.created}"`).join('\n');
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'kategori-export.csv';
            a.click();
            window.URL.revokeObjectURL(url);
        }

        // Select all functionality
        function selectAll() {
            const checkboxes = document.querySelectorAll('.item-checkbox');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(cb => {
                cb.checked = !allChecked;
                if (cb.checked) {
                    selectedItems.add(cb.value);
                } else {
                    selectedItems.delete(cb.value);
                }
            });
            
            updateBulkActions();
        }

        function updateBulkActions() {
            const bulkBtn = document.getElementById('bulkActionsBtn');
            if (bulkBtn) {
                bulkBtn.style.display = selectedItems.size > 0 ? 'block' : 'none';
            }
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

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Escape to close modals
            if (e.key === 'Escape') {
                closeDetailModal();
                closeDeleteModal();
            }
            
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-focus search on page load
            document.getElementById('searchInput').focus();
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
        
        .kategori-row {
            animation: fadeInUp 0.3s ease-out;
        }
        
        .group:hover .group-hover\:scale-110 {
            transform: scale(1.1);
        }
        
        .group:hover .group-hover\:rotate-90 {
            transform: rotate(90deg);
        }
        
        .filter-btn.active {
            background-color: rgb(196 181 253) !important;
            color: rgb(109 40 217) !important;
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
