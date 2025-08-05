<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Brand;
use App\Models\Supplier;
use App\Models\KategoriBarang;
use App\Models\Lokasi;
use App\Models\Kondisi;
use App\Models\TipeBarang;
use App\Models\Departemen;
use App\Models\PemilikAset;
use App\Models\BarangTetap;
use App\Models\BarangConsumable;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\BarangKeluarAset;
use App\Models\Perawatan;
use App\Models\Mahasiswa;
use App\Models\HistoriStok;

use Carbon\Carbon;

class DatabaseSeederV3 extends Seeder
{
    public function run(): void
    {
        // User Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password')
        ]);

        // Master Data
        $brand = Brand::create(['name' => 'Canon']);
        $supplier = Supplier::create(['name' => 'PT. Sumber Jaya']);
        $kategori = KategoriBarang::create(['name' => 'Elektronik']);
        $lokasi = Lokasi::create(['name' => 'Gudang A']);
        $kondisi = Kondisi::create(['name' => 'Baik']);
        $TipeBarang = TipeBarang::create(['name' => 'Aset']);
        $departemen = Departemen::create(['name' => 'Teknik']);
        $pemilik = PemilikAset::create(['name' => 'Universitas ABC']);

        // Barang
        $barangTetap = BarangTetap::create([
            'kode' => 'BT001',
            'nama' => 'Laptop Dell',
            'kategori_id' => $kategori->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'lokasi_id' => $lokasi->id,
            'kondisi_id' => $kondisi->id,
            'tipe_id' => $TipeBarang->id,
            // 'pemilik_aset_id' => $pemilik->id,
            'pemilik_id' => $pemilik->id,
            // 'harga_perolehan' => 15000000,
            'harga_beli' => 15000000,
            // 'tanggal_perolehan' => now(),
            'tahun_perolehan' => Carbon::now()->year,
        ]);

        $barangConsumable = BarangConsumable::create([
            'kode' => 'BC001',
            'nama' => 'Tinta Printer',
            'kategori_id' => $kategori->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'stok' => 100,
            'harga_beli' => 200000,
            'deskripsi' => 'Tinta warna hitam',
        ]);

        // Barang Masuk
        BarangMasuk::create([
            'barang_consumable_id' => $barangConsumable->id,
            'tanggal_masuk' => now(),
            'jumlah' => 50,
            'harga_satuan' => 200000,
        ]);

        // Barang Keluar
        BarangKeluar::create([
            'barang_consumable_id' => $barangConsumable->id,
            'tanggal_keluar' => now(),
            'jumlah' => 10,
            'departemen_id' => $departemen->id,
            'keperluan' => 'Untuk printer ruangan 2',
        ]);

        // Barang Keluar Aset
        BarangKeluarAset::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal_keluar' => now(),
            'departemen_id' => $departemen->id,
            'penanggung_jawab' => 'Dosen A',
            'keterangan' => 'Peminjaman Laptop untuk presentasi',
        ]);

        // Perawatan
        Perawatan::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal' => now(),
            'jenis_perawatan' => 'Service rutin',
            'catatan' => 'Pembersihan keyboard dan update OS',
        ]);

        // Mahasiswa
        Mahasiswa::create([
            'nim' => '1234567890',
            'nama' => 'Budi Santoso',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2021,
        ]);

        // Histori Stok
        HistoriStok::create([
            'barang_habis_pakai_id' => $barangConsumable->id,
            'jenis' => 'masuk',
            'jumlah' => 50,
            'sumber' => 'BarangMasuk #1',
            'keterangan' => 'Pengadaan awal',
            'waktu' => now(),
        ]);

        HistoriStok::create([
            'barang_habis_pakai_id' => $barangConsumable->id,
            'jenis' => 'keluar',
            'jumlah' => 10,
            'sumber' => 'BarangKeluar #1',
            'keterangan' => 'Digunakan untuk printer',
            'waktu' => now(),
        ]);
    }
}
