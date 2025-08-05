<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\{Brand, Supplier, KategoriBarang, Lokasi, Kondisi, TipeBarang, Departemen, PemilikAset,
    BarangTetap, BarangConsumable, BarangMasuk, BarangKeluar, BarangKeluarAset, Perawatan, Mahasiswa, HistoriStok};

class DatabaseSeederV4 extends Seeder
{
    public function run(): void
    {
        // MASTER DATA
        $brand = Brand::create(['name' => 'Acer']);
        // $supplier = Supplier::create(['name' => 'PT Sumber Makmur', 'alamat' => 'Jl. Supplier No.1', 'telepon' => '021123456']);
        $supplier = Supplier::create(['name' => 'PT Sumber Makmur']);
        $kategori = KategoriBarang::create(['name' => 'Elektronik']);
        $lokasi = Lokasi::create(['name' => 'Gudang Utama']);
        $kondisi = Kondisi::create(['name' => 'Baik']);
        $tipe = TipeBarang::create(['name' => 'Laptop']);
        $departemen = Departemen::create(['name' => 'IT']);
        $pemilik = PemilikAset::create(['name' => 'Budi']);

        // BARANG TETAP
        $barangTetap = BarangTetap::create([
            'kode' => 'BT001',
            'nama' => 'Laptop Acer',
            'kategori_id' => $kategori->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'lokasi_id' => $lokasi->id,
            'tipe_id' => $tipe->id,
            'kondisi_id' => $kondisi->id,
            // 'pemilik_aset_id' => $pemilik->id,
            'pemilik_id' => $pemilik->id,
            // 'tanggal_perolehan' => now()->subYear(),
            'tahun_perolehan' => now()->subYear(),
            'nilai_perolehan' => 8000000,
            'keterangan' => 'Unit kerja IT'
        ]);

        // BARANG CONSUMABLE
        $barangConsumable = BarangConsumable::create([
            'kode' => 'BC001',
            'nama' => 'Tinta Epson',
            'kategori_id' => $kategori->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'stok' => 50,
            'harga_beli' => 75000,
            'deskripsi' => 'Untuk printer kantor'
        ]);

        // BARANG MASUK
        BarangMasuk::create([
            'barang_consumable_id' => $barangConsumable->id,
            'tanggal_masuk' => now()->subDays(10),
            'jumlah' => 20,
            'harga_satuan' => 75000
        ]);

        // BARANG KELUAR
        BarangKeluar::create([
            'barang_consumable_id' => $barangConsumable->id,
            'tanggal_keluar' => now()->subDays(5),
            'jumlah' => 5,
            'departemen_id' => $departemen->id,
            'keperluan' => 'Refill printer'
        ]);

        // BARANG KELUAR ASET
        BarangKeluarAset::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal_keluar' => now()->subDays(20),
            'departemen_id' => $departemen->id,
            'penanggung_jawab' => 'Andi'
        ]);

        // PERAWATAN
        Perawatan::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal' => now()->subDays(3),
            'keterangan' => 'Service rutin'
        ]);

        // MAHASISWA
        Mahasiswa::create([
            'nama' => 'Agus Saputra',
            'nim' => '2201001',
            'prodi' => 'Teknik Informatika',
            'angkatan' => 2022
        ]);

        // HISTORI STOK
        HistoriStok::create([
            'barang_habis_pakai_id' => $barangConsumable->id,
            'jenis' => 'masuk',
            'jumlah' => 20,
            'sumber' => 'BarangMasuk #1',
            'keterangan' => 'Tambahan stok',
            'waktu' => now()->subDays(10)
        ]);

        HistoriStok::create([
            'barang_habis_pakai_id' => $barangConsumable->id,
            'jenis' => 'keluar',
            'jumlah' => 5,
            'sumber' => 'BarangKeluar #1',
            'keterangan' => 'Digunakan',
            'waktu' => now()->subDays(5)
        ]);
    }
}
