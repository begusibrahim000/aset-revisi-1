@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Transaksi Barang Masuk</h1>
            <p class="text-gray-600 mt-1">Kelola transaksi penerimaan barang dan stok masuk</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-indigo-100 p-2 rounded-lg">
                <i class="fas fa-arrow-down text-indigo-600 text-xl"></i>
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
                <button onclick="closeAlert('success-alert')" class="ml-auto text-green-500 hover:text-green-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Message Alert -->
    @if(session('message'))
        <div id="message-alert" class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-center">
                <div class="bg-red-100 p-2 rounded-full mr-3">
                    <i class="fas fa-exclamation-circle text-red-600"></i>
                </div>
                <div>
                    <p class="text-red-700 font-medium">Peringatan!</p>
                    <p class="text-red-600 text-sm">{{ session('message') }}</p>
                </div>
                <button onclick="closeAlert('message-alert')" class="ml-auto text-red-500 hover:text-red-700">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    @endif

    <!-- Error Alert -->
    @if ($errors->any())
        <div id="error-alert" class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-start">
                <div class="bg-red-100 p-2 rounded-full mr-3">
                    <i class="fas fa-exclamation-triangle text-red-600"></i>
                </div>
                <div class="flex-1">
                    <p class="text-red-700 font-medium mb-2">Terdapat kesalahan:</p>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-red-600 text-sm flex items-center space-x-2">
                                <i class="fas fa-dot-circle text-xs"></i>
                                <span>{{ $error }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <button onclick="closeAlert('error-alert')" class="ml-auto text-red-500 hover:text-red-700">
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
                    <p class="text-gray-500 text-sm font-medium">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->count() }}</p>
                </div>
                <div class="bg-indigo-100 p-3 rounded-xl">
                    <i class="fas fa-receipt text-indigo-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Barang Masuk</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->sum('jumlah') }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-arrow-down text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->tanggal_masuk)->isToday(); })->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-calendar-day text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Supplier Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->pluck('supplier.name')->unique()->filter()->count() }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-truck text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Transaksi Barang Masuk</h2>
                    <p class="text-gray-600 text-sm mt-1">Riwayat penerimaan barang dan penambahan stok</p>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Search -->
                    <div class="relative">
                        <input type="text"
                               id="searchInput"
                               placeholder="Cari barang, supplier, atau keterangan..."
                               class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all w-full sm:w-80">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                    </div>
                    
                    <!-- Filter Dropdown -->
                    <div class="relative">
                        <select id="filterPeriode" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all">
                            <option value="">Semua Periode</option>
                            <option value="hari-ini">Hari Ini</option>
                            <option value="minggu-ini">Minggu Ini</option>
                            <option value="bulan-ini">Bulan Ini</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                    </div>
                    
                    <!-- Add Button -->
                    <a href="{{ route('barangMasuk.create') }}"
                       class="group bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-2.5 rounded-xl font-medium hover:from-indigo-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Barang Masuk</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Search Results Info -->
        <div id="searchResults" class="px-6 py-3 bg-blue-50 border-b border-blue-100 hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2 text-blue-700">
                    <i class="fas fa-search text-sm"></i>
                    <span class="text-sm font-medium">Hasil Pencarian:</span>
                    <span id="searchResultText" class="text-sm"></span>
                </div>
                <button onclick="clearSearch()" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    <i class="fas fa-times mr-1"></i>Hapus Filter
                </button>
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
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-calendar text-gray-400"></i>
                                <span>Tanggal</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-box text-gray-400"></i>
                                <span>Barang</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-sort-numeric-up text-gray-400"></i>
                                <span>Jumlah</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-truck text-gray-400"></i>
                                <span>Supplier</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-sticky-note text-gray-400"></i>
                                <span>Keterangan</span>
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
                <tbody id="transaksiTableBody" class="divide-y divide-gray-100">
                    @forelse ($data as $index => $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group"
                            data-tanggal="{{ $item->tanggal_masuk }}"
                            data-barang="{{ strtolower($item->barang->nama ?? $item->barangTetap->nama ?? '') }}"
                            data-supplier="{{ strtolower($item->supplier->name ?? '') }}"
                            data-keterangan="{{ strtolower($item->keterangan ?? '') }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="bg-indigo-100 text-indigo-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-blue-100 p-2 rounded-lg">
                                        <i class="fas fa-calendar-alt text-blue-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}</p>
                                        <p class="text-gray-500 text-sm">{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('l') }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    @php
                                        $barangNama = $item->barang->nama ?? $item->barangTetap->nama ?? '-';
                                        $jenisBarang = $item->barang ? 'consumable' : 'tetap';
                                        $bgColor = $jenisBarang === 'consumable' ? 'from-green-500 to-blue-600' : 'from-purple-500 to-indigo-600';
                                    @endphp
                                    <div class="bg-gradient-to-br {{ $bgColor }} w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($barangNama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 group-hover:text-indigo-600 transition-colors">
                                            {{ $barangNama }}
                                        </p>
                                        <div class="flex items-center space-x-2">
                                            @if($jenisBarang === 'consumable')
                                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-xs font-medium">
                                                    <i class="fas fa-cube mr-1"></i>Habis Pakai
                                                </span>
                                            @else
                                                <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-md text-xs font-medium">
                                                    <i class="fas fa-desktop mr-1"></i>Barang Tetap
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-green-100 p-2 rounded-lg">
                                        <i class="fas fa-plus text-green-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-green-700 text-lg">+{{ $item->jumlah }}</p>
                                        <p class="text-gray-500 text-sm">unit</p>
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
                                <div class="max-w-xs">
                                    @if($item->keterangan)
                                        <p class="text-gray-700 text-sm truncate" title="{{ $item->keterangan }}">
                                            {{ $item->keterangan }}
                                        </p>
                                    @else
                                        <span class="text-gray-400 text-sm italic">Tidak ada keterangan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center">
                                    <!-- Delete Button -->
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ $barangNama }}', '{{ \Carbon\Carbon::parse($item->tanggal_masuk)->format('d M Y') }}')"
                                            class="group bg-red-100 hover:bg-red-200 text-red-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Hapus Transaksi">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Hidden Form for Delete -->
                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ route('barangMasuk.destroy', $item->id) }}"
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
                            <td colspan="7" class="py-12 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 p-6 rounded-full">
                                        <i class="fas fa-arrow-down text-gray-400 text-4xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-600">Belum Ada Transaksi Barang Masuk</h3>
                                        <p class="text-gray-500 mt-1">Mulai dengan menambahkan transaksi barang masuk pertama</p>
                                    </div>
                                    <a href="{{ route('barangMasuk.create') }}"
                                       class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-indigo-700 transition-colors flex items-center space-x-2">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Transaksi Pertama</span>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results Found -->
        <div id="noResults" class="py-12 text-center hidden">
            <div class="flex flex-col items-center space-y-4">
                <div class="bg-gray-100 p-6 rounded-full">
                    <i class="fas fa-search text-gray-400 text-4xl"></i>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-600">Tidak Ada Hasil Ditemukan</h3>
                    <p class="text-gray-500 mt-1">Coba gunakan kata kunci yang berbeda atau hapus filter</p>
                </div>
                <button onclick="clearSearch()" class="bg-indigo-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-indigo-700 transition-colors flex items-center space-x-2">
                    <i class="fas fa-times"></i>
                    <span>Hapus Filter</span>
                </button>
            </div>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            <div class="flex items-center justify-between text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-info-circle"></i>
                    <span>Menampilkan <span id="visibleCount">{{ $data->count() }}</span> dari {{ $data->count() }} transaksi</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Total Barang Masuk: <span id="totalBarangMasuk">{{ $data->sum('jumlah') }}</span></span>
                    <span>Total: {{ $data->count() }} transaksi</span>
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
                    <p class="text-gray-700">Apakah Anda yakin ingin menghapus transaksi:</p>
                    <p class="font-bold text-gray-800 mt-1" id="transaksiNameToDelete"></p>
                    <p class="text-gray-600 text-sm mt-1">Tanggal: <span id="transaksiDateToDelete"></span></p>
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
        let searchTimeout = null;

        // Search functionality with debounce
        document.getElementById('searchInput').addEventListener('input', function(e) {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                filterTable();
            }, 300);
        });

        // Filter functionality
        document.getElementById('filterPeriode').addEventListener('change', function(e) {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase().trim();
            const periodeFilter = document.getElementById('filterPeriode').value;
            const tableRows = document.querySelectorAll('#transaksiTableBody tr');
            const searchResults = document.getElementById('searchResults');
            const searchResultText = document.getElementById('searchResultText');
            const noResults = document.getElementById('noResults');
            
            let visibleCount = 0;
            let totalBarangMasuk = 0;
            let hasEmptyRow = false;

            tableRows.forEach(row => {
                if (row.querySelector('td[colspan]')) {
                    hasEmptyRow = true;
                    return; // Skip empty state row
                }

                const barang = row.dataset.barang;
                const supplier = row.dataset.supplier;
                const keterangan = row.dataset.keterangan;
                const tanggal = new Date(row.dataset.tanggal);
                const today = new Date();

                // Search functionality
                const matchesSearch = !searchTerm || 
                                     barang.includes(searchTerm) ||
                                     supplier.includes(searchTerm) ||
                                     keterangan.includes(searchTerm);

                let matchesPeriode = true;
                if (periodeFilter === 'hari-ini') {
                    matchesPeriode = tanggal.toDateString() === today.toDateString();
                } else if (periodeFilter === 'minggu-ini') {
                    const weekStart = new Date(today.setDate(today.getDate() - today.getDay()));
                    matchesPeriode = tanggal >= weekStart;
                } else if (periodeFilter === 'bulan-ini') {
                    matchesPeriode = tanggal.getMonth() === today.getMonth() &&
                                    tanggal.getFullYear() === today.getFullYear();
                }

                if (matchesSearch && matchesPeriode) {
                    row.style.display = '';
                    visibleCount++;
                    
                    // Calculate total barang masuk for visible rows
                    const jumlahCell = row.querySelector('td:nth-child(4) p');
                    if (jumlahCell) {
                        const jumlah = parseInt(jumlahCell.textContent.replace('+', '')) || 0;
                        totalBarangMasuk += jumlah;
                    }
                } else {
                    row.style.display = 'none';
                }
            });

            // Update counters
            document.getElementById('visibleCount').textContent = visibleCount;
            document.getElementById('totalBarangMasuk').textContent = totalBarangMasuk;

            // Show/hide search results info
            if (searchTerm || periodeFilter) {
                searchResults.classList.remove('hidden');
                let resultText = '';
                
                if (searchTerm && periodeFilter) {
                    resultText = `"${searchTerm}" dalam ${getFilterText(periodeFilter)} - ${visibleCount} transaksi ditemukan`;
                } else if (searchTerm) {
                    resultText = `"${searchTerm}" - ${visibleCount} transaksi ditemukan`;
                } else if (periodeFilter) {
                    resultText = `${getFilterText(periodeFilter)} - ${visibleCount} transaksi ditemukan`;
                }
                
                searchResultText.textContent = resultText;
            } else {
                searchResults.classList.add('hidden');
            }

            // Show/hide no results message
            if (visibleCount === 0 && !hasEmptyRow) {
                noResults.classList.remove('hidden');
                document.querySelector('.overflow-x-auto').style.display = 'none';
            } else {
                noResults.classList.add('hidden');
                document.querySelector('.overflow-x-auto').style.display = 'block';
            }
        }

        function getFilterText(filter) {
            switch(filter) {
                case 'hari-ini': return 'Hari Ini';
                case 'minggu-ini': return 'Minggu Ini';
                case 'bulan-ini': return 'Bulan Ini';
                default: return 'Semua Periode';
            }
        }

        function clearSearch() {
            document.getElementById('searchInput').value = '';
            document.getElementById('filterPeriode').value = '';
            filterTable();
        }

        // Delete confirmation
        function confirmDelete(transaksiId, barangName, tanggal) {
            deleteFormId = `delete-form-${transaksiId}`;
            document.getElementById('transaksiNameToDelete').textContent = barangName;
            document.getElementById('transaksiDateToDelete').textContent = tanggal;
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

        // Close alert
        function closeAlert(alertId) {
            document.getElementById(alertId).style.display = 'none';
        }

        // Auto close alerts after 5 seconds
        setTimeout(() => {
            const alerts = ['success-alert', 'message-alert', 'error-alert'];
            alerts.forEach(alertId => {
                const alert = document.getElementById(alertId);
                if (alert) {
                    alert.style.opacity = '0';
                    alert.style.transform = 'translateY(-10px)';
                    setTimeout(() => {
                        alert.style.display = 'none';
                    }, 300);
                }
            });
        }, 5000);

        // Close modals when clicking outside
        document.addEventListener('click', function(e) {
            if (e.target.id === 'deleteModal') {
                closeDeleteModal();
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDeleteModal();
            }
            
            // Focus search with Ctrl+F
            if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
        });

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

        // Initialize filter on page load
        document.addEventListener('DOMContentLoaded', function() {
            filterTable();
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
    </style>
@endsection
