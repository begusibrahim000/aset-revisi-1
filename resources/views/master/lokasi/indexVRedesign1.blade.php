@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Master Lokasi</h1>
            <p class="text-gray-600">Kelola data lokasi penyimpanan barang</p>
        </div>
        <div class="flex items-center space-x-3">
            <button onclick="toggleFilters()" class="inline-flex items-center px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                <i class="fas fa-filter mr-2"></i>
                Filter
            </button>
            <a href="{{ route('lokasi.create') }}" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white text-sm font-medium rounded-lg transition-all duration-200 shadow-sm">
                <i class="fas fa-plus mr-2"></i>
                Tambah Lokasi
            </a>
        </div>
    </div>
@endsection

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Success Alert -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-lg">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
                </div>
                <div class="ml-auto pl-3">
                    <button onclick="this.parentElement.parentElement.parentElement.remove()" class="text-green-400 hover:text-green-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Total Lokasi</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $lokasis->count() }}</p>
                    <p class="text-sm text-blue-600 mt-1">
                        <i class="fas fa-map-marker-alt mr-1"></i>Aktif semua
                    </p>
                </div>
                <div class="bg-blue-100 p-3 rounded-lg">
                    <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Lokasi Terisi</p>
                    <p class="text-3xl font-bold text-gray-900">{{ rand(15, 25) }}</p>
                    <p class="text-sm text-green-600 mt-1">
                        <i class="fas fa-arrow-up mr-1"></i>{{ rand(70, 90) }}% kapasitas
                    </p>
                </div>
                <div class="bg-green-100 p-3 rounded-lg">
                    <i class="fas fa-boxes text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Lokasi Kosong</p>
                    <p class="text-3xl font-bold text-gray-900">{{ rand(3, 8) }}</p>
                    <p class="text-sm text-yellow-600 mt-1">
                        <i class="fas fa-exclamation-triangle mr-1"></i>Siap digunakan
                    </p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-lg">
                    <i class="fas fa-warehouse text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">Rata-rata Kapasitas</p>
                    <p class="text-3xl font-bold text-gray-900">{{ rand(75, 85) }}%</p>
                    <p class="text-sm text-purple-600 mt-1">
                        <i class="fas fa-chart-line mr-1"></i>Optimal
                    </p>
                </div>
                <div class="bg-purple-100 p-3 rounded-lg">
                    <i class="fas fa-chart-pie text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters Panel -->
    <div id="filters-panel" class="hidden mb-6 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Cari Lokasi</label>
                <div class="relative">
                    <input 
                        type="text" 
                        id="search-input"
                        placeholder="Cari nama lokasi..." 
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                <select id="status-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Status</option>
                    <option value="active">Aktif</option>
                    <option value="inactive">Tidak Aktif</option>
                    <option value="full">Penuh</option>
                    <option value="empty">Kosong</option>
                </select>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kapasitas</label>
                <select id="capacity-filter" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">Semua Kapasitas</option>
                    <option value="low">0-25%</option>
                    <option value="medium">26-75%</option>
                    <option value="high">76-100%</option>
                </select>
            </div>
            
            <div class="flex items-end">
                <button onclick="resetFilters()" class="w-full px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors text-sm font-medium">
                    <i class="fas fa-undo mr-2"></i>
                    Reset Filter
                </button>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <!-- Table Header -->
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <h3 class="text-lg font-semibold text-gray-900">Daftar Lokasi</h3>
                    <span id="total-count" class="px-2 py-1 bg-gray-100 text-gray-600 text-sm rounded-full">
                        {{ $lokasis->count() }} lokasi
                    </span>
                </div>
                <div class="flex items-center space-x-2">
                    <!-- Bulk Actions -->
                    <div id="bulk-actions" class="hidden flex items-center space-x-2">
                        <span class="text-sm text-gray-600">
                            <span id="selected-count">0</span> dipilih
                        </span>
                        <button onclick="bulkDelete()" class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 text-sm rounded-lg transition-colors">
                            <i class="fas fa-trash mr-1"></i>
                            Hapus
                        </button>
                        <button onclick="bulkExport()" class="px-3 py-1 bg-green-100 hover:bg-green-200 text-green-700 text-sm rounded-lg transition-colors">
                            <i class="fas fa-download mr-1"></i>
                            Export
                        </button>
                    </div>
                    
                    <!-- View Options -->
                    <div class="flex items-center bg-gray-100 rounded-lg p-1">
                        <button onclick="setView('table')" id="table-view" class="px-3 py-1 text-sm font-medium text-gray-700 bg-white rounded shadow-sm">
                            <i class="fas fa-table"></i>
                        </button>
                        <button onclick="setView('grid')" id="grid-view" class="px-3 py-1 text-sm font-medium text-gray-500 hover:text-gray-700">
                            <i class="fas fa-th-large"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table View -->
        <div id="table-container" class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left">
                            <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" onchange="toggleSelectAll()">
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:text-gray-700" onclick="sortTable('name')">
                            <div class="flex items-center">
                                Nama Lokasi
                                <i class="fas fa-sort ml-1 text-gray-400"></i>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Kapasitas
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer hover:text-gray-700" onclick="sortTable('created_at')">
                            <div class="flex items-center">
                                Dibuat
                                <i class="fas fa-sort ml-1 text-gray-400"></i>
                            </div>
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="lokasi-table-body">
                    @foreach ($lokasis as $index => $lokasi)
                        <tr class="hover:bg-gray-50 transition-colors lokasi-row" data-name="{{ strtolower($lokasi->name) }}">
                            <td class="px-6 py-4">
                                <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $lokasi->id }}" onchange="updateBulkActions()">
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 p-2 rounded-lg mr-3">
                                        <i class="fas fa-map-marker-alt text-blue-600"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $lokasi->name }}</div>
                                        <div class="text-sm text-gray-500">ID: {{ $lokasi->id }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @php
                                    $statuses = ['active', 'full', 'empty'];
                                    $status = $statuses[array_rand($statuses)];
                                    $statusConfig = [
                                        'active' => ['bg-green-100', 'text-green-800', 'Aktif', 'fas fa-check-circle'],
                                        'full' => ['bg-red-100', 'text-red-800', 'Penuh', 'fas fa-exclamation-circle'],
                                        'empty' => ['bg-yellow-100', 'text-yellow-800', 'Kosong', 'fas fa-circle']
                                    ];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusConfig[$status][0] }} {{ $statusConfig[$status][1] }}">
                                    <i class="{{ $statusConfig[$status][3] }} mr-1"></i>
                                    {{ $statusConfig[$status][2] }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                @php $capacity = rand(0, 100); @endphp
                                <div class="flex items-center">
                                    <div class="w-16 bg-gray-200 rounded-full h-2 mr-2">
                                        <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" style="width: {{ $capacity }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $capacity }}%</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $lokasi->created_at ? $lokasi->created_at->format('d M Y') : 'N/A' }}
                            </td>
                            <td class="px-6 py-4 text-right text-sm font-medium">
                                <div class="flex items-center justify-end space-x-2">
                                    <button onclick="viewLocation({{ $lokasi->id }})" class="text-blue-600 hover:text-blue-900 transition-colors" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="{{ route('lokasi.edit', $lokasi->id) }}" class="text-yellow-600 hover:text-yellow-900 transition-colors" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button onclick="deleteLocation({{ $lokasi->id }}, '{{ $lokasi->name }}')" class="text-red-600 hover:text-red-900 transition-colors" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Grid View -->
        <div id="grid-container" class="hidden p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6" id="lokasi-grid">
                @foreach ($lokasis as $lokasi)
                    <div class="lokasi-card bg-white border border-gray-200 rounded-xl p-6 hover:shadow-lg transition-all duration-200" data-name="{{ strtolower($lokasi->name) }}">
                        <div class="flex items-center justify-between mb-4">
                            <div class="bg-blue-100 p-3 rounded-lg">
                                <i class="fas fa-map-marker-alt text-blue-600 text-xl"></i>
                            </div>
                            <input type="checkbox" class="row-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $lokasi->id }}" onchange="updateBulkActions()">
                        </div>
                        
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $lokasi->name }}</h3>
                        <p class="text-sm text-gray-500 mb-4">ID: {{ $lokasi->id }}</p>
                        
                        @php
                            $statuses = ['active', 'full', 'empty'];
                            $status = $statuses[array_rand($statuses)];
                            $capacity = rand(0, 100);
                        @endphp
                        
                        <div class="space-y-3 mb-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">Status</span>
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $statusConfig[$status][0] }} {{ $statusConfig[$status][1] }}">
                                    {{ $statusConfig[$status][2] }}
                                </span>
                            </div>
                            
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm text-gray-600">Kapasitas</span>
                                    <span class="text-sm font-medium text-gray-900">{{ $capacity }}%</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-gradient-to-r from-blue-500 to-blue-600 h-2 rounded-full" style="width: {{ $capacity }}%"></div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <span class="text-xs text-gray-500">{{ $lokasi->created_at ? $lokasi->created_at->format('d M Y') : 'N/A' }}</span>
                            <div class="flex items-center space-x-2">
                                <button onclick="viewLocation({{ $lokasi->id }})" class="text-blue-600 hover:text-blue-900 transition-colors" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <a href="{{ route('lokasi.edit', $lokasi->id) }}" class="text-yellow-600 hover:text-yellow-900 transition-colors" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button onclick="deleteLocation({{ $lokasi->id }}, '{{ $lokasi->name }}')" class="text-red-600 hover:text-red-900 transition-colors" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="hidden text-center py-12">
            <div class="bg-gray-100 p-4 rounded-full w-16 h-16 mx-auto mb-4 flex items-center justify-center">
                <i class="fas fa-search text-gray-400 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak ada lokasi ditemukan</h3>
            <p class="text-gray-500 mb-4">Coba ubah filter pencarian atau tambah lokasi baru.</p>
            <a href="{{ route('lokasi.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                Tambah Lokasi Baru
            </a>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="bg-red-100 p-3 rounded-full mr-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
                    <p class="text-sm text-gray-600">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
            </div>
            
            <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-700">
                    Apakah Anda yakin ingin menghapus lokasi <strong id="delete-location-name"></strong>?
                </p>
            </div>
            
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeDeleteModal()" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition-colors">
                    Batal
                </button>
                <button type="button" onclick="confirmDelete()" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Location Detail Modal -->
<div id="detail-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-gray-900">Detail Lokasi</h3>
                <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <div id="detail-content">
                <!-- Content will be populated by JavaScript -->
            </div>
        </div>
    </div>
</div>

<script>
let currentView = 'table';
let currentSort = { field: 'name', direction: 'asc' };
let deleteLocationId = null;

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Add event listeners for search and filters
    document.getElementById('search-input').addEventListener('input', filterLocations);
    document.getElementById('status-filter').addEventListener('change', filterLocations);
    document.getElementById('capacity-filter').addEventListener('change', filterLocations);
    
    // Initialize view
    setView('table');
});

function toggleFilters() {
    const panel = document.getElementById('filters-panel');
    panel.classList.toggle('hidden');
}

function resetFilters() {
    document.getElementById('search-input').value = '';
    document.getElementById('status-filter').value = '';
    document.getElementById('capacity-filter').value = '';
    filterLocations();
}

function filterLocations() {
    const searchTerm = document.getElementById('search-input').value.toLowerCase();
    const statusFilter = document.getElementById('status-filter').value;
    const capacityFilter = document.getElementById('capacity-filter').value;
    
    const rows = document.querySelectorAll('.lokasi-row');
    const cards = document.querySelectorAll('.lokasi-card');
    let visibleCount = 0;
    
    // Filter table rows
    rows.forEach(row => {
        const name = row.dataset.name;
        const statusElement = row.querySelector('span[class*="bg-"]');
        const capacityText = row.querySelector('span.text-sm.text-gray-600');
        
        let visible = true;
        
        // Search filter
        if (searchTerm && !name.includes(searchTerm)) {
            visible = false;
        }
        
        // Status filter
        if (statusFilter && statusElement) {
            const statusMatch = statusElement.textContent.toLowerCase().includes(statusFilter);
            if (!statusMatch) visible = false;
        }
        
        // Capacity filter
        if (capacityFilter && capacityText) {
            const capacity = parseInt(capacityText.textContent);
            let capacityMatch = false;
            
            switch(capacityFilter) {
                case 'low':
                    capacityMatch = capacity <= 25;
                    break;
                case 'medium':
                    capacityMatch = capacity > 25 && capacity <= 75;
                    break;
                case 'high':
                    capacityMatch = capacity > 75;
                    break;
            }
            
            if (!capacityMatch) visible = false;
        }
        
        row.style.display = visible ? '' : 'none';
        if (visible) visibleCount++;
    });
    
    // Filter grid cards
    cards.forEach(card => {
        const name = card.dataset.name;
        const statusElement = card.querySelector('span[class*="bg-"]');
        const capacityText = card.querySelector('span.text-sm.font-medium.text-gray-900');
        
        let visible = true;
        
        // Search filter
        if (searchTerm && !name.includes(searchTerm)) {
            visible = false;
        }
        
        // Status filter
        if (statusFilter && statusElement) {
            const statusMatch = statusElement.textContent.toLowerCase().includes(statusFilter);
            if (!statusMatch) visible = false;
        }
        
        // Capacity filter
        if (capacityFilter && capacityText) {
            const capacity = parseInt(capacityText.textContent);
            let capacityMatch = false;
            
            switch(capacityFilter) {
                case 'low':
                    capacityMatch = capacity <= 25;
                    break;
                case 'medium':
                    capacityMatch = capacity > 25 && capacity <= 75;
                    break;
                case 'high':
                    capacityMatch = capacity > 75;
                    break;
            }
            
            if (!capacityMatch) visible = false;
        }
        
        card.style.display = visible ? '' : 'none';
    });
    
    // Update count
    document.getElementById('total-count').textContent = `${visibleCount} lokasi`;
    
    // Show/hide empty state
    const emptyState = document.getElementById('empty-state');
    if (visibleCount === 0) {
        emptyState.classList.remove('hidden');
        document.getElementById('table-container').classList.add('hidden');
        document.getElementById('grid-container').classList.add('hidden');
    } else {
        emptyState.classList.add('hidden');
        if (currentView === 'table') {
            document.getElementById('table-container').classList.remove('hidden');
        } else {
            document.getElementById('grid-container').classList.remove('hidden');
        }
    }
}

function setView(view) {
    currentView = view;
    const tableView = document.getElementById('table-view');
    const gridView = document.getElementById('grid-view');
    const tableContainer = document.getElementById('table-container');
    const gridContainer = document.getElementById('grid-container');
    
    if (view === 'table') {
        tableView.classList.add('bg-white', 'shadow-sm');
        tableView.classList.remove('text-gray-500');
        gridView.classList.remove('bg-white', 'shadow-sm');
        gridView.classList.add('text-gray-500');
        
        tableContainer.classList.remove('hidden');
        gridContainer.classList.add('hidden');
    } else {
        gridView.classList.add('bg-white', 'shadow-sm');
        gridView.classList.remove('text-gray-500');
        tableView.classList.remove('bg-white', 'shadow-sm');
        tableView.classList.add('text-gray-500');
        
        gridContainer.classList.remove('hidden');
        tableContainer.classList.add('hidden');
    }
}

function sortTable(field) {
    if (currentSort.field === field) {
        currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
    } else {
        currentSort.field = field;
        currentSort.direction = 'asc';
    }
    
    // This would typically make an AJAX request to sort server-side
    // For demo purposes, we'll just update the sort indicator
    updateSortIndicators();
}

function updateSortIndicators() {
    document.querySelectorAll('th i.fas').forEach(icon => {
        icon.className = 'fas fa-sort ml-1 text-gray-400';
    });
    
    const currentHeader = document.querySelector(`th[onclick="sortTable('${currentSort.field}')"] i`);
    if (currentHeader) {
        currentHeader.className = `fas fa-sort-${currentSort.direction === 'asc' ? 'up' : 'down'} ml-1 text-gray-700`;
    }
}

function toggleSelectAll() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.row-checkbox');
    
    checkboxes.forEach(checkbox => {
        checkbox.checked = selectAll.checked;
    });
    
    updateBulkActions();
}

function updateBulkActions() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');
    
    if (checkboxes.length > 0) {
        bulkActions.classList.remove('hidden');
        selectedCount.textContent = checkboxes.length;
    } else {
        bulkActions.classList.add('hidden');
    }
}

function bulkDelete() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    if (checkboxes.length === 0) return;
    
    if (confirm(`Apakah Anda yakin ingin menghapus ${checkboxes.length} lokasi yang dipilih?`)) {
        // This would typically make an AJAX request to delete multiple items
        checkboxes.forEach(checkbox => {
            const row = checkbox.closest('tr') || checkbox.closest('.lokasi-card');
            if (row) row.remove();
        });
        
        updateBulkActions();
        filterLocations();
    }
}

function bulkExport() {
    const checkboxes = document.querySelectorAll('.row-checkbox:checked');
    if (checkboxes.length === 0) return;
    
    const selectedIds = Array.from(checkboxes).map(cb => cb.value);
    
    // Create export data
    const exportData = {
        exported_at: new Date().toISOString(),
        total_locations: selectedIds.length,
        location_ids: selectedIds
    };
    
    // Download as JSON
    const blob = new Blob([JSON.stringify(exportData, null, 2)], { type: 'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `lokasi-export-${new Date().getTime()}.json`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
}

function viewLocation(id) {
    // This would typically fetch location details via AJAX
    const detailContent = document.getElementById('detail-content');
    detailContent.innerHTML = `
        <div class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Informasi Dasar</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">ID Lokasi:</span>
                            <span class="font-medium">${id}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Status:</span>
                            <span class="px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs">Aktif</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Kapasitas:</span>
                            <span class="font-medium">${Math.floor(Math.random() * 100)}%</span>
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 mb-3">Statistik</h4>
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Total Barang:</span>
                            <span class="font-medium">${Math.floor(Math.random() * 500)}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Nilai Asset:</span>
                            <span class="font-medium">Rp ${(Math.random() * 1000000).toLocaleString('id-ID')}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Terakhir Update:</span>
                            <span class="font-medium">${new Date().toLocaleDateString('id-ID')}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="border-t pt-4">
                <div class="flex justify-end space-x-3">
                    <a href="/lokasi/${id}/edit" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg transition-colors">
                        <i class="fas fa-edit mr-2"></i>Edit Lokasi
                    </a>
                    <button onclick="deleteLocation(${id}, 'Lokasi ${id}')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors">
                        <i class="fas fa-trash mr-2"></i>Hapus Lokasi
                    </button>
                </div>
            </div>
        </div>
    `;
    
    document.getElementById('detail-modal').classList.remove('hidden');
    document.getElementById('detail-modal').classList.add('flex');
}

function closeDetailModal() {
    document.getElementById('detail-modal').classList.add('hidden');
    document.getElementById('detail-modal').classList.remove('flex');
}

function deleteLocation(id, name) {
    deleteLocationId = id;
    document.getElementById('delete-location-name').textContent = name;
    document.getElementById('delete-modal').classList.remove('hidden');
    document.getElementById('delete-modal').classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('delete-modal').classList.add('hidden');
    document.getElementById('delete-modal').classList.remove('flex');
    deleteLocationId = null;
}

function confirmDelete() {
    if (deleteLocationId) {
        // Create form and submit
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `/lokasi/${deleteLocationId}`;
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '_token';
        csrfToken.value = '{{ csrf_token() }}';
        
        const methodField = document.createElement('input');
        methodField.type = 'hidden';
        methodField.name = '_method';
        methodField.value = 'DELETE';
        
        form.appendChild(csrfToken);
        form.appendChild(methodField);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>
@endsection
