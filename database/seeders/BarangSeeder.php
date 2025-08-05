<?php
// database/seeders/BarangSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BarangTetap;
use App\Models\BarangConsumable;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\BarangKeluarAset;
use App\Models\Perawatan;
use Carbon\Carbon;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $barangTetap = BarangTetap::create([
            'kode' => 'AT001',
            'nama' => 'Laptop Lenovo',
            'kategori_id' => 1,
            'brand_id' => 1,
            'tipe_id' => 1,
            'lokasi_id' => 1,
            'kondisi_id' => 1,
            'pemilik_id' => 1,
            'supplier_id' => 1,
            'serial_number' => 'SN1234567890',
            'warna' => 'Hitam',
            'tahun_perolehan' => 2022,
            'harga_beli' => 15000000,
            'status' => 'ready',
            'deskripsi' => 'Laptop untuk kebutuhan administrasi.',
            'foto' => null,
        ]);

        $barangConsumable = BarangConsumable::create([
            'kode' => 'BC001',
            'nama' => 'Kertas A4 80gsm',
            'kategori_id' => 2,
            'brand_id' => 2,
            'supplier_id' => 2,
            'stok' => 500,
            'harga_beli' => 60000,
            'deskripsi' => 'Kertas untuk printer laser',
            'foto' => null,
        ]);

        BarangMasuk::create([
            'barang_consumable_id' => $barangConsumable->id,
            'barang_tetap_id' => $barangTetap->id, // revisi 1
            'supplier_id' => 2,
            'tanggal_masuk' => now(),
            'jumlah' => 200,
            'harga_satuan' => 58000,
            'keterangan' => 'Pengadaan awal',
        ]);

        // revisi 1
        // BarangMasuk::create([
        //     'barang_tetap_id' => $barangTetap->id,
        //     'supplier_id' => 1,
        //     'tanggal_masuk' => now()->subDays(1),
        //     'jumlah' => 3,
        //     'harga_satuan' => 14000000,
        //     'keterangan' => 'Tambahan laptop untuk staf baru',
        // ]);


        BarangKeluar::create([
            'barang_consumable_id' => $barangConsumable->id,
            'departemen_id' => 1,
            'tanggal_keluar' => now(),
            'jumlah' => 50,
            'keperluan' => 'Cetak dokumen',
        ]);

        BarangKeluarAset::create([
            'barang_tetap_id' => $barangTetap->id,
            'departemen_id' => 1,
            'tanggal_keluar' => Carbon::today(),
            'jam_keluar' => '08:00:00',
            'jam_kembali' => null,
            'status' => 'dipinjam',
            'pengguna' => 'Andi Wijaya',
            'keperluan' => 'Presentasi',
        ]);

        Perawatan::create([
            'barang_tetap_id' => $barangTetap->id,
            'tanggal_masuk' => now(),
            'tanggal_selesai' => null,
            'deskripsi_kerusakan' => 'Laptop tidak bisa menyala',
            'status' => 'perbaikan',
        ]);
    }
}
