<?php

// app/Models/BarangTetap.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangTetap extends Model
{
    protected $fillable = [
        'kode', 'nama', 'kategori_id', 'brand_id', 'tipe_id', 'supplier_id',
        'lokasi_id', 'kondisi_id', 'pemilik_id', 'serial_number', 'warna',
        'tahun_perolehan', 'harga_beli', 'status','deskripsi', 'foto'
    ];

    // Tambahkan relasi berikut ini:
    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'kategori_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }

    public function kondisi()
    {
        return $this->belongsTo(Kondisi::class, 'kondisi_id');
    }

    public function pemilik()
    {
        return $this->belongsTo(PemilikAset::class, 'pemilik_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function tipe()
    {
        return $this->belongsTo(TipeBarang::class, 'tipe_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }
}
