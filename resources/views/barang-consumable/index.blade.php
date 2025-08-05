@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <div class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-boxes text-gray-600 group-hover:text-green-600 transition-colors"></i>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Data Barang Habis Pakai</h1>
                <p class="text-gray-600 mt-1">Kelola inventaris barang consumable sistem</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i class="fas fa-cubes text-green-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Action Bar -->
    <div class="mb-8">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div class="flex items-center space-x-4">
                    <div class="bg-gradient-to-r from-green-600 to-blue-600 p-3 rounded-xl">
                        <i class="fas fa-list text-white text-lg"></i>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">Daftar Barang Consumable</h2>
                        <p class="text-gray-600 text-sm">Total: {{ $data->count() }} barang terdaftar</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <a href="{{ route('barangConsumable.create') }}" 
                       class="group bg-gradient-to-r from-green-600 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-green-700 hover:to-blue-700 transition-all duration-300 flex items-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus group-hover:rotate-90 transition-transform duration-300"></i>
                        <span>Tambah Barang</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Alert -->
    @if(session('success'))
        <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-xl shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="bg-green-100 p-2 rounded-lg">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-800">Berhasil!</p>
                    <p class="text-green-700 text-sm">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif

    <!-- Data Cards -->
    <div class="space-y-6">
        @if($data->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($data as $item)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-lg transition-all duration-300 group">
                    <!-- Image Section -->
                    <div class="relative h-48 bg-gradient-to-br from-gray-50 to-gray-100">
                        @if ($item->foto)
                            <img src="{{ asset('storage/foto_barang/' . $item->foto) }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" 
                                 alt="Foto {{ $item->name }}">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <div class="text-center">
                                    <i class="fas fa-image text-gray-400 text-4xl mb-2"></i>
                                    <p class="text-gray-500 text-sm">Tidak ada foto</p>
                                </div>
                            </div>
                        @endif
                        
                        <!-- Stock Badge -->
                        <div class="absolute top-4 right-4">
                            @if($item->stok <= 0)
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold border border-red-200">
                                    <i class="fas fa-exclamation-triangle mr-1"></i>Kosong
                                </span>
                            @elseif($item->stok <= 10)
                                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-semibold border border-yellow-200">
                                    <i class="fas fa-exclamation-circle mr-1"></i>Rendah
                                </span>
                            @else
                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold border border-green-200">
                                    <i class="fas fa-check-circle mr-1"></i>Tersedia
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Content Section -->
                    <div class="p-6">
                        <!-- Header Info -->
                        <div class="mb-4">
                            <div class="flex items-center justify-between mb-2">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-semibold">
                                    {{ $item->kode }}
                                </span>
                            </div>
                            <h3 class="text-lg font-bold text-gray-800 mb-2 group-hover:text-green-600 transition-colors">
                                {{ $item->name }}
                            </h3>
                        </div>

                        <!-- Details Grid -->
                        <div class="space-y-3 mb-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-folder text-blue-600 text-sm"></i>
                                    <span class="text-gray-600 text-sm">Kategori</span>
                                </div>
                                <span class="text-gray-800 font-medium text-sm">
                                    {{ $item->kategori->name ?? '-' }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-cubes text-orange-600 text-sm"></i>
                                    <span class="text-gray-600 text-sm">Stok</span>
                                </div>
                                <span class="text-gray-800 font-bold text-lg">
                                    {{ $item->stok }}
                                </span>
                            </div>

                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-truck text-purple-600 text-sm"></i>
                                    <span class="text-gray-600 text-sm">Supplier</span>
                                </div>
                                <span class="text-gray-800 font-medium text-sm">
                                    {{ $item->supplier->name ?? '-' }}
                                </span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-2">
                            <a href="{{ route('barangConsumable.edit', $item->id) }}" 
                               class="flex-1 bg-yellow-100 text-yellow-700 px-4 py-2 rounded-xl font-semibold hover:bg-yellow-200 transition-all duration-200 flex items-center justify-center space-x-2 group/edit">
                                <i class="fas fa-edit group-hover/edit:scale-110 transition-transform"></i>
                                <span>Edit</span>
                            </a>
                            
                            <form action="{{ route('barangConsumable.destroy', $item->id) }}" method="POST" class="flex-1">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        onclick="return confirm('Hapus barang ini?')"
                                        class="w-full bg-red-100 text-red-700 px-4 py-2 rounded-xl font-semibold hover:bg-red-200 transition-all duration-200 flex items-center justify-center space-x-2 group/delete">
                                    <i class="fas fa-trash group-hover/delete:scale-110 transition-transform"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12">
                <div class="text-center">
                    <div class="bg-gray-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-boxes text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Barang Consumable</h3>
                    <p class="text-gray-600 mb-6">Mulai tambahkan barang habis pakai pertama Anda</p>
                    <a href="{{ route('barangConsumable.create') }}" 
                       class="inline-flex items-center space-x-2 bg-gradient-to-r from-green-600 to-blue-600 text-white px-6 py-3 rounded-xl font-semibold hover:from-green-700 hover:to-blue-700 transition-all duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                        <i class="fas fa-plus"></i>
                        <span>Tambah Barang Pertama</span>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Quick Stats Footer -->
    <div class="mt-8">
        <div class="bg-gradient-to-r from-green-600 to-blue-600 rounded-2xl p-6 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-white bg-opacity-20 p-3 rounded-xl">
                        <i class="fas fa-chart-bar text-white text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">Ringkasan Inventaris</h3>
                        <p class="text-green-100">Status barang consumable saat ini</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-8">
                    <div class="text-center">
                        <div class="text-2xl font-bold">{{ $data->count() }}</div>
                        <div class="text-green-100 text-sm">Total Barang</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold">{{ $data->where('stok', '>', 10)->count() }}</div>
                        <div class="text-green-100 text-sm">Stok Aman</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold">{{ $data->where('stok', '<=', 10)->where('stok', '>', 0)->count() }}</div>
                        <div class="text-yellow-100 text-sm">Stok Rendah</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold">{{ $data->where('stok', '<=', 0)->count() }}</div>
                        <div class="text-red-100 text-sm">Stok Kosong</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out;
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
