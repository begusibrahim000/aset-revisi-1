<!-- resources/views/layouts/navigation.blade.php -->
<!-- Sidebar -->
<aside id="sidebar" class="w-64 bg-white shadow-xl border-r border-gray-200 sidebar-mobile fixed md:relative z-50 h-full overflow-y-auto">
    <!-- Logo Section -->
    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-600 to-purple-600">
        <div class="flex items-center">
            <div class="bg-white p-2 rounded-lg shadow-sm">
                <i class="fas fa-cube text-blue-600 text-xl"></i>
            </div>
            <div class="ml-3">
                <h2 class="text-xl font-bold text-white">AssetPro</h2>
                <p class="text-blue-100 text-xs">Management System</p>
            </div>
        </div>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="py-4">
        <!-- Dashboard -->
        <div class="px-4 mb-2">
            <a href="{{ route('dashboard') }}" 
               class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('dashboard') ? 'sidebar-active' : 'text-gray-700' }}">
                <div class="flex items-center justify-center w-8 h-8 mr-3">
                    <i class="fas fa-tachometer-alt text-lg"></i>
                </div>
                <span class="font-medium">Dashboard</span>
            </a>
        </div>
        
        <!-- Master Data Section -->
        <div class="px-4 mb-6">
            <div class="mb-3">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Master Data</h3>
            </div>
            
            <div class="space-y-1">
                <a href="{{ route('brand.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('brand.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-tag text-lg"></i>
                    </div>
                    <span class="font-medium">Brand</span>
                </a>
                
                <a href="{{ route('supplier.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('supplier.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-truck text-lg"></i>
                    </div>
                    <span class="font-medium">Supplier</span>
                </a>
                
                <a href="{{ route('kategori.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('kategori.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-tags text-lg"></i>
                    </div>
                    <span class="font-medium">Kategori</span>
                </a>
                
                <a href="{{ route('lokasi.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('lokasi.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-map-marker-alt text-lg"></i>
                    </div>
                    <span class="font-medium">Lokasi</span>
                </a>
                
                <a href="{{ route('kondisi.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('kondisi.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-clipboard-check text-lg"></i>
                    </div>
                    <span class="font-medium">Kondisi</span>
                </a>
                
                <a href="{{ route('tipe.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('tipe.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-list text-lg"></i>
                    </div>
                    <span class="font-medium">Tipe</span>
                </a>
                
                <a href="{{ route('departemen.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('departemen.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-building text-lg"></i>
                    </div>
                    <span class="font-medium">Departemen</span>
                </a>
                
                <a href="{{ route('pemilikAset.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('pemilikAset.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-user-tie text-lg"></i>
                    </div>
                    <span class="font-medium">Pemilik Aset</span>
                </a>
            </div>
        </div>
        
        <!-- Data Barang Section -->
        <div class="px-4 mb-6">
            <div class="mb-3">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Data Barang</h3>
            </div>
            
            <div class="space-y-1">
                <a href="{{ route('barangTetap.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('barangTetap.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-box text-lg"></i>
                    </div>
                    <span class="font-medium">Barang Tetap</span>
                </a>
                
                <a href="{{ route('barangConsumable.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('barangConsumable.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-boxes text-lg"></i>
                    </div>
                    <span class="font-medium">Barang Habis Pakai</span>
                </a>
            </div>
        </div>
        
        <!-- Transaksi Section -->
        <div class="px-4 mb-6">
            <div class="mb-3">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Transaksi</h3>
            </div>
            
            <div class="space-y-1">
                <a href="{{ route('barangMasuk.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('barangMasuk.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-arrow-down text-lg"></i>
                    </div>
                    <span class="font-medium">Barang Masuk</span>
                </a>
                
                <a href="{{ route('barangKeluar.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('barangKeluar.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-arrow-up text-lg"></i>
                    </div>
                    <span class="font-medium">Barang Keluar</span>
                </a>
                
                <a href="{{ route('barangKeluarAset.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('barangKeluarAset.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-hand-holding text-lg"></i>
                    </div>
                    <span class="font-medium">Barang Keluar (Aset)</span>
                </a>
                
                <a href="{{ route('perawatan.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('perawatan.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-tools text-lg"></i>
                    </div>
                    <span class="font-medium">Perawatan</span>
                </a>
            </div>
        </div>
        
        <!-- Data Lainnya Section -->
        <div class="px-4 mb-6">
            <div class="mb-3">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Data Lainnya</h3>
            </div>
            
            <div class="space-y-1">
                <a href="{{ route('mahasiswa.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('mahasiswa.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-users text-lg"></i>
                    </div>
                    <span class="font-medium">Data Mahasiswa</span>
                </a>
                
                <a href="{{ route('stokHistori.index') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link {{ request()->routeIs('stokHistori.*') ? 'sidebar-active' : 'text-gray-700' }}">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-history text-lg"></i>
                    </div>
                    <span class="font-medium">Histori Stok</span>
                </a>
            </div>
        </div>
        
        <!-- Account Section -->
        <div class="px-4 border-t border-gray-100 pt-4">
            <div class="mb-3">
                <h3 class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">Akun</h3>
            </div>
            
            <div class="space-y-1">
                <a href="{{ route('profile.edit') }}" 
                   class="flex items-center px-4 py-3 rounded-lg sidebar-link text-gray-700">
                    <div class="flex items-center justify-center w-8 h-8 mr-3">
                        <i class="fas fa-user text-lg"></i>
                    </div>
                    <span class="font-medium">Profile</span>
                </a>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <a href="{{ route('logout') }}" 
                       onclick="event.preventDefault(); this.closest('form').submit();"
                       class="flex items-center px-4 py-3 rounded-lg sidebar-link text-gray-700 hover:text-red-600 hover:bg-red-50">
                        <div class="flex items-center justify-center w-8 h-8 mr-3">
                            <i class="fas fa-sign-out-alt text-lg"></i>
                        </div>
                        <span class="font-medium">Logout</span>
                    </a>
                </form>
            </div>
        </div>
    </nav>
</aside>
