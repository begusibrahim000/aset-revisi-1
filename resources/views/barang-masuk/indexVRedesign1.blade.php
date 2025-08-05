@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Transaksi Barang Masuk</h1>
            <p class="text-gray-600 mt-1">Kelola dan monitor semua transaksi barang masuk</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-arrow-down text-blue-600 text-xl"></i>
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
                    <p class="text-gray-500 text-sm font-medium">Total Transaksi</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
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
                    <i class="fas fa-boxes text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Transaksi Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return \Carbon\Carbon::parse($item->tanggal_masuk)->isToday(); })->count() }}</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-xl">
                    <i class="fas fa-calendar-day text-orange-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Supplier Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->pluck('supplier.name')->filter()->unique()->count() }}</p>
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
                    <p class="text-gray-600 text-sm mt-1">Monitor semua aktivitas barang masuk ke inventaris</p>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Date Range Filter -->
                    <div class="flex space-x-2">
                        <div class="relative">
                            <input type="date"
                                   id="startDate"
                                   class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm">
                            <i class="fas fa-calendar absolute left-3 top-3.5 text-gray-400 text-sm"></i>
                        </div>
                        <div class="relative">
                            <input type="date"
                                   id="endDate"
                                   class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-sm">
                            <i class="fas fa-calendar absolute left-3 top-3.5 text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    
                    <!-- Search -->
                    <div class="relative">
                        <input type="text"
                               id="searchInput"
                               placeholder="Cari barang, supplier, atau keterangan..."
                               class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all w-full sm:w-80">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                    </div>
                    
                    <!-- Filter Dropdown -->
                    <div class="relative">
                        <select id="filterSupplier" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Semua Supplier</option>
                            @foreach($data->pluck('supplier.name')->filter()->unique() as $supplier)
                                <option value="{{ strtolower($supplier) }}">{{ $supplier }}</option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                    </div>
                    
                    <!-- Add Button -->
                    <a href="{{ route('barangMasuk.create') }}"
                       class="group bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2.5 rounded-xl font-medium hover:from-blue-700 hover:to-indigo-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Transaksi</span>
                    </a>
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
                        @php
                            $tanggalMasuk = \Carbon\Carbon::parse($item->tanggal_masuk);
                            $isToday = $tanggalMasuk->isToday();
                            $isRecent = $tanggalMasuk->diffInDays(now()) <= 7;
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group {{ $isToday ? 'bg-blue-50' : '' }}" 
                            data-tanggal="{{ $tanggalMasuk->format('Y-m-d') }}"
                            data-barang="{{ strtolower($item->barang->nama ?? '') }}"
                            data-supplier="{{ strtolower($item->supplier->name ?? '') }}"
                            data-keterangan="{{ strtolower($item->keterangan ?? '') }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 text-blue-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gradient-to-br from-blue-500 to-indigo-600 w-12 h-12 rounded-xl flex items-center justify-center text-white">
                                        <i class="fas fa-calendar-alt"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800">
                                            {{ $tanggalMasuk->format('d M Y') }}
                                        </p>
                                        <div class="flex items-center space-x-2">
                                            <p class="text-gray-500 text-sm">{{ $tanggalMasuk->format('H:i') }}</p>
                                            @if($isToday)
                                                <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                                    Hari Ini
                                                </span>
                                            @elseif($isRecent)
                                                <span class="bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full text-xs font-medium">
                                                    {{ $tanggalMasuk->diffForHumans() }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-green-100 p-2 rounded-lg">
                                        <i class="fas fa-box text-green-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                            {{ $item->barang->nama ?? '-' }}
                                        </p>
                                        <p class="text-gray-500 text-sm">
                                            {{ $item->barang->kode ?? 'Kode tidak tersedia' }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-orange-100 p-2 rounded-lg">
                                        <i class="fas fa-sort-numeric-up text-orange-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-bold text-2xl text-gray-800">{{ number_format($item->jumlah) }}</p>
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
                                        <p class="text-gray-700 text-sm line-clamp-2">{{ $item->keterangan }}</p>
                                    @else
                                        <span class="text-gray-400 text-sm italic">Tidak ada keterangan</span>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View Button -->
                                    <button onclick="viewDetail({{ $item->id }}, '{{ $tanggalMasuk->format('d M Y H:i') }}', '{{ $item->barang->nama ?? '-' }}', {{ $item->jumlah }}, '{{ $item->supplier->name ?? '-' }}', '{{ $item->keterangan ?? '' }}')"
                                            class="group bg-blue-100 hover:bg-blue-200 text-blue-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Lihat Detail">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Delete Button -->
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ $item->barang->nama ?? 'Transaksi' }}', '{{ $tanggalMasuk->format('d M Y') }}')"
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
                                       class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-blue-700 transition-colors flex items-center space-x-2">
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

        <!-- Footer -->
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
            <div class="flex items-center justify-between text-sm text-gray-600">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-info-circle"></i>
                    <span>Menampilkan <span id="visibleCount">{{ $data->count() }}</span> dari {{ $data->count() }} transaksi</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Total Barang: {{ $data->sum('jumlah') }}</span>
                    <span>Total: {{ $data->count() }} transaksi</span>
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
                        <div class="bg-blue-100 p-3 rounded-full">
                            <i class="fas fa-arrow-down text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Detail Transaksi Barang Masuk</h3>
                            <p class="text-gray-600 text-sm">Informasi lengkap transaksi</p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Tanggal & Waktu</label>
                            <p id="detailTanggal" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Nama Barang</label>
                            <p id="detailBarang" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Jumlah Masuk</label>
                            <p id="detailJumlah" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Supplier</label>
                            <p id="detailSupplier" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Keterangan</label>
                            <p id="detailKeterangan" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                    </div>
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

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            filterTable();
        });

        // Date range filter
        document.getElementById('startDate').addEventListener('change', function(e) {
            filterTable();
        });

        document.getElementById('endDate').addEventListener('change', function(e) {
            filterTable();
        });

        // Supplier filter
        document.getElementById('filterSupplier').addEventListener('change', function(e) {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const supplierFilter = document.getElementById('filterSupplier').value.toLowerCase();
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const tableRows = document.querySelectorAll('#transaksiTableBody tr');
            let visibleCount = 0;

            tableRows.forEach(row => {
                if (row.querySelector('td[colspan]')) return; // Skip empty state row

                const barang = row.dataset.barang;
                const supplier = row.dataset.supplier;
                const keterangan = row.dataset.keterangan;
                const tanggal = row.dataset.tanggal;

                const matchesSearch = barang.includes(searchTerm) || 
                                    supplier.includes(searchTerm) || 
                                    keterangan.includes(searchTerm);

                const matchesSupplier = !supplierFilter || supplier.includes(supplierFilter);

                let matchesDate = true;
                if (startDate && endDate) {
                    matchesDate = tanggal >= startDate && tanggal <= endDate;
                } else if (startDate) {
                    matchesDate = tanggal >= startDate;
                } else if (endDate) {
                    matchesDate = tanggal <= endDate;
                }

                if (matchesSearch && matchesSupplier && matchesDate) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('visibleCount').textContent = visibleCount;
        }

        // View detail function
        function viewDetail(id, tanggal, barang, jumlah, supplier, keterangan) {
            document.getElementById('detailTanggal').textContent = tanggal;
            document.getElementById('detailBarang').textContent = barang;
            document.getElementById('detailJumlah').textContent = jumlah + ' unit';
            document.getElementById('detailSupplier').textContent = supplier;
            document.getElementById('detailKeterangan').textContent = keterangan || 'Tidak ada keterangan';
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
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
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDetailModal();
                closeDeleteModal();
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

        // Set default date range (last 30 days)
        const today = new Date();
        const thirtyDaysAgo = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));
        
        document.getElementById('endDate').value = today.toISOString().split('T')[0];
        document.getElementById('startDate').value = thirtyDaysAgo.toISOString().split('T')[0];
    </script>

    <style>
        .tooltip {
            position: relative;
        }

        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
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

        /* Highlight today's transactions */
        .bg-blue-50 {
            background-color: #eff6ff;
        }
    </style>
@endsection
