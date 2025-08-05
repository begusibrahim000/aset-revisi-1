@extends('layouts.app')
<!-- resources/views/barang-keluar-aset/create.blade.php -->
@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('barangKeluarAset.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-orange-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Form Peminjaman Barang Tetap</h1>
                <p class="text-gray-600 mt-1">Buat transaksi peminjaman aset dan barang tetap</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-orange-100 p-2 rounded-lg">
                <i class="fas fa-share text-orange-600 text-xl"></i>
            </div>
        </div>
    </div>
@endsection

@section('content')
    <!-- Progress Indicator -->
    <div class="mb-8">
        <div class="bg-white p-4 rounded-2xl shadow-sm border border-gray-100">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="bg-orange-600 text-white w-8 h-8 rounded-full flex items-center justify-center text-sm font-bold">
                        1
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Peminjaman Barang Tetap</p>
                        <p class="text-gray-500 text-sm">Lengkapi detail peminjaman aset</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 3-4 menit</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Error Messages -->
    @if (session('message'))
        <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-xl shadow-sm">
            <div class="flex items-center space-x-3">
                <div class="bg-red-100 p-2 rounded-lg">
                    <i class="fas fa-exclamation-circle text-red-600"></i>
                </div>
                <div>
                    <p class="font-semibold text-red-800">Peringatan!</p>
                    <p class="text-red-700 text-sm">{{ session('message') }}</p>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-3">
            <form id="peminjamanForm" action="{{ route('barangKeluarAset.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Section 1: Pilihan Barang & Departemen -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-600 p-2 rounded-lg">
                                <i class="fas fa-desktop text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Pilihan Barang & Departemen</h2>
                                <p class="text-gray-600 text-sm">Tentukan barang tetap dan departemen peminjam</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Barang Tetap -->
                        <div>
                            <label for="barang_tetap_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-desktop text-orange-600"></i>
                                    <span>Barang Tetap</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select name="barang_tetap_id" 
                                    id="barang_tetap_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">- Pilih Barang Tetap -</option>
                                @foreach ($barangs as $item)
                                    <option value="{{ $item->id }}" 
                                            data-nama="{{ $item->nama }}"
                                            data-serial="{{ $item->serial_number }}"
                                            data-kategori="{{ $item->kategori->nama ?? '-' }}"
                                            data-kondisi="{{ $item->kondisi ?? 'Baik' }}">
                                        {{ $item->nama }} - SN: {{ $item->serial_number }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Pilih barang tetap yang akan dipinjam</span>
                            </div>
                        </div>

                        <!-- Departemen -->
                        <div>
                            <label for="departemen_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-building text-orange-600"></i>
                                    <span>Departemen</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select name="departemen_id" 
                                    id="departemen_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="">- Pilih Departemen -</option>
                                @foreach ($departemens as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Departemen yang meminjam barang</span>
                            </div>
                        </div>

                        <!-- Pengguna -->
                        <div>
                            <label for="pengguna" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-user text-orange-600"></i>
                                    <span>Nama Pengguna</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <input type="text"
                                   id="pengguna"
                                   name="pengguna"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Masukkan nama lengkap pengguna"
                                   required>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Nama lengkap orang yang meminjam barang</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Waktu Peminjaman -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-cyan-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-blue-600 p-2 rounded-lg">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Waktu Peminjaman</h2>
                                <p class="text-gray-600 text-sm">Tentukan jadwal keluar dan kembali barang</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Keluar -->
                            <div>
                                <label for="tanggal_keluar" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar-alt text-blue-600"></i>
                                        <span>Tanggal Keluar</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_keluar"
                                       name="tanggal_keluar"
                                       value="{{ date('Y-m-d') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                       required>
                                <div class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Tanggal barang dipinjam</span>
                                </div>
                            </div>
                            
                            <!-- Jam Keluar -->
                            <div>
                                <label for="jam_keluar" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-clock text-blue-600"></i>
                                        <span>Jam Keluar</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="time"
                                       id="jam_keluar"
                                       name="jam_keluar"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                       required>
                                <div class="mt-2 text-xs text-gray-500">
                                    <i class="fas fa-info-circle"></i>
                                    <span>Waktu barang dipinjam</span>
                                </div>
                            </div>
                        </div>

                        <!-- Jam Kembali -->
                        <div>
                            <label for="jam_kembali" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-undo text-blue-600"></i>
                                    <span>Jam Kembali (Estimasi)</span>
                                </div>
                            </label>
                            <input type="time"
                                   id="jam_kembali"
                                   name="jam_kembali"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Estimasi waktu pengembalian (opsional)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Status & Keperluan -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-purple-50 to-pink-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-purple-600 p-2 rounded-lg">
                                <i class="fas fa-clipboard-check text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Status & Keperluan</h2>
                                <p class="text-gray-600 text-sm">Tentukan status dan tujuan peminjaman</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="p-6 space-y-6">
                        <!-- Status -->
                        <div>
                            <label for="status" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-flag text-purple-600"></i>
                                    <span>Status Peminjaman</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select name="status" 
                                    id="status"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                    required>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="dikembalikan">Dikembalikan</option>
                                <option value="hilang">Hilang</option>
                            </select>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Status saat ini dari barang yang dipinjam</span>
                            </div>
                        </div>

                        <!-- Keperluan -->
                        <div>
                            <label for="keperluan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-sticky-note text-purple-600"></i>
                                    <span>Keperluan</span>
                                </div>
                            </label>
                            <textarea id="keperluan"
                                      name="keperluan"
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 resize-none"
                                      placeholder="Jelaskan tujuan dan keperluan peminjaman barang ini..."></textarea>
                            <div class="mt-2 text-xs text-gray-500">
                                <i class="fas fa-info-circle"></i>
                                <span>Tujuan dan keperluan peminjaman barang (opsional)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="submit"
                                id="submitBtn"
                                class="group bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                            <span>Simpan</span>
                        </button>
                        
                        <button type="button"
                                id="resetBtn"
                                class="group bg-yellow-100 text-yellow-700 px-8 py-3 rounded-xl font-semibold hover:bg-yellow-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-undo group-hover:rotate-180 transition-transform duration-300"></i>
                            <span>Reset Form</span>
                        </button>
                        
                        <a href="{{ route('barangKeluarAset.index') }}"
                           class="group bg-gray-100 text-gray-700 px-8 py-3 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-200 flex items-center justify-center space-x-2">
                            <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
                            <span>Kembali</span>
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Selected Item Info -->
            <div id="selectedItemInfo" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-info-circle text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Informasi Barang</h3>
                </div>
                
                <div id="itemDetails" class="space-y-4 hidden">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Nama Barang</span>
                        <span id="itemNama" class="font-semibold text-gray-800">-</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Serial Number</span>
                        <span id="itemSerial" class="font-semibold text-gray-800">-</span>
                    </div>
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600 text-sm">Kategori</span>
                        <span id="itemKategori" class="font-semibold text-gray-800">-</span>
                    </div>
                    <div class="flex justify-between items-center py-2">
                        <span class="text-gray-600 text-sm">Kondisi</span>
                        <span id="itemKondisi" class="font-semibold text-gray-800">-</span>
                    </div>
                </div>
                
                <div id="noItemSelected" class="text-center py-8">
                    <div class="bg-gray-100 w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-desktop text-gray-400 text-2xl"></i>
                    </div>
                    <p class="text-gray-500 text-sm">Pilih barang untuk melihat detail</p>
                </div>
            </div>

            <!-- Status Info -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-flag text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Status Peminjaman</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-lg">
                        <div class="bg-green-100 p-2 rounded-full">
                            <i class="fas fa-hand-holding text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-green-800 text-sm">Dipinjam</p>
                            <p class="text-green-600 text-xs">Barang sedang dipinjam</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-lg">
                        <div class="bg-blue-100 p-2 rounded-full">
                            <i class="fas fa-undo text-blue-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-blue-800 text-sm">Dikembalikan</p>
                            <p class="text-blue-600 text-xs">Barang sudah dikembalikan</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3 p-3 bg-red-50 rounded-lg">
                        <div class="bg-red-100 p-2 rounded-full">
                            <i class="fas fa-exclamation-triangle text-red-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="font-medium text-red-800 text-sm">Hilang</p>
                            <p class="text-red-600 text-xs">Barang hilang/rusak</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-yellow-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-yellow-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips Peminjaman</h3>
                </div>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Periksa Kondisi</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan barang dalam kondisi baik sebelum dipinjam</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-blue-100 text-blue-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Catat Serial Number</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan serial number tercatat dengan benar</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <div class="bg-purple-100 text-purple-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Tentukan Waktu</p>
                            <p class="text-gray-600 text-xs mt-1">Isi estimasi waktu pengembalian jika memungkinkan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Required Fields -->
            <div class="bg-red-50 border border-red-200 rounded-2xl p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-red-100 p-2 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-red-600"></i>
                    </div>
                    <h3 class="font-bold text-red-800">Field Wajib</h3>
                </div>
                
                <div class="space-y-2 text-sm text-red-700">
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Barang Tetap</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Departemen</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Nama Pengguna</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Tanggal & Jam Keluar</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <i class="fas fa-dot-circle text-xs"></i>
                        <span>Status</span>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="bg-gradient-to-br from-orange-600 to-red-600 rounded-2xl p-6 text-white">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                        <i class="fas fa-chart-bar text-white"></i>
                    </div>
                    <h3 class="font-bold">Statistik Sistem</h3>
                </div>
                
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Barang Tetap</span>
                        <span class="font-bold text-xl">{{ count($barangs) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Departemen</span>
                        <span class="font-bold text-xl">{{ count($departemens) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Tersedia</span>
                        <span class="font-bold text-xl">{{ count($barangs) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
        <div class="bg-white rounded-2xl p-8 shadow-2xl">
            <div class="flex flex-col items-center space-y-4">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-orange-600"></div>
                <div class="text-center">
                    <p class="font-semibold text-gray-800">Menyimpan Peminjaman...</p>
                    <p class="text-gray-600 text-sm">Mohon tunggu sebentar</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Update item info when barang is selected
        document.getElementById('barang_tetap_id').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const itemDetails = document.getElementById('itemDetails');
            const noItemSelected = document.getElementById('noItemSelected');
            
            if (selectedOption.value) {
                // Show item details
                document.getElementById('itemNama').textContent = selectedOption.dataset.nama || '-';
                document.getElementById('itemSerial').textContent = selectedOption.dataset.serial || '-';
                document.getElementById('itemKategori').textContent = selectedOption.dataset.kategori || '-';
                document.getElementById('itemKondisi').textContent = selectedOption.dataset.kondisi || '-';
                
                itemDetails.classList.remove('hidden');
                noItemSelected.classList.add('hidden');
            } else {
                // Hide item details
                itemDetails.classList.add('hidden');
                noItemSelected.classList.remove('hidden');
            }
        });

        // Set current time as default for jam_keluar
        document.addEventListener('DOMContentLoaded', function() {
            const now = new Date();
            const currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                               now.getMinutes().toString().padStart(2, '0');
            document.getElementById('jam_keluar').value = currentTime;
        });

        // Form validation
        function validateForm() {
            const requiredFields = ['barang_tetap_id', 'departemen_id', 'pengguna', 'tanggal_keluar', 'jam_keluar', 'status'];
            let isValid = true;
            
            requiredFields.forEach(fieldName => {
                const field = document.getElementById(fieldName);
                if (!field.value.trim()) {
                    isValid = false;
                    field.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                } else {
                    field.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });
            
            return isValid;
        }

        // Form submission
        document.getElementById('peminjamanForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                showNotification('Mohon lengkapi semua field yang wajib diisi!', 'error');
                return;
            }
            
            // Show loading
            document.getElementById('loadingOverlay').classList.remove('hidden');
            
            // Submit form
            setTimeout(() => {
                this.submit();
            }, 1000);
        });

        // Reset form
        document.getElementById('resetBtn').addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang sudah diisi akan hilang.')) {
                document.getElementById('peminjamanForm').reset();
                
                // Reset to default values
                document.getElementById('tanggal_keluar').value = "{{ date('Y-m-d') }}";
                const now = new Date();
                const currentTime = now.getHours().toString().padStart(2, '0') + ':' + 
                                   now.getMinutes().toString().padStart(2, '0');
                document.getElementById('jam_keluar').value = currentTime;
                document.getElementById('status').value = 'dipinjam';
                
                // Reset item info
                document.getElementById('itemDetails').classList.add('hidden');
                document.getElementById('noItemSelected').classList.remove('hidden');
                
                // Remove validation classes
                document.querySelectorAll('.border-red-300').forEach(el => {
                    el.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                });
                
                showNotification('Form berhasil direset', 'success');
            }
        });

        // Real-time validation
        document.querySelectorAll('input[required], select[required]').forEach(field => {
            field.addEventListener('blur', function() {
                if (!this.value.trim()) {
                    this.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                } else {
                    this.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });
        });

        // Notification function
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 z-50 p-4 rounded-xl shadow-lg transform transition-all duration-300 translate-x-full`;
            
            const colors = {
                error: 'bg-red-100 border-l-4 border-red-500 text-red-700',
                success: 'bg-green-100 border-l-4 border-green-500 text-green-700',
                info: 'bg-blue-100 border-l-4 border-blue-500 text-blue-700'
            };
            
            const icons = {
                error: 'fas fa-exclamation-circle',
                success: 'fas fa-check-circle',
                info: 'fas fa-info-circle'
            };
            
            notification.classList.add(...colors[type].split(' '));
            notification.innerHTML = `
                <div class="flex items-center space-x-2">
                    <i class="${icons[type]}"></i>
                    <span>${message}</span>
                </div>
            `;
            
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);
            
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Auto-focus first field
        document.getElementById('barang_tetap_id').focus();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                document.getElementById('peminjamanForm').dispatchEvent(new Event('submit'));
            }
            
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                document.getElementById('resetBtn').click();
            }
            
            if (e.key === 'Escape') {
                window.location.href = "{{ route('barangKeluarAset.index') }}";
            }
        });

        // Auto-suggest jam kembali based on jam keluar
        document.getElementById('jam_keluar').addEventListener('change', function() {
            const jamKeluar = this.value;
            if (jamKeluar) {
                const [hours, minutes] = jamKeluar.split(':');
                const keluarTime = new Date();
                keluarTime.setHours(parseInt(hours), parseInt(minutes));
                
                // Add 8 hours as default return time
                keluarTime.setHours(keluarTime.getHours() + 8);
                
                const jamKembali = keluarTime.getHours().toString().padStart(2, '0') + ':' + 
                                  keluarTime.getMinutes().toString().padStart(2, '0');
                
                if (!document.getElementById('jam_kembali').value) {
                    document.getElementById('jam_kembali').value = jamKembali;
                }
            }
        });
    </script>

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
