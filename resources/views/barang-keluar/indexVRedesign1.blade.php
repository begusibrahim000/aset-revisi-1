@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-red-50 via-orange-50 to-pink-50">
    <div class="container mx-auto px-4 py-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-red-600 to-orange-600 bg-clip-text text-transparent">
                        <i class="fas fa-arrow-up text-red-500 mr-3"></i>
                        Transaksi Barang Keluar
                    </h1>
                    <p class="text-gray-600 mt-2">Kelola dan pantau semua transaksi barang keluar</p>
                </div>
                <a href="{{ route('barangKeluar.create') }}" 
                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-500 to-orange-500 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-200">
                    <i class="fas fa-plus mr-2"></i>
                    Barang Keluar
                </a>
            </div>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border-l-4 border-green-500 text-green-700 rounded-lg shadow-sm">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>
        </div>
        @endif

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Transaksi</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $data->count() }}</p>
                    </div>
                    <div class="p-3 bg-red-100 rounded-full">
                        <i class="fas fa-list text-red-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Barang Keluar</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $data->sum('jumlah') }}</p>
                    </div>
                    <div class="p-3 bg-orange-100 rounded-full">
                        <i class="fas fa-arrow-up text-orange-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-pink-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Hari Ini</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $data->where('tanggal_keluar', date('Y-m-d'))->count() }}</p>
                    </div>
                    <div class="p-3 bg-pink-100 rounded-full">
                        <i class="fas fa-calendar-day text-pink-600 text-xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-red-400">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Departemen Aktif</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $data->pluck('departemen.name')->unique()->count() }}</p>
                    </div>
                    <div class="p-3 bg-red-50 rounded-full">
                        <i class="fas fa-building text-red-400 text-xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters and Search -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <div class="flex flex-col lg:flex-row gap-4">
                <div class="flex-1">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" id="searchInput" placeholder="Cari barang, departemen, atau keperluan..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                    </div>
                </div>
                <div class="flex gap-2">
                    <select id="filterPeriode" class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent">
                        <option value="">Semua Periode</option>
                        <option value="today">Hari Ini</option>
                        <option value="week">Minggu Ini</option>
                        <option value="month">Bulan Ini</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full" id="dataTable">
                    <thead class="bg-gradient-to-r from-red-500 to-orange-500 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">
                                <i class="fas fa-calendar mr-2"></i>Tanggal
                            </th>
                            <th class="px-6 py-4 text-left font-semibold">
                                <i class="fas fa-box mr-2"></i>Barang
                            </th>
                            <th class="px-6 py-4 text-left font-semibold">
                                <i class="fas fa-minus-circle mr-2"></i>Jumlah
                            </th>
                            <th class="px-6 py-4 text-left font-semibold">
                                <i class="fas fa-building mr-2"></i>Departemen
                            </th>
                            <th class="px-6 py-4 text-left font-semibold">
                                <i class="fas fa-info-circle mr-2"></i>Keperluan
                            </th>
                            <th class="px-6 py-4 text-center font-semibold">
                                <i class="fas fa-cog mr-2"></i>Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($data as $item)
                        <tr class="hover:bg-red-50 transition-colors duration-200" data-date="{{ $item->tanggal_keluar }}">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-red-100 rounded-lg mr-3">
                                        <i class="fas fa-calendar text-red-600"></i>
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            {{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('l') }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-br from-red-400 to-orange-400 rounded-full flex items-center justify-center text-white font-bold mr-3">
                                        {{ substr($item->barang->nama ?? 'N', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="font-medium text-gray-900">{{ $item->barang->nama ?? '-' }}</div>
                                        @if($item->barang)
                                        <div class="text-sm text-gray-500">Stok: {{ $item->barang->stok ?? 0 }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-minus mr-1"></i>
                                    {{ $item->jumlah }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="p-2 bg-orange-100 rounded-lg mr-3">
                                        <i class="fas fa-building text-orange-600"></i>
                                    </div>
                                    <span class="font-medium text-gray-900">{{ $item->departemen->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="max-w-xs">
                                    <p class="text-gray-900 truncate" title="{{ $item->keperluan }}">
                                        {{ $item->keperluan ?: '-' }}
                                    </p>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <button onclick="confirmDelete({{ $item->id }}, '{{ $item->barang->nama ?? 'Item' }}', '{{ $item->jumlah }}', '{{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d-m-Y') }}')" 
                                        class="inline-flex items-center px-3 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 transition-colors duration-200" 
                                        title="Hapus Transaksi">
                                    <i class="fas fa-trash text-sm"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="p-4 bg-gray-100 rounded-full mb-4">
                                        <i class="fas fa-arrow-up text-gray-400 text-3xl"></i>
                                    </div>
                                    <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada transaksi barang keluar</h3>
                                    <p class="text-gray-500 mb-4">Mulai dengan menambahkan transaksi barang keluar pertama</p>
                                    <a href="{{ route('barangKeluar.create') }}" 
                                       class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-orange-500 text-white rounded-lg hover:shadow-lg transition-all duration-200">
                                        <i class="fas fa-plus mr-2"></i>
                                        Tambah Barang Keluar
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center mb-4">
                <div class="p-3 bg-red-100 rounded-full mr-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-semibold text-gray-900">Konfirmasi Hapus</h3>
            </div>
            <div class="mb-6">
                <p class="text-gray-600 mb-4">Apakah Anda yakin ingin menghapus transaksi ini?</p>
                <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                    <div class="grid grid-cols-2 gap-2 text-sm">
                        <div class="text-gray-600">Barang:</div>
                        <div class="font-medium" id="deleteBarang">-</div>
                        <div class="text-gray-600">Jumlah:</div>
                        <div class="font-medium" id="deleteJumlah">-</div>
                        <div class="text-gray-600">Tanggal:</div>
                        <div class="font-medium" id="deleteTanggal">-</div>
                    </div>
                </div>
            </div>
            <div class="flex gap-3">
                <button onclick="closeDeleteModal()" 
                        class="flex-1 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                    Batal
                </button>
                <form id="deleteForm" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="submit" 
                            class="w-full px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors duration-200">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
// Search functionality
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#dataTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});

// Filter functionality
document.getElementById('filterPeriode').addEventListener('change', function() {
    const filter = this.value;
    const rows = document.querySelectorAll('#dataTable tbody tr[data-date]');
    const today = new Date();
    
    rows.forEach(row => {
        const dateStr = row.getAttribute('data-date');
        const rowDate = new Date(dateStr);
        let show = true;
        
        if (filter === 'today') {
            show = rowDate.toDateString() === today.toDateString();
        } else if (filter === 'week') {
            const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
            show = rowDate >= weekAgo;
        } else if (filter === 'month') {
            show = rowDate.getMonth() === today.getMonth() && rowDate.getFullYear() === today.getFullYear();
        }
        
        row.style.display = show ? '' : 'none';
    });
});

// Delete modal functions
function confirmDelete(id, barang, jumlah, tanggal) {
    document.getElementById('deleteBarang').textContent = barang;
    document.getElementById('deleteJumlah').textContent = jumlah;
    document.getElementById('deleteTanggal').textContent = tanggal;
    document.getElementById('deleteForm').action = `/barangKeluar/${id}`;
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteModal').classList.add('flex');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.add('hidden');
    document.getElementById('deleteModal').classList.remove('flex');
}

// Close modal when clicking outside
document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDeleteModal();
    }
});
</script>
@endsection
