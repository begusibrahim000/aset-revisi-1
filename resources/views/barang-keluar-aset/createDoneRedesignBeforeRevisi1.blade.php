@extends('layouts.app')

@section('header')
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <a href="{{ route('barangKeluarAset.index') }}"
                class="bg-white p-2 rounded-lg shadow-sm hover:shadow-md transition-shadow group">
                <i class="fas fa-arrow-left text-gray-600 group-hover:text-orange-600 transition-colors"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Form Peminjaman Barang Tetap</h1>
                <p class="text-gray-600 mt-1">Catat peminjaman aset untuk tracking dan monitoring</p>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-orange-100 p-2 rounded-lg">
                <i class="fas fa-handshake text-orange-600 text-xl"></i>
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
                        <p class="font-semibold text-gray-800">Informasi Peminjaman Aset</p>
                        <p class="text-gray-500 text-sm">Lengkapi detail peminjaman barang tetap</p>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-2 text-sm text-gray-500">
                    <i class="fas fa-clock"></i>
                    <span>Estimasi: 3-5 menit</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Main Form -->
        <div class="lg:col-span-3">
            <form id="peminjaman-form" action="{{ route('barangKeluarAset.store') }}" method="POST" class="space-y-8">
                @csrf

                <!-- Section 1: Informasi Barang -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-orange-50 to-red-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-orange-600 p-2 rounded-lg">
                                <i class="fas fa-laptop text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Informasi Barang</h2>
                                <p class="text-gray-600 text-sm">Pilih aset yang akan dipinjam</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <div>
                            <label for="barang_tetap_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-desktop text-orange-600"></i>
                                    <span>Barang Tetap</span>
                                    <span class="text-red-500">*</span>
                                </div>
                            </label>
                            <select id="barang_tetap_id"
                                    name="barang_tetap_id"
                                    class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('barang_tetap_id') border-red-300 ring-2 ring-red-100 @enderror"
                                    required>
                                <option value="">Pilih Barang Tetap</option>
                                @foreach($barangs as $item)
                                    <option value="{{ $item->id }}" 
                                            data-nama="{{ $item->nama }}"
                                            data-serial="{{ $item->serial_number }}"
                                            data-kategori="{{ $item->kategori->name ?? '-' }}"
                                            data-lokasi="{{ $item->lokasi->name ?? '-' }}"
                                            {{ old('barang_tetap_id') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama }} - SN: {{ $item->serial_number }}
                                    </option>
                                @endforeach
                            </select>
                            @error('barang_tetap_id')
                                <div class="mt-2 flex items-center space-x-2 text-red-600">
                                    <i class="fas fa-exclamation-circle text-sm"></i>
                                    <span class="text-sm">{{ $message }}</span>
                                </div>
                            @enderror

                            <!-- Barang Preview -->
                            <div id="barang-preview" class="mt-4 p-4 bg-gray-50 rounded-xl hidden">
                                <div class="flex items-center space-x-4">
                                    <div class="bg-orange-100 p-3 rounded-lg">
                                        <i class="fas fa-laptop text-orange-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="font-semibold text-gray-800" id="preview-nama">-</h4>
                                        <div class="grid grid-cols-2 gap-4 mt-2 text-sm text-gray-600">
                                            <div>
                                                <span class="font-medium">Serial Number:</span>
                                                <span id="preview-serial">-</span>
                                            </div>
                                            <div>
                                                <span class="font-medium">Kategori:</span>
                                                <span id="preview-kategori">-</span>
                                            </div>
                                            <div>
                                                <span class="font-medium">Lokasi:</span>
                                                <span id="preview-lokasi">-</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 2: Detail Peminjaman -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-red-50 to-pink-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-red-600 p-2 rounded-lg">
                                <i class="fas fa-calendar-alt text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Detail Peminjaman</h2>
                                <p class="text-gray-600 text-sm">Waktu dan durasi peminjaman</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Tanggal Keluar -->
                            <div>
                                <label for="tanggal_keluar" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-calendar text-red-600"></i>
                                        <span>Tanggal Keluar</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="date"
                                       id="tanggal_keluar"
                                       name="tanggal_keluar"
                                       value="{{ old('tanggal_keluar', date('Y-m-d')) }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('tanggal_keluar') border-red-300 ring-2 ring-red-100 @enderror"
                                       required>
                                @error('tanggal_keluar')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-flag text-red-600"></i>
                                        <span>Status</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <select id="status"
                                        name="status"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('status') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="dipinjam" {{ old('status', 'dipinjam') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="dikembalikan" {{ old('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                                    <option value="hilang" {{ old('status') == 'hilang' ? 'selected' : '' }}>Hilang</option>
                                </select>
                                @error('status')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Jam Keluar -->
                            <div>
                                <label for="jam_keluar" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-clock text-red-600"></i>
                                        <span>Jam Keluar</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="time"
                                       id="jam_keluar"
                                       name="jam_keluar"
                                       value="{{ old('jam_keluar') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('jam_keluar') border-red-300 ring-2 ring-red-100 @enderror"
                                       required>
                                @error('jam_keluar')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Jam Kembali -->
                            <div>
                                <label for="jam_kembali" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-clock text-red-600"></i>
                                        <span>Jam Kembali</span>
                                        <span class="text-gray-400 text-xs">(Opsional)</span>
                                    </div>
                                </label>
                                <input type="time"
                                       id="jam_kembali"
                                       name="jam_kembali"
                                       value="{{ old('jam_kembali') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Informasi Peminjam -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-yellow-50 to-orange-50">
                        <div class="flex items-center space-x-3">
                            <div class="bg-yellow-600 p-2 rounded-lg">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <div>
                                <h2 class="text-xl font-bold text-gray-800">Informasi Peminjam</h2>
                                <p class="text-gray-600 text-sm">Data peminjam dan keperluan</p>
                            </div>
                        </div>
                    </div>

                    <div class="p-6 space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Departemen -->
                            <div>
                                <label for="departemen_id" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-building text-yellow-600"></i>
                                        <span>Departemen</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <select id="departemen_id"
                                        name="departemen_id"
                                        class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('departemen_id') border-red-300 ring-2 ring-red-100 @enderror"
                                        required>
                                    <option value="">Pilih Departemen</option>
                                    @foreach($departemens as $item)
                                        <option value="{{ $item->id }}" {{ old('departemen_id') == $item->id ? 'selected' : '' }}>
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('departemen_id')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- Pengguna -->
                            <div>
                                <label for="pengguna" class="block text-sm font-semibold text-gray-700 mb-3">
                                    <div class="flex items-center space-x-2">
                                        <i class="fas fa-user-tie text-yellow-600"></i>
                                        <span>Nama Pengguna</span>
                                        <span class="text-red-500">*</span>
                                    </div>
                                </label>
                                <input type="text"
                                       id="pengguna"
                                       name="pengguna"
                                       value="{{ old('pengguna') }}"
                                       class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200 @error('pengguna') border-red-300 ring-2 ring-red-100 @enderror"
                                       placeholder="Masukkan nama lengkap peminjam"
                                       required>
                                @error('pengguna')
                                    <div class="mt-2 flex items-center space-x-2 text-red-600">
                                        <i class="fas fa-exclamation-circle text-sm"></i>
                                        <span class="text-sm">{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- Keperluan -->
                        <div>
                            <label for="keperluan" class="block text-sm font-semibold text-gray-700 mb-3">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-clipboard-list text-yellow-600"></i>
                                    <span>Keperluan</span>
                                    <span class="text-gray-400 text-xs">(Opsional)</span>
                                </div>
                            </label>
                            <input type="text"
                                   id="keperluan"
                                   name="keperluan"
                                   value="{{ old('keperluan') }}"
                                   class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-orange-500 focus:border-transparent transition-all duration-200"
                                   placeholder="Jelaskan keperluan peminjaman (meeting, presentasi, dll)">
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <div class="flex flex-col sm:flex-row space-y-3 sm:space-y-0 sm:space-x-4">
                        <button type="submit"
                                id="submit-btn"
                                class="group bg-gradient-to-r from-orange-600 to-red-600 text-white px-8 py-3 rounded-xl font-semibold hover:from-orange-700 hover:to-red-700 transition-all duration-300 flex items-center justify-center space-x-2 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-handshake group-hover:scale-110 transition-transform"></i>
                            <span>Catat Peminjaman</span>
                        </button>

                        <button type="button"
                                id="reset-btn"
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
            <!-- Live Summary -->
            <div id="live-summary" class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-orange-100 p-2 rounded-lg">
                        <i class="fas fa-clipboard-check text-orange-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Ringkasan Peminjaman</h3>
                </div>

                <div class="space-y-4">
                    <div class="p-4 bg-gray-50 rounded-xl">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-600">Barang:</span>
                        </div>
                        <p id="summary-barang" class="text-gray-800 font-semibold">Belum dipilih</p>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="p-3 bg-orange-50 rounded-lg">
                            <p class="text-xs text-orange-600 font-medium">Departemen</p>
                            <p id="summary-departemen" class="text-sm font-semibold text-gray-800">-</p>
                        </div>
                        <div class="p-3 bg-red-50 rounded-lg">
                            <p class="text-xs text-red-600 font-medium">Status</p>
                            <p id="summary-status" class="text-sm font-semibold text-gray-800">Dipinjam</p>
                        </div>
                    </div>

                    <div class="p-3 bg-yellow-50 rounded-lg">
                        <p class="text-xs text-yellow-600 font-medium">Peminjam</p>
                        <p id="summary-pengguna" class="text-sm font-semibold text-gray-800">-</p>
                    </div>

                    <div class="p-3 bg-blue-50 rounded-lg">
                        <p class="text-xs text-blue-600 font-medium">Tanggal & Waktu</p>
                        <p id="summary-waktu" class="text-sm font-semibold text-gray-800">-</p>
                    </div>
                </div>
            </div>

            <!-- Tips Card -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex items-center space-x-3 mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <i class="fas fa-lightbulb text-blue-600"></i>
                    </div>
                    <h3 class="font-bold text-gray-800">Tips Peminjaman</h3>
                </div>

                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <div class="bg-orange-100 text-orange-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            1
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Cek Kondisi</p>
                            <p class="text-gray-600 text-xs mt-1">Pastikan barang dalam kondisi baik sebelum dipinjam</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-red-100 text-red-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            2
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Waktu Kembali</p>
                            <p class="text-gray-600 text-xs mt-1">Isi jam kembali jika sudah ada jadwal pasti</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-3">
                        <div class="bg-yellow-100 text-yellow-600 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold mt-0.5">
                            3
                        </div>
                        <div>
                            <p class="font-medium text-gray-800 text-sm">Tanggung Jawab</p>
                            <p class="text-gray-600 text-xs mt-1">Peminjam bertanggung jawab atas keamanan barang</p>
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
                    <h3 class="font-bold">Statistik Hari Ini</h3>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Peminjaman</span>
                        <span class="font-bold text-xl">{{ $todayCount ?? 0 }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Aset Tersedia</span>
                        <span class="font-bold text-xl">{{ $barangs->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-orange-100">Departemen</span>
                        <span class="font-bold text-xl">{{ $departemens->count() }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loading-overlay" class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm hidden z-50 flex items-center justify-center">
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
        const form = document.getElementById('peminjaman-form');
        const submitBtn = document.getElementById('submit-btn');
        const resetBtn = document.getElementById('reset-btn');
        const loadingOverlay = document.getElementById('loading-overlay');

        // Form elements
        const barangSelect = document.getElementById('barang_tetap_id');
        const departemenSelect = document.getElementById('departemen_id');
        const penggunaInput = document.getElementById('pengguna');
        const tanggalInput = document.getElementById('tanggal_keluar');
        const jamKeluarInput = document.getElementById('jam_keluar');
        const jamKembaliInput = document.getElementById('jam_kembali');
        const statusSelect = document.getElementById('status');

        // Preview elements
        const barangPreview = document.getElementById('barang-preview');
        const previewNama = document.getElementById('preview-nama');
        const previewSerial = document.getElementById('preview-serial');
        const previewKategori = document.getElementById('preview-kategori');
        const previewLokasi = document.getElementById('preview-lokasi');

        // Summary elements
        const summaryBarang = document.getElementById('summary-barang');
        const summaryDepartemen = document.getElementById('summary-departemen');
        const summaryPengguna = document.getElementById('summary-pengguna');
        const summaryStatus = document.getElementById('summary-status');
        const summaryWaktu = document.getElementById('summary-waktu');

        // Barang selection handler
        barangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            
            if (selectedOption.value) {
                const nama = selectedOption.dataset.nama;
                const serial = selectedOption.dataset.serial;
                const kategori = selectedOption.dataset.kategori;
                const lokasi = selectedOption.dataset.lokasi;

                // Show preview
                previewNama.textContent = nama;
                previewSerial.textContent = serial;
                previewKategori.textContent = kategori;
                previewLokasi.textContent = lokasi;
                barangPreview.classList.remove('hidden');

                // Update summary
                summaryBarang.textContent = nama;
            } else {
                barangPreview.classList.add('hidden');
                summaryBarang.textContent = 'Belum dipilih';
            }
            updateSummary();
        });

        // Live summary update
        function updateSummary() {
            // Update departemen
            const selectedDept = departemenSelect.options[departemenSelect.selectedIndex];
            summaryDepartemen.textContent = selectedDept.value ? selectedDept.text : '-';

            // Update pengguna
            summaryPengguna.textContent = penggunaInput.value || '-';

            // Update status
            const selectedStatus = statusSelect.options[statusSelect.selectedIndex];
            summaryStatus.textContent = selectedStatus.text;

            // Update waktu
            const tanggal = tanggalInput.value;
            const jamKeluar = jamKeluarInput.value;
            const jamKembali = jamKembaliInput.value;
            
            let waktuText = '-';
            if (tanggal && jamKeluar) {
                waktuText = `${tanggal} ${jamKeluar}`;
                if (jamKembali) {
                    waktuText += ` - ${jamKembali}`;
                }
            }
            summaryWaktu.textContent = waktuText;
        }

        // Add event listeners for live updates
        departemenSelect.addEventListener('change', updateSummary);
        penggunaInput.addEventListener('input', updateSummary);
        tanggalInput.addEventListener('change', updateSummary);
        jamKeluarInput.addEventListener('change', updateSummary);
        jamKembaliInput.addEventListener('change', updateSummary);
        statusSelect.addEventListener('change', updateSummary);

        // Form validation
        function validateForm() {
            const requiredFields = [
                { element: barangSelect, name: 'Barang Tetap' },
                { element: departemenSelect, name: 'Departemen' },
                { element: penggunaInput, name: 'Nama Pengguna' },
                { element: tanggalInput, name: 'Tanggal Keluar' },
                { element: jamKeluarInput, name: 'Jam Keluar' },
                { element: statusSelect, name: 'Status' }
            ];

            let isValid = true;
            let firstInvalidField = null;

            requiredFields.forEach(field => {
                if (!field.element.value.trim()) {
                    isValid = false;
                    field.element.classList.add('border-red-300', 'ring-2', 'ring-red-100');
                    if (!firstInvalidField) {
                        firstInvalidField = field;
                    }
                } else {
                    field.element.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                }
            });

            if (!isValid && firstInvalidField) {
                firstInvalidField.element.focus();
                showNotification(`Field ${firstInvalidField.name} wajib diisi!`, 'error');
            }

            return isValid;
        }

        // Form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            if (!validateForm()) {
                return;
            }

            // Show loading
            loadingOverlay.classList.remove('hidden');

            // Submit form
            setTimeout(() => {
                this.submit();
            }, 1000);
        });

        // Reset form
        resetBtn.addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin mereset form? Semua data yang sudah diisi akan hilang.')) {
                form.reset();
                barangPreview.classList.add('hidden');
                
                // Reset validation classes
                document.querySelectorAll('.border-red-300').forEach(el => {
                    el.classList.remove('border-red-300', 'ring-2', 'ring-red-100');
                });

                // Reset summary
                summaryBarang.textContent = 'Belum dipilih';
                summaryDepartemen.textContent = '-';
                summaryPengguna.textContent = '-';
                summaryStatus.textContent = 'Dipinjam';
                summaryWaktu.textContent = '-';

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

            // Show notification
            setTimeout(() => {
                notification.classList.remove('translate-x-full');
            }, 100);

            // Hide notification
            setTimeout(() => {
                notification.classList.add('translate-x-full');
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Auto-focus first field
        barangSelect.focus();

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl/Cmd + S to save
            if ((e.ctrlKey || e.metaKey) && e.key === 's') {
                e.preventDefault();
                form.dispatchEvent(new Event('submit'));
            }

            // Ctrl/Cmd + R to reset
            if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
                e.preventDefault();
                resetBtn.click();
            }

            // Escape to go back
            if (e.key === 'Escape') {
                window.location.href = "{{ route('barangKeluarAset.index') }}";
            }
        });

        // Set current time as default for jam_keluar
        const now = new Date();
        const currentTime = now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0');
        jamKeluarInput.value = currentTime;
        updateSummary();

        // Status change handler
        statusSelect.addEventListener('change', function() {
            const jamKembaliDiv = jamKembaliInput.closest('div');
            
            if (this.value === 'dikembalikan') {
                jamKembaliDiv.classList.remove('opacity-50');
                jamKembaliInput.required = true;
                if (!jamKembaliInput.value) {
                    jamKembaliInput.value = currentTime;
                }
            } else {
                jamKembaliDiv.classList.add('opacity-50');
                jamKembaliInput.required = false;
            }
            updateSummary();
        });

        // Initialize
        updateSummary();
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
