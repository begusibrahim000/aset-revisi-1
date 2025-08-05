@extends('layouts.app')
<!-- resources/views/barang-keluar-aset/index.blade.php -->
@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div class="bg-white p-2 rounded-lg shadow-sm">
                <i class="fas fa-share-square text-orange-600 text-xl"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Barang Keluar (Aset)</h1>
                <p class="text-gray-600 mt-1">Kelola peminjaman dan pengeluaran aset tetap</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                <i class="fas fa-calendar"></i>
                <span>{{ date('d M Y') }}</span>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Total Peminjaman</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->count() }}</p>
                    <p class="text-orange-200 text-xs mt-2">
                        <i class="fas fa-share-square mr-1"></i>
                        Semua transaksi
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-share-square text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->where('status', 'dipinjam')->count() }}</p>
                    <p class="text-yellow-200 text-xs mt-2">
                        <i class="fas fa-clock mr-1"></i>
                        Belum dikembalikan
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-clock text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-teal-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Sudah Dikembalikan</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->where('status', 'dikembalikan')->count() }}</p>
                    <p class="text-green-200 text-xs mt-2">
                        <i class="fas fa-check-circle mr-1"></i>
                        Transaksi selesai
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Hari Ini</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->tanggal_keluar)->isToday(); })->count() }}</p>
                    <p class="text-purple-200 text-xs mt-2">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Peminjaman baru
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-3">
                    <div class="bg-orange-600 p-2 rounded-lg">
                        <i class="fas fa-list text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Peminjaman Aset</h2>
                        <p class="text-gray-600 text-sm">Kelola dan pantau peminjaman aset tetap</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('barangKeluarAset.create') }}" 
                       class="group bg-gradient-to-r from-orange-600 to-red-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Catat Peminjaman</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters & Search -->
        <div class="p-6 border-b border-gray-100 bg-gray-50">
            <div class="flex flex-col lg:flex-row space-y-4 lg:space-y-0 lg:space-x-4">
                <!-- Search -->
                <div class="flex-1">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        <input type="text" 
                               id="searchInput"
                               placeholder="Cari barang, pengguna, atau departemen..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
                
                <!-- Status Filter -->
                <div class="lg:w-48">
                    <select id="statusFilter" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Status</option>
                        <option value="dipinjam">Sedang Dipinjam</option>
                        <option value="dikembalikan">Sudah Dikembalikan</option>
                    </select>
                </div>

                <!-- Period Filter -->
                <div class="lg:w-48">
                    <select id="periodFilter" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Periode</option>
                        <option value="today">Hari Ini</option>
                        <option value="week">Minggu Ini</option>
                        <option value="month">Bulan Ini</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mx-6 mt-6 bg-green-100 border-l-4 border-green-500 p-4 rounded-r-xl">
                <div class="flex items-center">
                    <i class="fas fa-check-circle text-green-500 mr-3"></i>
                    <span class="text-green-700 font-medium">{{ session('success') }}</span>
                </div>
            </div>
        @endif

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full" id="dataTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar text-orange-600"></i>
                                <span>Tanggal</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-box text-orange-600"></i>
                                <span>Barang</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user text-orange-600"></i>
                                <span>Pengguna</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-building text-orange-600"></i>
                                <span>Departemen</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-info-circle text-orange-600"></i>
                                <span>Status</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clipboard text-orange-600"></i>
                                <span>Keperluan</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center justify-center space-x-2">
                                <i class="fas fa-cog text-orange-600"></i>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="tableBody">
                    @forelse ($data as $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200" data-search="{{ strtolower($item->barang->nama ?? '') }} {{ strtolower($item->pengguna) }} {{ strtolower($item->departemen->name ?? '') }}" data-status="{{ $item->status }}" data-date="{{ $item->tanggal_keluar }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-orange-100 p-2 rounded-lg">
                                        <i class="fas fa-calendar-alt text-orange-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ \Carbon\Carbon::parse($item->tanggal_keluar)->format('d M Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ \Carbon\Carbon::parse($item->tanggal_keluar)->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-blue-100 text-blue-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">
                                        {{ substr($item->barang->nama ?? 'N', 0, 1) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->barang->nama ?? '-' }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $item->barang->kode ?? 'Kode tidak tersedia' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-green-100 text-green-600 w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs">
                                        {{ substr($item->pengguna, 0, 1) }}
                                    </div>
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ $item->pengguna }}
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-building text-purple-600 text-sm"></i>
                                    <span class="text-sm text-gray-900">{{ $item->departemen->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                @if($item->status == 'dipinjam')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        <i class="fas fa-clock mr-1"></i>
                                        Sedang Dipinjam
                                    </span>
                                @elseif($item->status == 'dikembalikan')
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>
                                        Dikembalikan
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        <i class="fas fa-question-circle mr-1"></i>
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $item->keperluan }}">
                                    {{ $item->keperluan ?: '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- {{ $item->id }} -->
                                    <!-- {{ $item->barang->nama ?? 'Item' }} -->
                                    <!-- {{ $item->pengguna }} -->
                                    <button onclick="showDeleteModal({{ $item->id }}, '{{ $item->barang->nama ?? 'Item' }}', '{{ $item->pengguna }}')" 
                                            class="group bg-red-100 text-red-600 p-2 rounded-lg hover:bg-red-200 transition-colors duration-200" 
                                            title="Hapus Transaksi">
                                        <i class="fas fa-trash text-sm group-hover:scale-110 transition-transform"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyRow">
                            <td colspan="7" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 p-6 rounded-full">
                                        <i class="fas fa-share-square text-gray-400 text-3xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Peminjaman</h3>
                                        <p class="text-gray-500 mb-4">Mulai catat peminjaman aset tetap pertama Anda</p>
                                        <a href="{{ route('barangKeluarAset.create') }}" 
                                           class="inline-flex items-center space-x-2 bg-orange-600 text-white px-4 py-2 rounded-lg hover:bg-orange-700 transition-colors">
                                            <i class="fas fa-plus"></i>
                                            <span>Catat Peminjaman</span>
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results Message -->
        <div id="noResults" class="hidden px-6 py-12 text-center">
            <div class="flex flex-col items-center space-y-4">
                <div class="bg-gray-100 p-6 rounded-full">
                    <i class="fas fa-search text-gray-400 text-3xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Hasil</h3>
                    <p class="text-gray-500">Coba ubah kata kunci pencarian atau filter</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95" id="deleteModalContent">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Konfirmasi Hapus</h3>
                        <p class="text-gray-600 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 rounded-xl p-4 mb-6">
                    <div class="space-y-2">
                        <div class="flex justify-between">
                            <span class="text-gray-600">Barang:</span>
                            <span class="font-medium" id="deleteItemName">-</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Pengguna:</span>
                            <span class="font-medium" id="deleteItemUser">-</span>
                        </div>
                    </div>
                </div>
                
                <div class="flex space-x-3">
                    <button onclick="hideDeleteModal()" 
                            class="flex-1 bg-gray-100 text-gray-700 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <form id="deleteForm" method="POST" class="flex-1">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-600 text-white py-3 rounded-xl font-semibold hover:bg-red-700 transition-colors">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const periodFilter = document.getElementById('periodFilter');
        const tableBody = document.getElementById('tableBody');
        const noResults = document.getElementById('noResults');
        const emptyRow = document.getElementById('emptyRow');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;
            const periodValue = periodFilter.value;
            const rows = tableBody.querySelectorAll('tr:not(#emptyRow)');
            let visibleCount = 0;

            rows.forEach(row => {
                const searchData = row.getAttribute('data-search') || '';
                const statusData = row.getAttribute('data-status') || '';
                const dateData = row.getAttribute('data-date') || '';
                
                let showRow = true;

                // Search filter
                if (searchTerm && !searchData.includes(searchTerm)) {
                    showRow = false;
                }

                // Status filter
                if (statusValue && statusData !== statusValue) {
                    showRow = false;
                }

                // Period filter
                if (periodValue) {
                    const rowDate = new Date(dateData);
                    const today = new Date();
                    const startOfWeek = new Date(today.setDate(today.getDate() - today.getDay()));
                    const startOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
                    
                    switch(periodValue) {
                        case 'today':
                            if (rowDate.toDateString() !== new Date().toDateString()) {
                                showRow = false;
                            }
                            break;
                        case 'week':
                            if (rowDate < startOfWeek) {
                                showRow = false;
                            }
                            break;
                        case 'month':
                            if (rowDate < startOfMonth) {
                                showRow = false;
                            }
                            break;
                    }
                }

                if (showRow) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0 && rows.length > 0) {
                noResults.classList.remove('hidden');
                if (emptyRow) emptyRow.style.display = 'none';
            } else {
                noResults.classList.add('hidden');
                if (emptyRow && visibleCount === 0) emptyRow.style.display = '';
            }
        }

        // Event listeners
        searchInput.addEventListener('input', filterTable);
        statusFilter.addEventListener('change', filterTable);
        periodFilter.addEventListener('change', filterTable);

        // Delete modal functions
        function showDeleteModal(id, itemName, userName) {
            // console.log(id)
            // console.log(document.getElementById('deleteForm').action = `{{ route('barangKeluarAset.destroy', '') }}/${id}`);
            // console.log(document.getElementById('deleteForm').action = `{{ route('barangKeluarAset.destroy', '') }}${id}`);
            // console.log(document.getElementById('deleteForm').action = `{{ route('barangKeluarAset.destroy', '') }}/${id}`);

            // console.log(document.getElementById('deleteForm').action = `/barang-keluar-aset/${id}/destroy`);

            document.getElementById('deleteItemName').textContent = itemName;
            document.getElementById('deleteItemUser').textContent = userName;
            // document.getElementById('deleteForm').action = `{{ route('barangKeluarAset.destroy', '') }}/${id}`;
            document.getElementById('deleteForm').action = `/barang-keluar-aset/${id}/destroy`;
            
            const modal = document.getElementById('deleteModal');
            const modalContent = document.getElementById('deleteModalContent');
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95');
                modalContent.classList.add('scale-100');
            }, 10);
        }

        function hideDeleteModal() {
            const modal = document.getElementById('deleteModal');
            const modalContent = document.getElementById('deleteModalContent');
            
            modalContent.classList.remove('scale-100');
            modalContent.classList.add('scale-95');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Close modal on outside click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                hideDeleteModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Escape to close modal
            if (e.key === 'Escape') {
                hideDeleteModal();
            }
            
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });

        // Auto-focus search on page load
        document.addEventListener('DOMContentLoaded', function() {
            searchInput.focus();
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
            height: 6px;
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

        /* Table hover effects */
        tbody tr:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        /* Modal animation */
        #deleteModal.hidden #deleteModalContent {
            transform: scale(0.95);
            opacity: 0;
        }

        #deleteModal:not(.hidden) #deleteModalContent {
            transform: scale(1);
            opacity: 1;
        }
    </style>
@endsection
