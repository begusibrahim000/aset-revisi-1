@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Mahasiswa</h1>
                <p class="text-gray-600 mt-1">Kelola informasi mahasiswa dalam sistem</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-emerald-100 p-2 rounded-lg">
                <i class="fas fa-user-graduate text-emerald-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        <!-- Total Mahasiswa -->
        <div class="bg-gradient-to-br from-emerald-500 to-teal-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-emerald-100 text-sm font-medium">Total Mahasiswa</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->count() }}</p>
                    <p class="text-emerald-200 text-xs mt-2">
                        <i class="fas fa-users mr-1"></i>
                        Terdaftar
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-user-graduate text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Mahasiswa Aktif -->
        <div class="bg-gradient-to-br from-blue-500 to-indigo-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-medium">Aktif</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return strtolower($item->status) === 'aktif'; })->count() }}</p>
                    <p class="text-blue-200 text-xs mt-2">
                        <i class="fas fa-check-circle mr-1"></i>
                        Status aktif
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-user-check text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Mahasiswa Non-Aktif -->
        <div class="bg-gradient-to-br from-orange-500 to-red-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-orange-100 text-sm font-medium">Non-Aktif</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return strtolower($item->status) !== 'aktif'; })->count() }}</p>
                    <p class="text-orange-200 text-xs mt-2">
                        <i class="fas fa-user-times mr-1"></i>
                        Status non-aktif
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-user-times text-2xl"></i>
                </div>
            </div>
        </div>

        <!-- Mahasiswa Baru -->
        <div class="bg-gradient-to-br from-purple-500 to-pink-500 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-medium">Mahasiswa Baru</p>
                    <p class="text-3xl font-bold mt-1">{{ $data->filter(function($item) { return substr($item->nim, 0, 4) === date('Y'); })->count() }}</p>
                    <p class="text-purple-200 text-xs mt-2">
                        <i class="fas fa-user-plus mr-1"></i>
                        Tahun {{ date('Y') }}
                    </p>
                </div>
                <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                    <i class="fas fa-user-plus text-2xl"></i>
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
                    <div class="bg-emerald-100 p-2 rounded-lg">
                        <i class="fas fa-table text-emerald-600"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Mahasiswa</h2>
                        <p class="text-gray-600 text-sm">{{ $data->count() }} mahasiswa terdaftar</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Search -->
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               id="searchInput"
                               class="block w-full pl-10 pr-3 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200" 
                               placeholder="Cari NIM, nama...">
                    </div>

                    <!-- Filter Status -->
                    <select id="statusFilter" class="px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-transparent transition-all duration-200">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="non-aktif">Non-Aktif</option>
                        <option value="lulus">Lulus</option>
                        <option value="cuti">Cuti</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-id-card text-emerald-600"></i>
                                <span>NIM</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-user text-emerald-600"></i>
                                <span>Nama Mahasiswa</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-info-circle text-emerald-600"></i>
                                <span>Status</span>
                            </div>
                        </th>
                        <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-cogs text-emerald-600"></i>
                                <span>Aksi</span>
                            </div>
                        </th>
                    </tr>
                </thead>
                <tbody id="mahasiswaTable" class="bg-white divide-y divide-gray-100">
                    @forelse ($data as $mhs)
                    <tr class="hover:bg-gray-50 transition-colors duration-200 mahasiswa-row" 
                        data-nim="{{ strtolower($mhs->nim) }}" 
                        data-nama="{{ strtolower($mhs->nama) }}" 
                        data-status="{{ strtolower($mhs->status) }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="bg-emerald-100 text-emerald-700 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ substr($mhs->nim, -2) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $mhs->nim }}</p>
                                    <p class="text-gray-500 text-xs">
                                        <i class="fas fa-calendar mr-1"></i>
                                        Angkatan {{ substr($mhs->nim, 0, 4) }}
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-3">
                                <div class="bg-gray-100 text-gray-600 w-10 h-10 rounded-full flex items-center justify-center font-bold text-sm">
                                    {{ strtoupper(substr($mhs->nama, 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $mhs->nama }}</p>
                                    <p class="text-gray-500 text-xs">
                                        <i class="fas fa-user-graduate mr-1"></i>
                                        Mahasiswa
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $statusClass = match(strtolower($mhs->status)) {
                                    'aktif' => 'bg-green-100 text-green-800 border-green-200',
                                    'lulus' => 'bg-blue-100 text-blue-800 border-blue-200',
                                    'cuti' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                    'non-aktif' => 'bg-red-100 text-red-800 border-red-200',
                                    default => 'bg-gray-100 text-gray-800 border-gray-200'
                                };
                                $statusIcon = match(strtolower($mhs->status)) {
                                    'aktif' => 'fas fa-check-circle',
                                    'lulus' => 'fas fa-graduation-cap',
                                    'cuti' => 'fas fa-pause-circle',
                                    'non-aktif' => 'fas fa-times-circle',
                                    default => 'fas fa-question-circle'
                                };
                            @endphp
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium border {{ $statusClass }}">
                                <i class="{{ $statusIcon }} mr-1"></i>
                                {{ ucfirst($mhs->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center space-x-2">
                                <button onclick="viewMahasiswa('{{ $mhs->nim }}', '{{ $mhs->nama }}', '{{ $mhs->status }}')"
                                        class="bg-emerald-100 text-emerald-700 p-2 rounded-lg hover:bg-emerald-200 transition-colors duration-200"
                                        title="Lihat Detail">
                                    <i class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="emptyRow">
                        <td colspan="4" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center space-y-4">
                                <div class="bg-gray-100 p-4 rounded-full">
                                    <i class="fas fa-user-graduate text-gray-400 text-3xl"></i>
                                </div>
                                <div>
                                    <p class="text-lg font-medium text-gray-600">Belum ada data mahasiswa</p>
                                    <p class="text-gray-500 text-sm mt-1">Data mahasiswa akan muncul di sini</p>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- No Results -->
        <div id="noResults" class="hidden px-6 py-12 text-center">
            <div class="flex flex-col items-center space-y-4">
                <div class="bg-gray-100 p-4 rounded-full">
                    <i class="fas fa-search text-gray-400 text-3xl"></i>
                </div>
                <div>
                    <p class="text-lg font-medium text-gray-600">Tidak ada hasil ditemukan</p>
                    <p class="text-gray-500 text-sm mt-1">Coba ubah kata kunci pencarian atau filter</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Modal -->
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full transform transition-all duration-300 scale-95 opacity-0" id="modalContent">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="bg-emerald-100 p-2 rounded-lg">
                            <i class="fas fa-user-graduate text-emerald-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-800">Detail Mahasiswa</h3>
                    </div>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6 space-y-4">
                <div class="text-center">
                    <div class="bg-emerald-100 text-emerald-700 w-16 h-16 rounded-full flex items-center justify-center font-bold text-xl mx-auto mb-4" id="modalAvatar">
                        
                    </div>
                    <h4 class="text-lg font-bold text-gray-800" id="modalNama"></h4>
                    <p class="text-gray-600" id="modalNim"></p>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Status:</span>
                        <span id="modalStatus" class="font-semibold"></span>
                    </div>
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <span class="text-gray-600">Angkatan:</span>
                        <span id="modalAngkatan" class="font-semibold"></span>
                    </div>
                </div>
            </div>
            
            <div class="p-6 border-t border-gray-100">
                <button onclick="closeModal()" 
                        class="w-full bg-emerald-600 text-white py-3 rounded-xl font-semibold hover:bg-emerald-700 transition-colors duration-200">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const statusFilter = document.getElementById('statusFilter');
        const mahasiswaRows = document.querySelectorAll('.mahasiswa-row');
        const noResults = document.getElementById('noResults');
        const emptyRow = document.getElementById('emptyRow');

        function filterMahasiswa() {
            const searchTerm = searchInput.value.toLowerCase();
            const statusTerm = statusFilter.value.toLowerCase();
            let visibleCount = 0;

            mahasiswaRows.forEach(row => {
                const nim = row.dataset.nim;
                const nama = row.dataset.nama;
                const status = row.dataset.status;

                const matchesSearch = nim.includes(searchTerm) || nama.includes(searchTerm);
                const matchesStatus = statusTerm === '' || status === statusTerm;

                if (matchesSearch && matchesStatus) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            // Show/hide no results message
            if (visibleCount === 0 && mahasiswaRows.length > 0) {
                noResults.classList.remove('hidden');
                if (emptyRow) emptyRow.style.display = 'none';
            } else {
                noResults.classList.add('hidden');
                if (emptyRow && visibleCount === 0) emptyRow.style.display = '';
            }
        }

        searchInput.addEventListener('input', filterMahasiswa);
        statusFilter.addEventListener('change', filterMahasiswa);

        // Modal functions
        function viewMahasiswa(nim, nama, status) {
            document.getElementById('modalNim').textContent = nim;
            document.getElementById('modalNama').textContent = nama;
            document.getElementById('modalStatus').textContent = status.charAt(0).toUpperCase() + status.slice(1);
            document.getElementById('modalAngkatan').textContent = nim.substring(0, 4);
            document.getElementById('modalAvatar').textContent = nim.slice(-2);
            
            const modal = document.getElementById('detailModal');
            const modalContent = document.getElementById('modalContent');
            
            modal.classList.remove('hidden');
            setTimeout(() => {
                modalContent.classList.remove('scale-95', 'opacity-0');
                modalContent.classList.add('scale-100', 'opacity-100');
            }, 10);
        }

        function closeModal() {
            const modal = document.getElementById('detailModal');
            const modalContent = document.getElementById('modalContent');
            
            modalContent.classList.remove('scale-100', 'opacity-100');
            modalContent.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 300);
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + K for search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                searchInput.focus();
            }
            
            // Escape to close modal
            if (e.key === 'Escape') {
                closeModal();
            }
        });

        // Click outside modal to close
        document.getElementById('detailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    </script>
@endsection
