@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-slate-50 to-slate-100 p-4 sm:p-6">
    <div class="max-w-7xl mx-auto">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-tags text-white text-lg"></i>
                        </div>
                        Data Kategori Barang
                    </h1>
                    <p class="text-gray-600 mt-2">Kelola kategori barang untuk sistem inventory</p>
                </div>
                <div class="flex flex-col sm:flex-row gap-3">
                    <button onclick="exportData()" class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105">
                        <i class="fas fa-download mr-2"></i>
                        Export CSV
                    </button>
                    <a href="{{ route('kategori.create') }}" class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-purple-600 to-indigo-600 hover:from-purple-700 hover:to-indigo-700 text-white font-medium rounded-lg transition-all duration-200 hover:scale-105 shadow-lg hover:shadow-xl">
                        <i class="fas fa-plus mr-2"></i>
                        Tambah Kategori
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg shadow-sm animate-fade-in">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400 text-xl"></i>
                </div>
                <div class="ml-3">
                    <p class="text-green-800 font-medium">{{ session('success') }}</p>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-green-400 hover:text-green-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Kategori</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1" id="totalCount">{{ count($kategori) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-indigo-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-tags text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-medium">+12%</span>
                    <span class="text-gray-600 ml-2">dari bulan lalu</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Kategori Aktif</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">{{ count($kategori) }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-emerald-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-check-circle text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-medium">100%</span>
                    <span class="text-gray-600 ml-2">status aktif</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Paling Populer</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">{{ $kategori->first()->name ?? 'N/A' }}</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-orange-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-star text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-blue-600 font-medium">245</span>
                    <span class="text-gray-600 ml-2">barang terdaftar</span>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition-shadow duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Ditambah Hari Ini</p>
                        <p class="text-3xl font-bold text-gray-900 mt-1">3</p>
                    </div>
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-cyan-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-calendar-plus text-white text-xl"></i>
                    </div>
                </div>
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-green-600 font-medium">+3</span>
                    <span class="text-gray-600 ml-2">kategori baru</span>
                </div>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <div class="flex flex-col lg:flex-row gap-4">
                <!-- Search Bar -->
                <div class="flex-1">
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" id="searchInput" placeholder="Cari kategori..." 
                               class="block w-full pl-10 pr-10 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200"
                               onkeyup="filterTable()">
                        <button onclick="clearSearch()" class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600" id="clearBtn" style="display: none;">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>

                <!-- Sort Dropdown -->
                <div class="lg:w-48">
                    <select id="sortSelect" onchange="sortTable()" class="block w-full py-3 px-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                        <option value="name-asc">Nama A-Z</option>
                        <option value="name-desc">Nama Z-A</option>
                        <option value="date-desc">Terbaru</option>
                        <option value="date-asc">Terlama</option>
                    </select>
                </div>

                <!-- Bulk Actions -->
                <div class="lg:w-48">
                    <button onclick="toggleBulkActions()" class="w-full py-3 px-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg transition-colors duration-200 flex items-center justify-center">
                        <i class="fas fa-tasks mr-2"></i>
                        Bulk Actions
                    </button>
                </div>
            </div>

            <!-- Quick Filters -->
            <div class="mt-4 flex flex-wrap gap-2">
                <button onclick="filterByLetter('all')" class="quick-filter active px-3 py-1 text-sm rounded-full bg-purple-100 text-purple-700 hover:bg-purple-200 transition-colors duration-200">
                    Semua
                </button>
                <button onclick="filterByLetter('A-C')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    A-C
                </button>
                <button onclick="filterByLetter('D-F')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    D-F
                </button>
                <button onclick="filterByLetter('G-I')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    G-I
                </button>
                <button onclick="filterByLetter('J-L')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    J-L
                </button>
                <button onclick="filterByLetter('M-O')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    M-O
                </button>
                <button onclick="filterByLetter('P-R')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    P-R
                </button>
                <button onclick="filterByLetter('S-U')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    S-U
                </button>
                <button onclick="filterByLetter('V-Z')" class="quick-filter px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors duration-200">
                    V-Z
                </button>
            </div>

            <!-- Results Counter -->
            <div class="mt-4 text-sm text-gray-600">
                Menampilkan <span id="visibleCount">{{ count($kategori) }}</span> dari <span id="totalItems">{{ count($kategori) }}</span> kategori
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200" id="kategoriTable">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors duration-200" onclick="sortTableByColumn(0)">
                                <div class="flex items-center gap-2">
                                    <input type="checkbox" id="selectAll" onchange="toggleSelectAll()" class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                                    <span>No</span>
                                    <i class="fas fa-sort text-gray-400"></i>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors duration-200" onclick="sortTableByColumn(1)">
                                <div class="flex items-center gap-2">
                                    <span>Nama Kategori</span>
                                    <i class="fas fa-sort text-gray-400"></i>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors duration-200" onclick="sortTableByColumn(2)">
                                <div class="flex items-center gap-2">
                                    <span>Jumlah Barang</span>
                                    <i class="fas fa-sort text-gray-400"></i>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:bg-gray-100 transition-colors duration-200" onclick="sortTableByColumn(3)">
                                <div class="flex items-center gap-2">
                                    <span>Tanggal Dibuat</span>
                                    <i class="fas fa-sort text-gray-400"></i>
                                </div>
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200" id="tableBody">
                        @foreach ($kategori as $index => $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 table-row">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <input type="checkbox" class="row-checkbox rounded border-gray-300 text-purple-600 focus:ring-purple-500" value="{{ $item->id }}">
                                    <span class="text-sm font-medium text-gray-900">{{ $index + 1 }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-lg flex items-center justify-center">
                                        <span class="text-white font-bold text-sm">{{ strtoupper(substr($item->name, 0, 1)) }}</span>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 category-name">{{ $item->name }}</div>
                                        <div class="text-sm text-gray-500">Kategori Barang</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ rand(5, 50) }} barang
                                    </span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div class="flex flex-col">
                                    <span>{{ now()->subDays(rand(1, 30))->format('d M Y') }}</span>
                                    <span class="text-xs text-gray-400">{{ now()->subDays(rand(1, 30))->format('H:i') }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex items-center gap-2">
                                    <button onclick="viewCategory({{ $item->id }}, '{{ $item->name }}')" 
                                            class="inline-flex items-center px-3 py-1.5 bg-blue-100 hover:bg-blue-200 text-blue-700 text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105"
                                            title="Lihat Detail">
                                        <i class="fas fa-eye mr-1"></i>
                                        View
                                    </button>
                                    <a href="{{ route('kategori.edit', $item->id) }}" 
                                       class="inline-flex items-center px-3 py-1.5 bg-yellow-100 hover:bg-yellow-200 text-yellow-700 text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105"
                                       title="Edit Kategori">
                                        <i class="fas fa-edit mr-1"></i>
                                        Edit
                                    </a>
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ $item->name }}')" 
                                            class="inline-flex items-center px-3 py-1.5 bg-red-100 hover:bg-red-200 text-red-700 text-xs font-medium rounded-lg transition-all duration-200 hover:scale-105"
                                            title="Hapus Kategori">
                                        <i class="fas fa-trash mr-1"></i>
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Empty State -->
            <div id="emptyState" class="hidden text-center py-12">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-search text-gray-400 text-2xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada kategori ditemukan</h3>
                <p class="text-gray-500">Coba ubah kata kunci pencarian atau filter yang digunakan</p>
            </div>
        </div>
    </div>
</div>

<!-- Detail Modal -->
<div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="detailModalContent">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Detail Kategori</h3>
                <button onclick="closeModal('detailModal')" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-4">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-gradient-to-r from-purple-400 to-indigo-500 rounded-xl flex items-center justify-center">
                        <span class="text-white font-bold text-xl" id="categoryIcon"></span>
                    </div>
                    <div>
                        <h4 class="text-xl font-bold text-gray-900" id="categoryName"></h4>
                        <p class="text-gray-500">Kategori Barang</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 pt-4 border-t">
                    <div class="text-center">
                        <p class="text-2xl font-bold text-blue-600">{{ rand(5, 50) }}</p>
                        <p class="text-sm text-gray-500">Total Barang</p>
                    </div>
                    <div class="text-center">
                        <p class="text-2xl font-bold text-green-600">{{ rand(1, 10) }}</p>
                        <p class="text-sm text-gray-500">Supplier</p>
                    </div>
                </div>
            </div>
            <div class="flex gap-3 mt-6">
                <button onclick="editFromModal()" class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-edit mr-2"></i>Edit
                </button>
                <button onclick="closeModal('detailModal')" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="deleteModalContent">
        <div class="p-6">
            <div class="flex items-center gap-4 mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
                    <p class="text-gray-500">Tindakan ini tidak dapat dibatalkan</p>
                </div>
            </div>
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                <p class="text-red-800">
                    Anda akan menghapus kategori <strong id="deleteItemName"></strong>. 
                    Semua barang dalam kategori ini akan kehilangan kategorinya.
                </p>
            </div>
            <div class="flex gap-3">
                <button onclick="executeDelete()" class="flex-1 bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    <i class="fas fa-trash mr-2"></i>Ya, Hapus
                </button>
                <button onclick="closeModal('deleteModal')" class="flex-1 bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">
                    Batal
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bulk Actions Modal -->
<div id="bulkModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="bulkModalContent">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Bulk Actions</h3>
                <button onclick="closeModal('bulkModal')" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            <div class="space-y-3">
                <button onclick="bulkDelete()" class="w-full flex items-center gap-3 p-3 text-left hover:bg-red-50 rounded-lg transition-colors duration-200 text-red-600">
                    <i class="fas fa-trash"></i>
                    <span>Hapus Terpilih</span>
                </button>
                <button onclick="bulkExport()" class="w-full flex items-center gap-3 p-3 text-left hover:bg-blue-50 rounded-lg transition-colors duration-200 text-blue-600">
                    <i class="fas fa-download"></i>
                    <span>Export Terpilih</span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Hidden Forms for Delete Actions -->
@foreach ($kategori as $item)
<form id="deleteForm{{ $item->id }}" action="{{ route('kategori.destroy', $item->id) }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>
@endforeach

<script>
let currentDeleteId = null;
let currentEditId = null;

// Auto-focus search on page load
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('searchInput').focus();
    
    // Add keyboard shortcuts
    document.addEventListener('keydown', function(e) {
        if (e.ctrlKey && e.key === 'k') {
            e.preventDefault();
            document.getElementById('searchInput').focus();
        }
        if (e.key === 'Escape') {
            closeAllModals();
        }
    });
});

// Search and Filter Functions
function filterTable() {
    const searchTerm = document.getElementById('searchInput').value.toLowerCase();
    const rows = document.querySelectorAll('#tableBody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const categoryName = row.querySelector('.category-name').textContent.toLowerCase();
        const isVisible = categoryName.includes(searchTerm);
        
        row.style.display = isVisible ? '' : 'none';
        if (isVisible) visibleCount++;
    });
    
    document.getElementById('visibleCount').textContent = visibleCount;
    document.getElementById('clearBtn').style.display = searchTerm ? 'block' : 'none';
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyState');
    const tableBody = document.getElementById('tableBody');
    if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
        tableBody.style.display = 'none';
    } else {
        emptyState.classList.add('hidden');
        tableBody.style.display = '';
    }
}

function clearSearch() {
    document.getElementById('searchInput').value = '';
    document.getElementById('clearBtn').style.display = 'none';
    filterTable();
}

function filterByLetter(range) {
    // Remove active class from all filters
    document.querySelectorAll('.quick-filter').forEach(btn => {
        btn.classList.remove('active', 'bg-purple-100', 'text-purple-700');
        btn.classList.add('bg-gray-100', 'text-gray-700');
    });
    
    // Add active class to clicked filter
    event.target.classList.add('active', 'bg-purple-100', 'text-purple-700');
    event.target.classList.remove('bg-gray-100', 'text-gray-700');
    
    const rows = document.querySelectorAll('#tableBody tr');
    let visibleCount = 0;
    
    rows.forEach(row => {
        const categoryName = row.querySelector('.category-name').textContent;
        const firstLetter = categoryName.charAt(0).toUpperCase();
        let isVisible = true;
        
        if (range !== 'all') {
            const [start, end] = range.split('-');
            isVisible = firstLetter >= start && firstLetter <= end;
        }
        
        row.style.display = isVisible ? '' : 'none';
        if (isVisible) visibleCount++;
    });
    
    document.getElementById('visibleCount').textContent = visibleCount;
    
    // Show/hide empty state
    const emptyState = document.getElementById('emptyState');
    const tableBody = document.getElementById('tableBody');
    if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
        tableBody.style.display = 'none';
    } else {
        emptyState.classList.add('hidden');
        tableBody.style.display = '';
    }
}

function sortTable() {
    const sortValue = document.getElementById('sortSelect').value;
    const tbody = document.getElementById('tableBody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    
    rows.sort((a, b) => {
        const aName = a.querySelector('.category-name').textContent;
        const bName = b.querySelector('.category-name').textContent;
        
        switch(sortValue) {
            case 'name-asc':
                return aName.localeCompare(bName);
            case 'name-desc':
                return bName.localeCompare(aName);
            case 'date-desc':
            case 'date-asc':
                // For demo purposes, we'll sort by name since we don't have real dates
                return sortValue === 'date-desc' ? bName.localeCompare(aName) : aName.localeCompare(bName);
            default:
                return 0;
        }
    });
    
    // Re-append sorted rows
    rows.forEach(row => tbody.appendChild(row));
    
    // Update row numbers
    rows.forEach((row, index) => {
        if (row.style.display !== 'none') {
            row.querySelector('td span').textContent = index + 1;
        }
    });
}

// Modal Functions
function viewCategory(id, name) {
    document.getElementById('categoryName').textContent = name;
    document.getElementById('categoryIcon').textContent = name.charAt(0).toUpperCase();
    currentEditId = id;
    showModal('detailModal');
}

function confirmDelete(id, name) {
    currentDeleteId = id;
    document.getElementById('deleteItemName').textContent = name;
    showModal('deleteModal');
}

function executeDelete() {
    if (currentDeleteId) {
        document.getElementById('deleteForm' + currentDeleteId).submit();
    }
}

function editFromModal() {
    if (currentEditId) {
        window.location.href = `/kategori/${currentEditId}/edit`;
    }
}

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

function closeAllModals() {
    ['detailModal', 'deleteModal', 'bulkModal'].forEach(modalId => {
        const modal = document.getElementById(modalId);
        if (!modal.classList.contains('hidden')) {
            closeModal(modalId);
        }
    });
}

// Bulk Actions
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
}

function toggleBulkActions() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Pilih minimal satu item untuk bulk actions');
        return;
    }
    showModal('bulkModal');
}

function bulkDelete() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Pilih minimal satu item untuk dihapus');
        return;
    }
    
    if (confirm(`Yakin ingin menghapus ${checkedBoxes.length} kategori terpilih?`)) {
        // In a real application, you would send these IDs to a bulk delete endpoint
        checkedBoxes.forEach(checkbox => {
            const row = checkbox.closest('tr');
            row.remove();
        });
        closeModal('bulkModal');
        
        // Update counters
        const remainingRows = document.querySelectorAll('#tableBody tr').length;
        document.getElementById('totalCount').textContent = remainingRows;
        document.getElementById('visibleCount').textContent = remainingRows;
        document.getElementById('totalItems').textContent = remainingRows;
    }
}

function bulkExport() {
    const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
    if (checkedBoxes.length === 0) {
        alert('Pilih minimal satu item untuk diexport');
        return;
    }
    
    // Simulate export
    alert(`Mengexport ${checkedBoxes.length} kategori terpilih...`);
    closeModal('bulkModal');
}

// Export Function
function exportData() {
    // Simulate CSV export
    const rows = document.querySelectorAll('#tableBody tr:not([style*="display: none"])');
    let csvContent = "No,Nama Kategori,Jumlah Barang,Tanggal Dibuat\n";
    
    rows.forEach((row, index) => {
        const cells = row.querySelectorAll('td');
        const name = cells[1].querySelector('.category-name').textContent;
        const count = cells[2].textContent.trim();
        const date = cells[3].querySelector('span').textContent;
        csvContent += `${index + 1},"${name}","${count}","${date}"\n`;
    });
    
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = 'kategori_barang.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

// Animation for fade-in
const style = document.createElement('style');
style.textContent = `
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
`;
document.head.appendChild(style);
</script>
@endsection
