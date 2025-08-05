<!-- Sidebar -->
<div class="w-64 bg-white shadow-lg">
    <div class="p-6 border-b">
        <h2 class="text-2xl font-bold text-gray-800">
            <i class="fas fa-cube mr-2 text-blue-600"></i>AssetPro
        </h2>
    </div>
    
    <nav class="mt-6">
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('dashboard') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
            <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
        </a>
        
        <!-- Master Data Section -->
        <div class="mt-2">
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Master Data</div>
            
            <a href="{{ route('brand.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('brand.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-tag mr-3"></i>Brand
            </a>
            
            <a href="{{ route('supplier.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('supplier.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-truck mr-3"></i>Supplier
            </a>
            
            <a href="{{ route('kategori.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('kategori.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-tags mr-3"></i>Kategori
            </a>
            
            <a href="{{ route('lokasi.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('lokasi.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-map-marker-alt mr-3"></i>Lokasi
            </a>
            
            <a href="{{ route('kondisi.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('kondisi.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-clipboard-check mr-3"></i>Kondisi
            </a>
            
            <a href="{{ route('tipe.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('tipe.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-list mr-3"></i>Tipe
            </a>
            
            <a href="{{ route('departemen.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('departemen.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-building mr-3"></i>Departemen
            </a>
            
            <a href="{{ route('pemilikAset.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('pemilikAset.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-user-tie mr-3"></i>Pemilik Aset
            </a>
        </div>
        
        <!-- Data Barang Section -->
        <div class="mt-4">
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Data Barang</div>
            
            <a href="{{ route('barangTetap.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('barangTetap.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-box mr-3"></i>Barang Tetap
            </a>
            
            <a href="{{ route('barangConsumable.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('barangConsumable.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-boxes mr-3"></i>Barang Habis Pakai
            </a>
        </div>
        
        <!-- Transaksi Section -->
        <div class="mt-4">
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Transaksi</div>
            
            <a href="{{ route('barangMasuk.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('barangMasuk.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-arrow-down mr-3"></i>Barang Masuk
            </a>
            
            <a href="{{ route('barangKeluar.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('barangKeluar.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-arrow-up mr-3"></i>Barang Keluar
            </a>
            
            <a href="{{ route('barangKeluarAset.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('barangKeluarAset.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-hand-holding mr-3"></i>Barang Keluar (Aset)
            </a>
            
            <a href="{{ route('perawatan.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('perawatan.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-tools mr-3"></i>Perawatan
            </a>
        </div>
        
        <!-- Data Lainnya Section -->
        <div class="mt-4">
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Data Lainnya</div>
            
            <a href="{{ route('mahasiswa.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('mahasiswa.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-users mr-3"></i>Data Mahasiswa
            </a>
            
            <a href="{{ route('stokHistori.index') }}" 
               class="flex items-center px-6 py-3 sidebar-link {{ request()->routeIs('stokHistori.*') ? 'text-white sidebar-active' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="fas fa-history mr-3"></i>Histori Stok
            </a>
        </div>
        
        <!-- Profile & Logout Section -->
        <div class="mt-4">
            <div class="px-6 py-2 text-xs font-semibold text-gray-500 uppercase">Akun</div>
            
            <a href="{{ route('profile.edit') }}" 
               class="flex items-center px-6 py-3 sidebar-link text-gray-700 hover:bg-gray-100">
                <i class="fas fa-user mr-3"></i>Profile
            </a>
            
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a href="{{ route('logout') }}" 
                   onclick="event.preventDefault(); this.closest('form').submit();"
                   class="flex items-center px-6 py-3 sidebar-link text-gray-700 hover:bg-gray-100">
                    <i class="fas fa-sign-out-alt mr-3"></i>Logout
                </a>
            </form>
        </div>
    </nav>
</div>
