@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Histori Pergerakan Stok</h1>
                <p class="text-gray-600 mt-1">Pantau semua pergerakan stok barang consumable</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-gradient-to-r from-violet-100 to-purple-100 p-2 rounded-lg">
                <i class="fas fa-history text-violet-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Histori -->
        <div class="bg-gradient-to-br from-violet-500 to-purple-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-violet-100 text-sm font-medium">Total Histori</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->count() }}</p>
                    <p class="text-violet-200 text-xs mt-2">
                        <i class="fas fa-list mr-1"></i>
                        Semua pergerakan
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-history text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Barang Masuk -->
        <div class="bg-gradient-to-br from-green-500 to-emerald-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-medium">Barang Masuk</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return $item->jenis == 'masuk'; })->count() }}</p>
                    <p class="text-green-200 text-xs mt-2">
                        <i class="fas fa-arrow-down mr-1"></i>
                        Penambahan stok
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-plus-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Barang Keluar -->
        <div class="bg-gradient-to-br from-red-500 to-pink-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-red-100 text-sm font-medium">Barang Keluar</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return $item->jenis == 'keluar'; })->count() }}</p>
                    <p class="text-red-200 text-xs mt-2">
                        <i class="fas fa-arrow-up mr-1"></i>
                        Pengurangan stok
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-minus-circle text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Hari Ini -->
        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Hari Ini</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->waktu)->isToday(); })->count() }}</p>
                    <p class="text-blue-200 text-xs mt-2">
                        <i class="fas fa-calendar-day mr-1"></i>
                        Pergerakan baru
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-calendar-day text-2xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
            <!-- Search -->
            <div class="flex-1 max-w-md">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i class="fas fa-search text-gray-400"></i>
                    </div>
                    <input type="text" 
                           id="searchInput"
                           class="block w-full pl-10 pr-3 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-transparent transition-all duration-200" 
                           placeholder="Cari barang, sumber, atau keterangan...">
                </div>
            </div>

            <!-- Filters -->
            <div class="flex flex-wrap items-center space-x-4">
                <!-- Jenis Filter -->
                <select id="jenisFilter" class="px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-transparent">
                    <option value="">Semua Jenis</option>
                    <option value="masuk">Masuk</option>
                    <option value="keluar">Keluar</option>
                </select>

                <!-- Periode Filter -->
                <select id="periodeFilter" class="px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-violet-500 focus:border-transparent">
                    <option value="">Semua Periode</option>
                    <option value="today">Hari Ini</option>
                    <option value="week">Minggu Ini</option>
                    <option value="month">Bulan Ini</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gradient-to-r from-violet-50 to-purple-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clock text-violet-600"></i>
                                <span>Waktu</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-box text-violet-600"></i>
                                <span>Barang</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-exchange-alt text-violet-600"></i>
                                <span>Jenis</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-sort-numeric-up text-violet-600"></i>
                                <span>Jumlah</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-source text-violet-600"></i>
                                <span>Sumber</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-comment text-violet-600"></i>
                                <span>Keterangan</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="historyTableBody" class="bg-white divide-y divide-gray-200">
                    @forelse ($data as $h)
                    <tr class="hover:bg-gray-50 transition-colors duration-200 history-row" 
                        data-jenis="{{ $h->jenis }}" 
                        data-waktu="{{ $h->waktu }}"
                        data-search="{{ strtolower($h->barang->name . ' ' . $h->sumber . ' ' . $h->keterangan) }}">
                        <!-- Waktu -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="bg-violet-100 p-2 rounded-lg">
                                    <i class="fas fa-clock text-violet-600 text-sm"></i>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ \Carbon\Carbon::parse($h->waktu)->format('d-m-Y') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ \Carbon\Carbon::parse($h->waktu)->format('H:i') }}
                                    </div>
                                </div>
                            </div>
                        </td>

                        <!-- Barang -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="bg-gray-100 w-10 h-10 rounded-full flex items-center justify-center">
                                    <span class="text-sm font-bold text-gray-600">
                                        {{ strtoupper(substr($h->barang->name, 0, 2)) }}
                                    </span>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $h->barang->name }}</div>
                                </div>
                            </div>
                        </td>

                        <!-- Jenis -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($h->jenis == 'masuk')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    <i class="fas fa-arrow-down mr-1"></i>
                                    Masuk
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    <i class="fas fa-arrow-up mr-1"></i>
                                    Keluar
                                </span>
                            @endif
                        </td>

                        <!-- Jumlah -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                @if($h->jenis == 'masuk')
                                    <span class="text-lg font-bold text-green-600">+{{ $h->jumlah }}</span>
                                @else
                                    <span class="text-lg font-bold text-red-600">-{{ $h->jumlah }}</span>
                                @endif
                            </div>
                        </td>

                        <!-- Sumber -->
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $h->sumber }}</div>
                        </td>

                        <!-- Keterangan -->
                        <td class="px-6 py-4">
                            <div class="text-sm text-gray-900 max-w-xs truncate" title="{{ $h->keterangan }}">
                                {{ $h->keterangan ?: '-' }}
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyState">
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center space-y-4">
                                <div class="bg-gray-100 p-4 rounded-full">
                                    <i class="fas fa-history text-gray-400 text-2xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-gray-900">Belum ada histori pergerakan</p>
                                    <p class="text-gray-500 mt-1">Histori akan muncul setelah ada transaksi barang masuk/keluar</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results State -->
        <div id="noResults" class="hidden px-6 py-12 text-center">
            <div class="flex flex-col items-center space-y-4">
                <div class="bg-gray-100 p-4 rounded-full">
                    <i class="fas fa-search text-gray-400 text-2xl"></i>
                </div>
                <div>
                    <p class="text-lg font-medium text-gray-900">Tidak ada hasil ditemukan</p>
                    <p class="text-gray-500 mt-1">Coba ubah kata kunci pencarian atau filter</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.getElementById('searchInput');
        const jenisFilter = document.getElementById('jenisFilter');
        const periodeFilter = document.getElementById('periodeFilter');
        const historyRows = document.querySelectorAll('.history-row');
        const noResults = document.getElementById('noResults');
        const tableBody = document.getElementById('historyTableBody');

        function filterTable() {
            const searchTerm = searchInput.value.toLowerCase();
            const jenisValue = jenisFilter.value;
            const periodeValue = periodeFilter.value;
            let visibleRows = 0;

            historyRows.forEach(row => {
                const searchData = row.dataset.search;
                const jenisData = row.dataset.jenis;
                const waktuData = row.dataset.waktu;
                
                let showRow = true;

                // Search filter
                if (searchTerm && !searchData.includes(searchTerm)) {
                    showRow = false;
                }

                // Jenis filter
                if (jenisValue && jenisData !== jenisValue) {
                    showRow = false;
                }

                // Periode filter
                if (periodeValue) {
                    const waktu = new Date(waktuData);
                    const today = new Date();
                    
                    switch(periodeValue) {
                        case 'today':
                            if (waktu.toDateString() !== today.toDateString()) {
                                showRow = false;
                            }
                            break;
                        case 'week':
                            const weekAgo = new Date(today.getTime() - 7 * 24 * 60 * 60 * 1000);
                            if (waktu < weekAgo) {
                                showRow = false;
                            }
                            break;
                        case 'month':
                            const monthAgo = new Date(today.getFullYear(), today.getMonth() - 1, today.getDate());
                            if (waktu < monthAgo) {
                                showRow = false;
                            }
                            break;
                    }
                }

                if (showRow) {
                    row.style.display = '';
                    visibleRows++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleRows === 0 && historyRows.length > 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        // Event listeners
        searchInput.addEventListener('input', filterTable);
        jenisFilter.addEventListener('change', filterTable);
        periodeFilter.addEventListener('change', filterTable);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
        });

        // Auto-focus search on page load
        searchInput.focus();
    </script>

    <style>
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

        /* Smooth transitions */
        .history-row {
            transition: all 0.2s ease;
        }

        .history-row:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
    </style>
@endsection
