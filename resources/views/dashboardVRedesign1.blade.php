<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    </x-slot>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Aset Tetap</p>
                    <p class="text-3xl font-bold text-gray-800">1,234</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-box text-blue-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-green-500 text-sm">+12% dari bulan lalu</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Barang Habis Pakai</p>
                    <p class="text-3xl font-bold text-gray-800">567</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-boxes text-green-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-green-500 text-sm">+8% dari bulan lalu</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold text-gray-800">89</p>
                </div>
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-hand-holding text-yellow-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-yellow-500 text-sm">23 harus dikembalikan</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm stat-card">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Perlu Perawatan</p>
                    <p class="text-3xl font-bold text-gray-800">15</p>
                </div>
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-tools text-red-600 text-xl"></i>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-red-500 text-sm">5 urgent</span>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Statistik Transaksi Bulanan</h3>
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center">
                    <i class="fas fa-chart-line text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">Chart akan ditampilkan di sini</p>
                    <p class="text-sm text-gray-400">Gunakan Chart.js atau library lainnya</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Kategori Aset</h3>
            <div class="h-64 flex items-center justify-center bg-gray-50 rounded-lg">
                <div class="text-center">
                    <i class="fas fa-chart-pie text-4xl text-gray-400 mb-2"></i>
                    <p class="text-gray-500">Pie Chart akan ditampilkan di sini</p>
                    <p class="text-sm text-gray-400">Distribusi kategori aset</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aktivitas Terbaru</h3>
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="bg-blue-100 p-2 rounded-full">
                        <i class="fas fa-plus text-blue-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium">Laptop Dell Latitude ditambahkan</p>
                        <p class="text-gray-500 text-sm">2 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="bg-yellow-100 p-2 rounded-full">
                        <i class="fas fa-hand-holding text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium">Proyektor dipinjam oleh Departemen IT</p>
                        <p class="text-gray-500 text-sm">4 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="bg-green-100 p-2 rounded-full">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium">Printer Canon dikembalikan</p>
                        <p class="text-gray-500 text-sm">6 jam yang lalu</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="bg-red-100 p-2 rounded-full">
                        <i class="fas fa-tools text-red-600"></i>
                    </div>
                    <div>
                        <p class="text-gray-800 font-medium">AC Ruang 101 masuk perawatan</p>
                        <p class="text-gray-500 text-sm">1 hari yang lalu</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Peringatan & Notifikasi</h3>
            <div class="space-y-4">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
                        <p class="text-red-700 font-medium">5 aset perlu perawatan segera</p>
                    </div>
                    <p class="text-red-600 text-sm mt-1">Segera lakukan maintenance untuk mencegah kerusakan</p>
                </div>
                
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-clock text-yellow-500 mr-2"></i>
                        <p class="text-yellow-700 font-medium">23 peminjaman akan jatuh tempo</p>
                    </div>
                    <p class="text-yellow-600 text-sm mt-1">Dalam 3 hari ke depan</p>
                </div>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <p class="text-blue-700 font-medium">Stok kertas A4 menipis</p>
                    </div>
                    <p class="text-blue-600 text-sm mt-1">Tersisa 50 rim, segera lakukan pembelian</p>
                </div>
                
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded">
                    <div class="flex items-center">
                        <i class="fas fa-check-circle text-green-500 mr-2"></i>
                        <p class="text-green-700 font-medium">Backup data berhasil</p>
                    </div>
                    <p class="text-green-600 text-sm mt-1">Backup otomatis dilakukan pukul 02:00</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mt-8">
        <div class="bg-white p-6 rounded-xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('barangTetap.create') }}" 
                   class="flex flex-col items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                    <i class="fas fa-plus-circle text-blue-600 text-2xl mb-2"></i>
                    <span class="text-blue-700 font-medium text-sm">Tambah Aset</span>
                </a>
                
                <a href="{{ route('barangMasuk.create') }}" 
                   class="flex flex-col items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                    <i class="fas fa-arrow-down text-green-600 text-2xl mb-2"></i>
                    <span class="text-green-700 font-medium text-sm">Barang Masuk</span>
                </a>
                
                <a href="{{ route('barangKeluarAset.create') }}" 
                   class="flex flex-col items-center p-4 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition-colors">
                    <i class="fas fa-hand-holding text-yellow-600 text-2xl mb-2"></i>
                    <span class="text-yellow-700 font-medium text-sm">Pinjam Aset</span>
                </a>
                
                <a href="{{ route('perawatan.create') }}" 
                   class="flex flex-col items-center p-4 bg-red-50 rounded-lg hover:bg-red-100 transition-colors">
                    <i class="fas fa-tools text-red-600 text-2xl mb-2"></i>
                    <span class="text-red-700 font-medium text-sm">Perawatan</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
