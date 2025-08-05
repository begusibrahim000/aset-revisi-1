<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;
use App\Models\KategoriBarang;
use App\Models\Supplier;
use App\Models\Kondisi;
use App\Models\Lokasi;
use App\Models\TipeBarang;
use App\Models\Departemen;
use App\Models\PemilikAset;
use App\Models\Mahasiswa;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        Brand::create(['name' => 'HP']);
        Brand::create(['name' => 'Canon']);

        KategoriBarang::create(['name' => 'Elektronik']);
        KategoriBarang::create(['name' => 'Peralatan Kantor']);

        Supplier::create(['name' => 'PT. Teknologi Jaya', 'contact' => '08123456789', 'email' => 'info@tekjaya.com', 'address' => 'Jl. Merdeka No. 12']);
        Supplier::create(['name' => 'PT. Paperindo', 'contact' => null, 'email' => null, 'address' => null]);

        Kondisi::create(['name' => 'Baik']);
        Kondisi::create(['name' => 'Rusak Ringan']);

        Lokasi::create(['name' => 'Gudang A']);
        Lokasi::create(['name' => 'Ruang Server']);

        TipeBarang::create(['name' => 'Laptop']);
        TipeBarang::create(['name' => 'Printer']);

        Departemen::create(['name' => 'IT Support']);
        Departemen::create(['name' => 'Keuangan']);

        PemilikAset::create(['name' => 'Universitas X']);
        PemilikAset::create(['name' => 'Fakultas Teknik']);

        Mahasiswa::create(['nim' => '1234567890', 'nama' => 'Andi Wijaya', 'status' => 'aktif']);
    }
}
