<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\{
    User,
    Brand,
    Supplier,
    KategoriBarang,
    Lokasi,
    Kondisi,
    Tipe,
    Departemen,
    PemilikAset,
    BarangTetap,
    BarangConsumable,
    BarangMasuk,
    BarangKeluar,
    BarangKeluarAset,
    Perawatan,
    Mahasiswa,
    HistoriStok
};
use Carbon\Carbon;

class DatabaseSeederV2 extends Seeder
{
    public function run(): void
    {
        // User
        $admin = User::factory()->create([
            'name' => 'Admin Super',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password')
        ]);
        $admin->assignRole('superadmin');

        // Master Data
        $brand = Brand::create(['nama' => 'Canon']);
        $supplier = Supplier::create(['nama' => 'PT. Sumber Jaya', 'telepon' => '081234567890', 'alamat' => 'Jl. Contoh No.1']);
        $kategori = KategoriBarang::create(['nama' => 'Elektronik']);
        $lokasi = Lokasi::create(['nama' => 'Gudang A']);
        $kondisi = Kondisi::create(['nama' => 'Baik']);
        $tipe = Tipe::create(['nama' => 'Inventaris']);
        $departemen = Departemen::create(['nama' => 'Teknik']);
        $pemilik = PemilikAset::create(['nama' => 'Universitas Contoh']);

        // Barang Tetap
        $barangTetap = BarangTetap::create([
            'kode' => 'BT001',
            'nama' => 'Laptop Dell',
            'kategori_id' => $kategori->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'lokasi_id' => $lokasi->id,
            'kondisi_id' => $kondisi->id,
            'tipe_id' => $tipe->id,
            'pemilik_aset_id' => $pemilik->id,
            'tanggal_perolehan' => Carbon::now()->subYear(),
            'harga_perolehan' => 12000000,
            'deskripsi' => 'Laptop inventaris',
        ]);

        // Barang Habis Pakai
        $barangHabis = BarangConsumable::create([
            'kode' => 'BC001',
            'nama' => 'Tinta Printer',
            'kategori_id' => $kategori->id,
            'brand_id' => $brand->id,
            'supplier_id' => $supplier->id,
            'stok' => 100,
            'harga_beli' => 150000,
            'deskripsi' => 'Tinta warna hitam',
        ]);

        // Transaksi Masuk
        BarangMasuk::create([
            'barang_consumable_id' => $barangHabis->id,
            'tanggal_masuk' => Carbon::now()->subDays(10),
            'jumlah' => 50,
            'harga_satuan' => 150000
        ]);

        // Transaksi Keluar
        BarangKeluar::create([
            'barang_consumable_id' => $barangHabis->id,
            'tanggal_keluar' => Carbon::now()->subDays(5),
            'jumlah' => 10,
            'departemen_id' => $departemen->id,
            'keperluan' => 'Kebutuhan laboratorium'
        ]);

        // Barang Keluar Aset
        BarangKeluarAset::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal_keluar' => Carbon::now()->subDays(3),
            'departemen_id' => $departemen->id,
            'pengguna' => 'Staff Teknik',
            'keperluan' => 'Peminjaman'
        ]);

        // Perawatan
        Perawatan::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal_perawatan' => Carbon::now()->subDays(1),
            'deskripsi' => 'Service rutin',
            'biaya' => 250000
        ]);

        // Mahasiswa
        Mahasiswa::create([
            'nim' => '12345678',
            'nama' => 'Budi Santoso',
            'angkatan' => 2021,
            'program_studi' => 'Teknik Informatika'
        ]);

        // Histori Stok
        HistoriStok::create([
            'barang_habis_pakai_id' => $barangHabis->id,
            'jenis' => 'masuk',
            'jumlah' => 50,
            'sumber' => 'Seeder',
            'keterangan' => 'Stok awal',
            'waktu' => now()
        ]);

        HistoriStok::create([
            'barang_habis_pakai_id' => $barangHabis->id,
            'jenis' => 'keluar',
            'jumlah' => 10,
            'sumber' => 'Seeder',
            'keterangan' => 'Digunakan laboratorium',
            'waktu' => now()->subDays(5)
        ]);
    }
}
