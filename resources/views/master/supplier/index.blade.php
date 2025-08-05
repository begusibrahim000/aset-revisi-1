@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Master Supplier</h1>
            <p class="text-gray-600 mt-1">Kelola data supplier untuk pengadaan aset dan inventaris</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i class="fas fa-truck text-green-600 text-xl"></i>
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
                    <p class="text-gray-500 text-sm font-medium">Total Supplier</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $suppliers->count() }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-xl">
                    <i class="fas fa-truck text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-green-500 text-sm font-medium flex items-center">
                    <i class="fas fa-arrow-up mr-1"></i>
                    +5%
                </span>
                <span class="text-gray-500 text-sm ml-2">dari bulan lalu</span>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Supplier Aktif</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $suppliers->count() }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-xl">
                    <i class="fas fa-check-circle text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-blue-500 text-sm font-medium">100% aktif</span>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Dengan Email</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ $suppliers->whereNotNull('email')->count() }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-xl">
                    <i class="fas fa-envelope text-purple-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-purple-500 text-sm font-medium">
                    {{ round(($suppliers->whereNotNull('email')->count() / max($suppliers->count(), 1)) * 100) }}% coverage
                </span>
            </div>
        </div>
        
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Ditambahkan Hari Ini</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">0</p>
                </div>
                <div class="bg-orange-100 p-3 rounded-xl">
                    <i class="fas fa-plus-circle text-orange-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-gray-500 text-sm font-medium">Hari ini</span>
            </div>
        </div>
    </div>

    <!-- Main Content Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Daftar Supplier</h2>
                    <p class="text-gray-600 text-sm mt-1">Kelola semua supplier yang terdaftar dalam sistem</p>
                </div>
                
                <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-3">
                    <!-- Filter Dropdown -->
                    <div class="relative">
                        <select id="filterSelect" class="appearance-none bg-white border border-gray-200 rounded-xl px-4 py-2.5 pr-8 focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all">
                            <option value="">Semua Supplier</option>
                            <option value="with-email">Dengan Email</option>
                            <option value="without-email">Tanpa Email</option>
                            <option value="recent">Terbaru</option>
                        </select>
                        <i class="fas fa-chevron-down absolute right-3 top-3.5 text-gray-400 pointer-events-none"></i>
                    </div>
                    
                    <!-- Search -->
                    <div class="relative">
                        <input type="text" 
                               id="searchInput"
                               placeholder="Cari supplier..." 
                               class="pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all w-full sm:w-64">
                        <i class="fas fa-search absolute left-3 top-3.5 text-gray-400"></i>
                    </div>
                    
                    <!-- Export Button -->
                    <button class="bg-gray-100 text-gray-700 px-4 py-2.5 rounded-xl font-medium hover:bg-gray-200 transition-colors flex items-center space-x-2">
                        <i class="fas fa-download"></i>
                        <span>Export</span>
                    </button>
                    
                    <!-- Add Button -->
                    <a href="{{ route('supplier.create') }}" 
                       class="group bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-2.5 rounded-xl font-medium hover:from-green-700 hover:to-emerald-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Supplier</span>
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
                                <i class="fas fa-building text-gray-400"></i>
                                <span>Supplier</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-phone text-gray-400"></i>
                                <span>Kontak</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-envelope text-gray-400"></i>
                                <span>Email</span>
                            </div>
                        </th>
                        <th class="text-left py-4 px-6 font-semibold text-gray-700 text-sm uppercase tracking-wider">
                            <div class="flex items-center space-x-2">
                                <i class="fas fa-map-marker-alt text-gray-400"></i>
                                <span>Alamat</span>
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
                <tbody id="supplierTableBody" class="divide-y divide-gray-100">
                    @forelse ($suppliers as $index => $supplier)
                        <tr class="hover:bg-gray-50 transition-colors duration-200 group" data-supplier-info="{{ json_encode(['email' => $supplier->email, 'created_at' => $supplier->created_at->toDateString()]) }}">
                            <td class="py-4 px-6">
                                <div class="flex items-center">
                                    <div class="bg-green-100 text-green-600 w-8 h-8 rounded-lg flex items-center justify-center text-sm font-semibold">
                                        {{ $index + 1 }}
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3">
                                    <div class="bg-gradient-to-br from-green-500 to-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-sm">
                                        {{ strtoupper(substr($supplier->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-800 group-hover:text-green-600 transition-colors">
                                            {{ $supplier->name }}
                                        </p>
                                        <p class="text-gray-500 text-sm">Supplier ID: #{{ str_pad($supplier->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-2">
                                    @if($supplier->contact)
                                        <div class="bg-blue-100 p-1.5 rounded-lg">
                                            <i class="fas fa-phone text-blue-600 text-xs"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $supplier->contact }}</p>
                                            <p class="text-gray-500 text-sm">Telepon</p>
                                        </div>
                                    @else
                                        <div class="flex items-center space-x-2 text-gray-400">
                                            <i class="fas fa-phone-slash text-sm"></i>
                                            <span class="text-sm">Tidak ada</span>
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="py-4 px-6">
                                @if($supplier->email)
                                    <div class="flex items-center space-x-2">
                                        <div class="bg-purple-100 p-1.5 rounded-lg">
                                            <i class="fas fa-envelope text-purple-600 text-xs"></i>
                                        </div>
                                        <div>
                                            <p class="text-gray-800 font-medium">{{ $supplier->email }}</p>
                                            <p class="text-gray-500 text-sm">Email aktif</p>
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center space-x-2 text-gray-400">
                                        <i class="fas fa-envelope-open text-sm"></i>
                                        <span class="text-sm">Tidak ada email</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                @if($supplier->address)
                                    <div class="flex items-start space-x-2">
                                        <div class="bg-orange-100 p-1.5 rounded-lg mt-0.5">
                                            <i class="fas fa-map-marker-alt text-orange-600 text-xs"></i>
                                        </div>
                                        <div class="max-w-xs">
                                            <p class="text-gray-800 font-medium text-sm leading-relaxed">{{ Str::limit($supplier->address, 50) }}</p>
                                            @if(strlen($supplier->address) > 50)
                                                <button class="text-green-600 text-xs hover:text-green-700 mt-1" onclick="showFullAddress('{{ addslashes($supplier->address) }}')">
                                                    Lihat selengkapnya
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                @else
                                    <div class="flex items-center space-x-2 text-gray-400">
                                        <i class="fas fa-map-marker-slash text-sm"></i>
                                        <span class="text-sm">Tidak ada alamat</span>
                                    </div>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View Button -->
                                    <button onclick="showSupplierDetail({{ json_encode($supplier) }})" 
                                            class="group bg-blue-100 hover:bg-blue-200 text-blue-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip" 
                                            title="Lihat Detail">
                                        <i class="fas fa-eye group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Edit Button -->
                                    <a href="{{ route('supplier.edit', $supplier->id) }}" 
                                       class="group bg-yellow-100 hover:bg-yellow-200 text-yellow-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip" 
                                       title="Edit Supplier">
                                        <i class="fas fa-edit group-hover:scale-110 transition-transform"></i>
                                    </a>
                                    
                                    <!-- Delete Button -->
                                    <button onclick="confirmDelete({{ $supplier->id }}, '{{ $supplier->name }}')" 
                                            class="group bg-red-100 hover:bg-red-200 text-red-700 p-2.5 rounded-lg transition-all duration-200 hover:scale-110 tooltip" 
                                            title="Hapus Supplier">
                                        <i class="fas fa-trash group-hover:scale-110 transition-transform"></i>
                                    </button>
                                    
                                    <!-- Hidden Form for Delete -->
                                    <form id="delete-form-{{ $supplier->id }}" 
                                          action="{{ route('supplier.destroy', $supplier->id) }}" 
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
                                        <i class="fas fa-truck text-gray-400 text-4xl"></i>
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-600">Belum Ada Supplier</h3>
                                        <p class="text-gray-500 mt-1">Mulai dengan menambahkan supplier pertama Anda</p>
                                    </div>
                                    <a href="{{ route('supplier.create') }}" 
                                       class="bg-green-600 text-white px-6 py-2.5 rounded-xl font-medium hover:bg-green-700 transition-colors flex items-center space-x-2">
                                        <i class="fas fa-plus"></i>
                                        <span>Tambah Supplier Pertama</span>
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
                    <span>Menampilkan {{ $suppliers->count() }} supplier</span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Total: {{ $suppliers->count() }} data</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Supplier Detail Modal -->
    <div id="detailModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div id="detailAvatar" class="bg-gradient-to-br from-green-500 to-emerald-600 w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg">
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800" id="detailName"></h3>
                            <p class="text-gray-600 text-sm" id="detailId"></p>
                        </div>
                    </div>
                    <button onclick="closeDetailModal()" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Kontak</label>
                            <div class="mt-2 flex items-center space-x-2">
                                <i class="fas fa-phone text-blue-600"></i>
                                <span id="detailContact" class="text-gray-800 font-medium"></span>
                            </div>
                        </div>
                        
                        <div>
                            <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Email</label>
                            <div class="mt-2 flex items-center space-x-2">
                                <i class="fas fa-envelope text-purple-600"></i>
                                <span id="detailEmail" class="text-gray-800 font-medium"></span>
                            </div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Alamat</label>
                        <div class="mt-2 flex items-start space-x-2">
                            <i class="fas fa-map-marker-alt text-orange-600 mt-1"></i>
                            <p id="detailAddress" class="text-gray-800 font-medium leading-relaxed"></p>
                        </div>
                    </div>
                </div>
                
                <div class="mt-6 pt-6 border-t border-gray-100">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500">Dibuat:</span>
                            <span id="detailCreated" class="font-medium text-gray-800 ml-2"></span>
                        </div>
                        <div>
                            <span class="text-gray-500">Diupdate:</span>
                            <span id="detailUpdated" class="font-medium text-gray-800 ml-2"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Address Modal -->
    <div id="addressModal" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-map-marker-alt text-orange-600"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Alamat Lengkap</h3>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-xl">
                    <p id="fullAddress" class="text-gray-800 leading-relaxed"></p>
                </div>
                
                <div class="mt-6 flex justify-end">
                    <button onclick="closeAddressModal()" 
                            class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-200 transition-colors">
                        Tutup
                    </button>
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
                    <p class="text-gray-700">Apakah Anda yakin ingin menghapus supplier:</p>
                    <p class="font-bold text-gray-800 mt-1" id="supplierNameToDelete"></p>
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
        document.getElementById('filterSelect').addEventListener('change', function(e) {
            filterTable();
        });

        function filterTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const filterValue = document.getElementById('filterSelect').value;
            const tableRows = document.querySelectorAll('#supplierTableBody tr');
            
            tableRows.forEach(row => {
                if (row.querySelector('td[colspan]')) return; // Skip empty state row
                
                const supplierName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const supplierData = JSON.parse(row.dataset.supplierInfo || '{}');
                
                let showRow = true;
                
                // Apply search filter
                if (searchTerm && !supplierName.includes(searchTerm)) {
                    showRow = false;
                }
                
                // Apply dropdown filter
                if (filterValue) {
                    switch(filterValue) {
                        case 'with-email':
                            if (!supplierData.email) showRow = false;
                            break;
                        case 'without-email':
                            if (supplierData.email) showRow = false;
                            break;
                        case 'recent':
                            const createdDate = new Date(supplierData.created_at);
                            const weekAgo = new Date();
                            weekAgo.setDate(weekAgo.getDate() - 7);
                            if (createdDate < weekAgo) showRow = false;
                            break;
                    }
                }
                
                row.style.display = showRow ? '' : 'none';
            });
        }

        // Show supplier detail
        function showSupplierDetail(supplier) {
            document.getElementById('detailAvatar').textContent = supplier.name.substring(0, 2).toUpperCase();
            document.getElementById('detailName').textContent = supplier.name;
            document.getElementById('detailId').textContent = `Supplier ID: #${String(supplier.id).padStart(4, '0')}`;
            document.getElementById('detailContact').textContent = supplier.contact || 'Tidak ada';
            document.getElementById('detailEmail').textContent = supplier.email || 'Tidak ada';
            document.getElementById('detailAddress').textContent = supplier.address || 'Tidak ada';
            document.getElementById('detailCreated').textContent = new Date(supplier.created_at).toLocaleDateString('id-ID');
            document.getElementById('detailUpdated').textContent = new Date(supplier.updated_at).toLocaleDateString('id-ID');
            
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }

        // Show full address
        function showFullAddress(address) {
            document.getElementById('fullAddress').textContent = address;
            document.getElementById('addressModal').classList.remove('hidden');
        }

        function closeAddressModal() {
            document.getElementById('addressModal').classList.add('hidden');
        }

        // Delete confirmation
        function confirmDelete(supplierId, supplierName) {
            deleteFormId = `delete-form-${supplierId}`;
            document.getElementById('supplierNameToDelete').textContent = supplierName;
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

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Escape to close modals
            if (e.key === 'Escape') {
                closeDetailModal();
                closeAddressModal();
                closeDeleteModal();
            }
            
            // Ctrl/Cmd + K to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                document.getElementById('searchInput').focus();
            }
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
        
        tr {
            animation: fadeInUp 0.3s ease-out;
        }
        
        .group:hover .group-hover\:scale-110 {
            transform: scale(1.1);
        }
        
        .group:hover .group-hover\:rotate-90 {
            transform: rotate(90deg);
        }
    </style>
@endsection
