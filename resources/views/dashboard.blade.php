<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-800">Dashboard</h1>
    </x-slot>

    <!-- Welcome Section -->
    <div class="mb-8">
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold mb-2">Selamat Datang, {{ Auth::user()->name }}!</h2>
                    <p class="text-blue-100">Kelola aset dan inventaris dengan mudah dan efisien</p>
                </div>
                <div class="hidden md:block">
                    <div class="bg-white bg-opacity-20 p-4 rounded-xl">
                        <i class="fas fa-chart-line text-4xl"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm stat-card border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Aset Tetap</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">1,234</p>
                </div>
                <div class="bg-blue-100 p-4 rounded-xl">
                    <i class="fas fa-box text-blue-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <span class="text-green-500 text-sm font-medium flex items-center">
                    <i class="fas fa-arrow-up mr-1"></i>
                    +12%
                </span>
                <span class="text-gray-500 text-sm ml-2">dari bulan lalu</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm stat-card border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Barang Habis Pakai</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">567</p>
                </div>
                <div class="bg-green-100 p-4 rounded-xl">
                    <i class="fas fa-boxes text-green-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <span class="text-green-500 text-sm font-medium flex items-center">
                    <i class="fas fa-arrow-up mr-1"></i>
                    +8%
                </span>
                <span class="text-gray-500 text-sm ml-2">dari bulan lalu</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm stat-card border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Sedang Dipinjam</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">89</p>
                </div>
                <div class="bg-yellow-100 p-4 rounded-xl">
                    <i class="fas fa-hand-holding text-yellow-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <span class="text-yellow-500 text-sm font-medium">23 harus dikembalikan</span>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm stat-card border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Perlu Perawatan</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">15</p>
                </div>
                <div class="bg-red-100 p-4 rounded-xl">
                    <i class="fas fa-tools text-red-600 text-2xl"></i>
                </div>
            </div>
            <div class="mt-4 flex items-center">
                <span class="text-red-500 text-sm font-medium">5 urgent</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Aksi Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('barangTetap.create') }}" 
                   class="group flex flex-col items-center p-4 bg-blue-50 rounded-xl hover:bg-blue-100 transition-all duration-300 hover:scale-105">
                    <div class="bg-blue-600 p-3 rounded-xl mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-plus text-white text-xl"></i>
                    </div>
                    <span class="text-blue-700 font-medium text-sm text-center">Tambah Aset Tetap</span>
                </a>
                
                <a href="{{ route('barangMasuk.create') }}" 
                   class="group flex flex-col items-center p-4 bg-green-50 rounded-xl hover:bg-green-100 transition-all duration-300 hover:scale-105">
                    <div class="bg-green-600 p-3 rounded-xl mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-arrow-down text-white text-xl"></i>
                    </div>
                    <span class="text-green-700 font-medium text-sm text-center">Barang Masuk</span>
                </a>
                
                <a href="{{ route('barangKeluarAset.create') }}" 
                   class="group flex flex-col items-center p-4 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition-all duration-300 hover:scale-105">
                    <div class="bg-yellow-600 p-3 rounded-xl mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-hand-holding text-white text-xl"></i>
                    </div>
                    <span class="text-yellow-700 font-medium text-sm text-center">Pinjam Aset</span>
                </a>
                
                <a href="{{ route('perawatan.create') }}" 
                   class="group flex flex-col items-center p-4 bg-red-50 rounded-xl hover:bg-red-100 transition-all duration-300 hover:scale-105">
                    <div class="bg-red-600 p-3 rounded-xl mb-3 group-hover:scale-110 transition-transform">
                        <i class="fas fa-tools text-white text-xl"></i>
                    </div>
                    <span class="text-red-700 font-medium text-sm text-center">Perawatan</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Statistik Transaksi Bulanan</h3>
                <div class="flex space-x-2">
                    <button class="w-3 h-3 bg-blue-500 rounded-full"></button>
                    <button class="w-3 h-3 bg-gray-300 rounded-full"></button>
                    <button class="w-3 h-3 bg-gray-300 rounded-full"></button>
                </div>
            </div>
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-blue-50 to-purple-50 rounded-xl">
                <div class="text-center">
                    <div class="bg-white p-4 rounded-xl shadow-sm mb-4">
                        <i class="fas fa-chart-line text-4xl text-blue-500"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Chart Transaksi</p>
                    <p class="text-sm text-gray-400">Integrasi Chart.js</p>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Distribusi Kategori Aset</h3>
                <div class="flex space-x-2">
                    <button class="w-3 h-3 bg-green-500 rounded-full"></button>
                    <button class="w-3 h-3 bg-gray-300 rounded-full"></button>
                    <button class="w-3 h-3 bg-gray-300 rounded-full"></button>
                </div>
            </div>
            <div class="h-64 flex items-center justify-center bg-gradient-to-br from-green-50 to-blue-50 rounded-xl">
                <div class="text-center">
                    <div class="bg-white p-4 rounded-xl shadow-sm mb-4">
                        <i class="fas fa-chart-pie text-4xl text-green-500"></i>
                    </div>
                    <p class="text-gray-600 font-medium">Pie Chart Kategori</p>
                    <p class="text-sm text-gray-400">Distribusi per kategori</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Alerts -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Aktivitas Terbaru</h3>
                <a href="#" class="text-blue-600 text-sm font-medium hover:text-blue-700">Lihat Semua</a>
            </div>
            <div class="space-y-4">
                <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="bg-blue-100 p-2 rounded-lg flex-shrink-0">
                        <i class="fas fa-plus text-blue-600"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-800 font-medium">Laptop Dell Latitude 5520 ditambahkan</p>
                        <p class="text-gray-500 text-sm">oleh Admin • 2 jam yang lalu</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="bg-yellow-100 p-2 rounded-lg flex-shrink-0">
                        <i class="fas fa-hand-holding text-yellow-600"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-800 font-medium">Proyektor Epson dipinjam</p>
                        <p class="text-gray-500 text-sm">oleh Departemen IT • 4 jam yang lalu</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                        <i class="fas fa-check text-green-600"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-800 font-medium">Printer Canon MP287 dikembalikan</p>
                        <p class="text-gray-500 text-sm">oleh Departemen Keuangan • 6 jam yang lalu</p>
                    </div>
                </div>
                
                <div class="flex items-start space-x-4 p-3 rounded-xl hover:bg-gray-50 transition-colors">
                    <div class="bg-red-100 p-2 rounded-lg flex-shrink-0">
                        <i class="fas fa-tools text-red-600"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-gray-800 font-medium">AC Split Ruang 101 masuk perawatan</p>
                        <p class="text-gray-500 text-sm">oleh Teknisi • 1 hari yang lalu</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-bold text-gray-800">Peringatan & Notifikasi</h3>
                <span class="bg-red-100 text-red-600 text-xs font-medium px-2 py-1 rounded-full">4 Urgent</span>
            </div>
            <div class="space-y-4">
                <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl">
                    <div class="flex items-start">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-3 mt-1"></i>
                        <div class="flex-1">
                            <p class="text-red-700 font-medium">5 aset perlu perawatan segera</p>
                            <p class="text-red-600 text-sm mt-1">Segera lakukan maintenance untuk mencegah kerusakan lebih lanjut</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-r-xl">
                    <div class="flex items-start">
                        <i class="fas fa-clock text-yellow-500 mr-3 mt-1"></i>
                        <div class="flex-1">
                            <p class="text-yellow-700 font-medium">23 peminjaman akan jatuh tempo</p>
                            <p class="text-yellow-600 text-sm mt-1">Dalam 3 hari ke depan, kirim reminder ke peminjam</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-r-xl">
                    <div class="flex items-start">
                        <i class="fas fa-info-circle text-blue-500 mr-3 mt-1"></i>
                        <div class="flex-1">
                            <p class="text-blue-700 font-medium">Stok kertas A4 menipis</p>
                            <p class="text-blue-600 text-sm mt-1">Tersisa 50 rim, segera lakukan pembelian ulang</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl">
                    <div class="flex items-start">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-1"></i>
                        <div class="flex-1">
                            <p class="text-green-700 font-medium">Backup data berhasil</p>
                            <p class="text-green-600 text-sm mt-1">Backup otomatis dilakukan pukul 02:00 WIB</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
