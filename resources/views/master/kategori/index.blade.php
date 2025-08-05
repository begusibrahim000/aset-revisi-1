@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Master Kategori Barang</h1>
                <p class="text-gray-600 mt-1">Kelola kategori untuk pengelompokan barang</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-indigo-100 p-2 rounded-lg">
                <i class="fas fa-tags text-indigo-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Kategori -->
        <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-100 text-sm font-medium">Total Kategori</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->count() }}</p>
                    <p class="text-indigo-200 text-xs mt-2">
                        <i class="fas fa-tags mr-1"></i>
                        Kategori aktif
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-tags text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Barang -->
        <div class="bg-gradient-to-br from-blue-500 to-cyan-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->sum(function($item) { return $item->barang_tetap_count + $item->barang_consumable_count; }) }}</p>
                    <p class="text-blue-200 text-xs mt-2">
                        <i class="fas fa-boxes mr-1"></i>
                        Semua jenis barang
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-boxes text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Barang Tetap -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Barang Tetap</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->sum('barang_tetap_count') }}</p>
                    <p class="text-green-200 text-xs mt-2">
                        <i class="fas fa-desktop mr-1"></i>
                        Aset tetap
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-desktop text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Barang Consumable -->
        <div class="bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Barang Consumable</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->sum('barang_consumable_count') }}</p>
                    <p class="text-orange-200 text-xs mt-2">
                        <i class="fas fa-shopping-cart mr-1"></i>
                        Barang habis pakai
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-shopping-cart text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-3">
                    <div class="bg-indigo-100 p-2 rounded-lg">
                        <i class="fas fa-list text-indigo-600"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Kategori</h2>
                        <p class="text-gray-600 text-sm">Kelola dan organisir kategori barang</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
                    <!-- Search -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="searchInput"
                               class="pl-10 pr-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 w-full sm:w-64" 
                               placeholder="Cari kategori...">
                    </div>
                    
                    <!-- Add Button -->
                    <a href="{{ route('kategori.create') }}" 
                       class="group bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2 rounded-xl font-semibold hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Kategori</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mx-6 mt-6">
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-r-xl">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle mr-2"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-tag text-indigo-500"></i>
                                <span>Nama Kategori</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-boxes text-blue-500"></i>
                                <span>Jumlah Barang</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center justify-center space-x-2">
                                <i class="fas fa-cogs text-gray-500"></i>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="bg-white divide-y divide-gray-200">
                    @forelse ($data as $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 table-row">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-indigo-100 text-indigo-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr($item->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="text-sm font-semibold text-gray-900 kategori-name">{{ $item->name }}</div>
                                        <div class="text-xs text-gray-500">Kategori Barang</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center space-x-4">
                                    <div class="text-2xl font-bold text-gray-800">
                                        {{ $item->barang_tetap_count + $item->barang_consumable_count }}
                                    </div>
                                    <div class="space-y-1">
                                        <div class="flex items-center space-x-2 text-xs">
                                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                            <span class="text-gray-600">Tetap: {{ $item->barang_tetap_count }}</span>
                                        </div>
                                        <div class="flex items-center space-x-2 text-xs">
                                            <div class="w-2 h-2 bg-orange-500 rounded-full"></div>
                                            <span class="text-gray-600">Consumable: {{ $item->barang_consumable_count }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center space-x-2">
                                    <a href="{{ route('kategori.edit', $item->id) }}" 
                                       class="group bg-yellow-100 text-yellow-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-yellow-200 transition-all duration-200 flex items-center space-x-1"
                                       title="Edit Kategori">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                                        <span>Edit</span>
                                    </a>
                                    <button onclick="confirmDelete('{{ $item->id }}', '{{ $item->name }}')" 
                                            class="group bg-red-100 text-red-700 px-3 py-2 rounded-lg text-sm font-medium hover:bg-red-200 transition-all duration-200 flex items-center space-x-1"
                                            title="Hapus Kategori">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                        <span>Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr id="emptyState">
                            <td colspan="3" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 p-4 rounded-full">
                                        <i class="fas fa-tags text-gray-400 text-3xl"></i>
                                    </div>
                                    <div>
                                        <p class="text-lg font-medium text-gray-600">Belum ada kategori</p>
                                        <p class="text-gray-500 text-sm mt-1">Mulai dengan menambahkan kategori pertama</p>
                                    </div>
                                    <a href="{{ route('kategori.create') }}" 
                                       class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-semibold hover:bg-indigo-700 transition-colors">
                                        <i class="fas fa-plus mr-2"></i>
                                        Tambah Kategori
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results State (Hidden by default) -->
        <div id="noResults" class="hidden px-6 py-12 text-center">
            <div class="flex flex-col items-center space-y-4">
                <div class="bg-gray-100 p-4 rounded-full">
                    <i class="fas fa-search text-gray-400 text-3xl"></i>
                </div>
                <div>
                    <p class="text-lg font-medium text-gray-600">Tidak ada hasil</p>
                    <p class="text-gray-500 text-sm mt-1">Coba ubah kata kunci pencarian</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95" id="modalContent">
            <div class="p-6">
                <div class="flex items-center space-x-4 mb-6">
                    <div class="bg-red-100 p-3 rounded-full">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Konfirmasi Hapus</h3>
                        <p class="text-gray-600 text-sm">Tindakan ini tidak dapat dibatalkan</p>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl mb-6">
                    <p class="text-sm text-gray-700">
                        Apakah Anda yakin ingin menghapus kategori 
                        <span class="font-semibold text-red-600" id="deleteItemName"></span>?
                    </p>
                </div>
                
                <div class="flex space-x-3">
                    <button onclick="closeDeleteModal()" 
                            class="flex-1 bg-gray-100 text-gray-700 px-4 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-colors">
                        Batal
                    </button>
                    <form id="deleteForm" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" 
                                class="w-full bg-red-600 text-white px-4 py-3 rounded-xl font-semibold hover:bg-red-700 transition-colors">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const tableBody = document.getElementById('tableBody');
        const noResults = document.getElementById('noResults');
        const emptyState = document.getElementById('emptyState');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            const rows = tableBody.querySelectorAll('.table-row');
            let visibleRows = 0;

            rows.forEach(row => {
                const kategoriName = row.querySelector('.kategori-name').textContent.toLowerCase();
                
                if (kategoriName.includes(searchTerm)) {
                    row.style.display = '';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide no results state
            if (visibleRows === 0 && searchTerm !== '') {
                noResults.classList.remove('hidden');
                if (emptyState) emptyState.style.display = 'none';
            } else {
                noResults.classList.add('hidden');
                if (emptyState && visibleRows === 0 && searchTerm === '') {
                    emptyState.style.display = '';
                }
            }
        });

        // Delete modal functions
        function confirmDelete(id, name) {
            document.getElementById('deleteItemName').textContent = name;
            document.getElementById('deleteForm').action = `{{ route('kategori.destroy', '') }}/${id}`;
            document.getElementById('deleteModal').classList.remove('hidden');
            
            // Animate modal
            setTimeout(() => {
                document.getElementById('modalContent').classList.remove('scale-95');
                document.getElementById('modalContent').classList.add('scale-100');
            }, 10);
        }

        function closeDeleteModal() {
            document.getElementById('modalContent').classList.remove('scale-100');
            document.getElementById('modalContent').classList.add('scale-95');
            
            setTimeout(() => {
                document.getElementById('deleteModal').classList.add('hidden');
            }, 200);
        }

        // Close modal on outside click
        document.getElementById('deleteModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDeleteModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
            
            // Escape to close modal
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
        });

        // Auto-focus search on page load
        searchInput.focus();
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
    </style>
@endsection
