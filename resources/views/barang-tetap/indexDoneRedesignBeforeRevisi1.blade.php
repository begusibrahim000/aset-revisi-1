@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Data Barang Tetap</h1>
            <p class="text-gray-600 mt-1">Kelola aset tetap dan inventaris perusahaan</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-blue-100 p-2 rounded-lg">
                <i class="fas fa-box text-blue-600 text-xl"></i>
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
                    <p class="text-gray-500 text-sm font-medium">Total Barang</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Kondisi Baik</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return stripos($item->kondisi->name, 'baik') !== false; })->count() }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Perlu Perawatan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return stripos($item->kondisi->name, 'rusak') !== false; })->count() }}</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-xl">
                    <i class="fas fa-exclamation-triangle text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Ditambahkan Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $data->filter(function($item) { return $item->created_at->isToday(); })->count() }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-plus-circle text-purple-600 text-xl"></i>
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
                    <h2 class="text-xl font-bold text-gray-800">Daftar Barang Tetap</h2>
                    <p class="text-gray-600 text-sm mt-1">Kelola semua aset tetap dalam sistem inventaris</p>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Search -->
                    <div class="relative">
                        <input type="text"
                               id="searchInput"
                               placeholder="Cari barang, kode, atau kategori..."
                               class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all w-full sm:w-80">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                    </div>
                    
                    <!-- Filter Dropdown -->
                    <div class="relative">
                        <select id="filterKondisi" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">Semua Kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak">Rusak</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                    </div>
                    
                    <!-- Add Button -->
                    <a href="{{ route('barangTetap.create') }}"
                       class="group bg-gradient-to-r from-blue-600 to-purple-600 text-white px-6 py-2.5 rounded-xl font-medium hover:from-blue-700 hover:to-purple-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Barang</span>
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
                                <i class="fas fa-barcode text-gray-400"></i>
                                <span>Nama Barang</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-barcode text-gray-400"></i>
                                <!-- <span>Kode & Nama</span> -->
                                <span>Kode</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-tags text-gray-400"></i>
                                <span>Kategori</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                                <span>Lokasi</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-clipboard-check text-gray-400"></i>
                                <span>Kondisi</span>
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
                <tbody id="barangTableBody" class="divide-y divide-gray-100">
                    @forelse ($data as $index => $item)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group" data-kategori="{{ strtolower($item->kategori->name) }}" data-kondisi="{{ strtolower($item->kondisi->name) }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="bg-blue-100 text-blue-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gradient-to-br from-blue-500 to-purple-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($item->nama, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                            {{ $item->nama }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <!-- <div class="bg-gradient-to-br from-blue-500 to-purple-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($item->nama, 0, 2)) }}
                                    </div> -->
                                    <div>
                                       <!--  <p class="font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">
                                            {{ $item->nama }}
                                        </p> -->
                                        <!-- <p class="text-gray-500 text-sm">Kode: {{ $item->kode }}</p> -->
                                        <p class="text-gray-500 text-sm">{{ $item->kode }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-green-100 p-2 rounded-lg">
                                        <i class="fas fa-tag text-green-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item->kategori->name }}</p>
                                        <p class="text-gray-500 text-sm">Kategori</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    <div class="bg-orange-100 p-2 rounded-lg">
                                        <i class="fas fa-map-marker-alt text-orange-600 text-sm"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-800">{{ $item->lokasi->name }}</p>
                                        <p class="text-gray-500 text-sm">Lokasi</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @php
                                    $kondisiClass = 'bg-gray-100 text-gray-700';
                                    $kondisiIcon = 'fas fa-question-circle';
                                    
                                    if (stripos($item->kondisi->name, 'baik') !== false) {
                                        $kondisiClass = 'bg-green-100 text-green-700';
                                        $kondisiIcon = 'fas fa-check-circle';
                                    } elseif (stripos($item->kondisi->name, 'rusak') !== false) {
                                        $kondisiClass = 'bg-red-100 text-red-700';
                                        $kondisiIcon = 'fas fa-exclamation-circle';
                                    }
                                @endphp
                                <div class="flex items-center space-x-2">
                                    <span class="{{ $kondisiClass }} px-3 py-1 rounded-full text-sm font-medium flex items-center space-x-1">
                                        <i class="{{ $kondisiIcon }} text-xs"></i>
                                        <span>{{ $item->kondisi->name }}</span>
                                    </span>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View Button -->
                                    <button onclick="viewDetail({{ $item->id }}, '{{ $item->name }}', '{{ $item->kode }}', '{{ $item->kategori->name }}', '{{ $item->lokasi->name }}', '{{ $item->kondisi->name }}')"
                                            class="group bg-blue-100 hover:bg-blue-200 text-blue-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Lihat Detail">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('barangTetap.edit', $item->id) }}"
                                       class="group bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                       title="Edit Barang">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <button onclick="confirmDelete({{ $item->id }}, '{{ $item->name }}', '{{ $item->kode }}')"
                                            class="group bg-red-100 hover:bg-red-200 text-red-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip"
                                            title="Hapus Barang">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Hidden Form for Delete -->
                                    <form id="delete-form-{{ $item->id }}"
                                          action="{{ route('barangTetap.destroy', $item->id) }}"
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
                            <td colspan="6" class="py-12 text-center">
                                <div class="flex flex-col items-center space-y-4">
                                    <div class="bg-gray-100 p-6 rounded-full">
                                        <i class="fas fa-box text-gray-400 text-4xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-600">Belum Ada Barang Tetap</h3>
                                        <p class="text-gray-500 mt-1">Mulai dengan menambahkan barang tetap pertama Anda</p>
                                    </div>
                                    <a href="{{ route('barangTetap.create') }}"
                                       class="bg-blue-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-blue-700 transition-colors flex items-center space-x-2">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Barang Pertama</span>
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
                    <span>Menampilkan <span id="visibleCount">{{ $data->count() }}</span> dari {{ $data->count() }} barang</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Total: {{ $data->count() }} data</span>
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
                            <i class="fas fa-box text-blue-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-gray-800">Detail Barang Tetap</h3>
                            <p class="text-gray-600 text-sm">Informasi lengkap barang</p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Nama Barang</label>
                            <p id="detailNama" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Kode Barang</label>
                            <p id="detailKode" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Kategori</label>
                            <p id="detailKategori" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                    </div>
                    <div class="space-y-4">
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Lokasi</label>
                            <p id="detailLokasi" class="text-lg font-semibold text-gray-800 mt-1"></p>
                        </div>
                        <div class="bg-gray-50 p-4 rounded-xl">
                            <label class="text-sm font-medium text-gray-500">Kondisi</label>
                            <p id="detailKondisi" class="text-lg font-semibold text-gray-800 mt-1"></p>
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
                    <p class="text-gray-700">Apakah Anda yakin ingin menghapus barang:</p>
                    <p class="font-bold text-gray-800 mt-1" id="barangNameToDelete"></p>
                    <p class="text-gray-600 text-sm mt-1">Kode: <span id="barangKodeToDelete"></span></p>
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
            const searchTerm = e.target.value.toLowerCase();
            filterTable();
        });

        // Filter functionality
        document.getElementById('filterKondisi').addEventListener('change', function(e) {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const kondisiFilter = document.getElementById('filterKondisi').value.toLowerCase();
            const tableRows = document.querySelectorAll('#barangTableBody tr');
            let visibleCount = 0;

            tableRows.forEach(row => {
                if (row.querySelector('td[colspan]')) return; // Skip empty state row

                const namaBarang = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const kategori = row.dataset.kategori;
                const kondisi = row.dataset.kondisi;

                const matchesSearch = namaBarang.includes(searchTerm);
                const matchesKondisi = !kondisiFilter || kondisi.includes(kondisiFilter);

                if (matchesSearch && matchesKondisi) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('visibleCount').textContent = visibleCount;
        }

        // View detail function
        function viewDetail(id, nama, kode, kategori, lokasi, kondisi) {
            document.getElementById('detailNama').textContent = nama;
            document.getElementById('detailKode').textContent = kode;
            document.getElementById('detailKategori').textContent = kategori;
            document.getElementById('detailLokasi').textContent = lokasi;
            document.getElementById('detailKondisi').textContent = kondisi;
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Delete confirmation
        function confirmDelete(barangId, barangName, barangKode) {
            deleteFormId = `delete-form-${barangId}`;
            document.getElementById('barangNameToDelete').textContent = barangName;
            document.getElementById('barangKodeToDelete').textContent = barangKode;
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
