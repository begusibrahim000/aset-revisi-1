@extends('layouts.app')
<!-- resources/views/perawatan/index.blade.php -->
@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Perawatan Barang Tetap</h1>
                <p class="text-gray-600 mt-1">Kelola dan pantau perawatan aset tetap perusahaan</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-teal-100 p-2 rounded-lg">
                <i class="fas fa-tools text-teal-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Success Message -->
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl flex items-center space-x-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Perawatan -->
        <div class="bg-gradient-to-br from-teal-500 to-cyan-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-teal-100 text-sm font-medium">Total Perawatan</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->count() }}</p>
                    <p class="text-teal-200 text-xs mt-2">
                        <i class="fas fa-tools mr-1"></i>
                        Semua data
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-clipboard-list text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Sedang Perawatan -->
        <div class="bg-gradient-to-br from-yellow-500 to-orange-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-yellow-100 text-sm font-medium">Sedang Perawatan</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return $item->status == 'proses'; })->count() }}</p>
                    <p class="text-yellow-200 text-xs mt-2">
                        <i class="fas fa-cog fa-spin mr-1"></i>
                        Dalam proses
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-cog text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Selesai -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Selesai</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return $item->status == 'selesai'; })->count() }}</p>
                    <p class="text-green-200 text-xs mt-2">
                        <i class="fas fa-check-circle mr-1"></i>
                        Sudah diperbaiki
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Hari Ini -->
        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Hari Ini</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->tanggal_masuk)->isToday(); })->count() }}</p>
                    <p class="text-purple-200 text-xs mt-2">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Perawatan baru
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
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-teal-50 to-cyan-50">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div class="flex items-center space-x-3">
                    <div class="bg-teal-600 p-2 rounded-lg">
                        <i class="fas fa-tools text-white"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Perawatan</h2>
                        <p class="text-gray-600 text-sm">Kelola data perawatan barang tetap</p>
                    </div>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <a href="{{ route('perawatan.create') }}" 
                       class="group bg-gradient-to-r from-teal-600 to-cyan-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-teal-700 hover:to-cyan-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Perawatan</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="p-6 border-b border-gray-100 bg-gray-50">
            <div class="flex flex-col lg:flex-row space-y-4 lg:space-y-0 lg:space-x-4">
                <!-- Search -->
                <div class="flex-1">
                    <div class="relative">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                        <input type="text" 
                               id="searchInput"
                               placeholder="Cari barang, kerusakan, atau status..." 
                               class="w-full pl-10 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200">
                    </div>
                </div>
                
                <!-- Status Filter -->
                <div class="lg:w-48">
                    <select id="statusFilter" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Status</option>
                        <option value="proses">Sedang Proses</option>
                        <option value="selesai">Selesai</option>
                        <option value="pending">Pending</option>
                    </select>
                </div>

                <!-- Period Filter -->
                <div class="lg:w-48">
                    <select id="periodFilter" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-teal-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Periode</option>
                        <option value="today">Hari Ini</option>
                        <option value="week">Minggu Ini</option>
                        <option value="month">Bulan Ini</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-box text-teal-600"></i>
                                <span>Barang</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar-plus text-teal-600"></i>
                                <span>Tgl Masuk</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar-check text-teal-600"></i>
                                <span>Tgl Selesai</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-info-circle text-teal-600"></i>
                                <span>Status</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-exclamation-triangle text-teal-600"></i>
                                <span>Kerusakan</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-cog text-teal-600"></i>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="tableBody" class="bg-white divide-y divide-gray-200">
                    @forelse ($data as $item)
                    <tr class="hover:bg-gray-50 transition-colors duration-200" 
                        data-barang="{{ strtolower($item->barang->nama ?? '') }}"
                        data-kerusakan="{{ strtolower($item->deskripsi_kerusakan) }}"
                        data-status="{{ $item->status }}"
                        data-tanggal="{{ $item->tanggal_masuk }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="bg-teal-100 text-teal-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ substr($item->barang->nama ?? 'N', 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $item->barang->nama ?? '-' }}</p>
                                    <p class="text-gray-500 text-sm">
                                        <i class="fas fa-hashtag mr-1"></i>
                                        {{ $item->barang->kode ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span class="text-gray-800 font-medium">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d-m-Y') }}</span>
                            </div>
                            <p class="text-gray-500 text-sm mt-1">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->diffForHumans() }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($item->tanggal_selesai)
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-calendar-check text-green-500"></i>
                                    <span class="text-gray-800 font-medium">{{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d-m-Y') }}</span>
                                </div>
                                <p class="text-gray-500 text-sm mt-1">{{ \Carbon\Carbon::parse($item->tanggal_selesai)->diffForHumans() }}</p>
                            @else
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-clock text-yellow-500"></i>
                                    <span class="text-gray-500">Belum selesai</span>
                                </div>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusColors = [
                                    'proses' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'selesai' => 'bg-green-100 text-green-800 border-green-200',
                                    'pending' => 'bg-red-100 text-red-800 border-red-200'
                                ];
                                $statusIcons = [
                                    'proses' => 'fas fa-cog fa-spin',
                                    'selesai' => 'fas fa-check-circle',
                                    'pending' => 'fas fa-clock'
                                ];
                            @endphp
                            <span class="inline-flex items-center space-x-1 px-3 py-1 rounded-full text-sm font-medium border {{ $statusColors[$item->status] ?? 'bg-gray-100 text-gray-800 border-gray-200' }}">
                                <i class="{{ $statusIcons[$item->status] ?? 'fas fa-question-circle' }}"></i>
                                <span>{{ ucfirst($item->status) }}</span>
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="max-w-xs">
                                <p class="text-gray-800 font-medium truncate" title="{{ $item->deskripsi_kerusakan }}">
                                    {{ $item->deskripsi_kerusakan }}
                                </p>
                                @if(strlen($item->deskripsi_kerusakan) > 50)
                                    <button class="text-teal-600 text-sm hover:text-teal-700 mt-1" onclick="showFullDescription('{{ addslashes($item->deskripsi_kerusakan) }}')">
                                        Lihat selengkapnya
                                    </button>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <button onclick="confirmDelete({{ $item->id }}, '{{ $item->barang->nama ?? 'Item' }}')" 
                                    class="group bg-red-100 text-red-600 px-3 py-2 rounded-lg font-medium hover:bg-red-200 transition-all duration-200 flex items-center space-x-2">
                                <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                <span>Hapus</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center space-y-4">
                                <div class="bg-gray-100 p-4 rounded-full">
                                    <i class="fas fa-tools text-gray-400 text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-gray-500 font-medium">Belum ada data perawatan</p>
                                    <p class="text-gray-400 text-sm mt-1">Klik tombol "Tambah Perawatan" untuk memulai</p>
                                </div>
                                <a href="{{ route('perawatan.create') }}" 
                                   class="bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 transition-colors">
                                    <i class="fas fa-plus mr-2"></i>
                                    Tambah Perawatan
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95" id="deleteModalContent">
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
                
                <div class="bg-gray-50 rounded-xl p-4 mb-6">
                    <p class="text-gray-700">Apakah Anda yakin ingin menghapus data perawatan untuk:</p>
                    <p class="font-semibold text-gray-800 mt-2" id="deleteItemName"></p>
                </div>
                
                <div class="flex space-x-3">
                    <button onclick="closeDeleteModal()" 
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

    <!-- Description Modal -->
    <div id="descriptionModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full transform transition-all duration-300 scale-95">
            <div class="p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Deskripsi Kerusakan</h3>
                    <button onclick="closeDescriptionModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                <div class="bg-gray-50 rounded-xl p-4">
                    <p class="text-gray-700" id="fullDescription"></p>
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
        const rows = tableBody.querySelectorAll('tr[data-barang]');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusValue = statusFilter.value;
            const periodValue = periodFilter.value;

            rows.forEach(row => {
                const barang = row.dataset.barang;
                const kerusakan = row.dataset.kerusakan;
                const status = row.dataset.status;
                const tanggal = new Date(row.dataset.tanggal);
                const today = new Date();

                // Search filter
                const matchesSearch = barang.includes(searchTerm) || 
                                    kerusakan.includes(searchTerm) || 
                                    status.includes(searchTerm);

                // Status filter
                const matchesStatus = !statusValue || status === statusValue;

                // Period filter
                let matchesPeriod = true;
                if (periodValue === 'today') {
                    matchesPeriod = tanggal.toDateString() === today.toDateString();
                } else if (periodValue === 'week') {
                    const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                    matchesPeriod = tanggal >= weekAgo;
                } else if (periodValue === 'month') {
                    const monthAgo = new Date(today.getFullYear(), today.getMonth() - 1, today.getDate());
                    matchesPeriod = tanggal >= monthAgo;
                }

                row.style.display = matchesSearch && matchesStatus && matchesPeriod ? '' : 'none';
            });
        }

        searchInput.addEventListener('input', filterTable);
        statusFilter.addEventListener('change', filterTable);
        periodFilter.addEventListener('change', filterTable);

        // Delete modal functions
        function confirmDelete(id, name) {
            document.getElementById('deleteItemName').textContent = name;
            // document.getElementById('deleteForm').action = `/perawatan/${id}`;
            document.getElementById('deleteForm').action = `/perawatan/${id}/destroy`; // revisi 1
            document.getElementById('deleteModal').classList.remove('hidden');
            document.getElementById('deleteModalContent').classList.remove('scale-95');
            document.getElementById('deleteModalContent').classList.add('scale-100');
        }

        function closeDeleteModal() {
            document.getElementById('deleteModalContent').classList.remove('scale-100');
            document.getElementById('deleteModalContent').classList.add('scale-95');
            setTimeout(() => {
                document.getElementById('deleteModal').classList.add('hidden');
            }, 150);
        }

        // Description modal functions
        function showFullDescription(description) {
            document.getElementById('fullDescription').textContent = description;
            document.getElementById('descriptionModal').classList.remove('hidden');
        }

        function closeDescriptionModal() {
            document.getElementById('descriptionModal').classList.add('hidden');
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
            
            // Escape to close modals
            if (e.key === 'Escape') {
                closeDeleteModal();
                closeDescriptionModal();
            }
        });

        // Auto-focus search on page load
        searchInput.focus();
    </script>
@endsection
