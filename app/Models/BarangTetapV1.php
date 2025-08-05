<?php

// app/Models/BarangTetap.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangTetap extends Model
{
    protected $fillable = [
        'kode', 'nama', 'kategori_id', 'brand_id', 'tipe_id', 'lokasi_id',
        'kondisi_id', 'pemilik_id', 'supplier_id', 'serial_number',
        'warna', 'tahun_perolehan', 'harga_beli', 'deskripsi', 'foto'
    ];

    public function kategori() { return $this->belongsTo(KategoriBarang::class); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function tipe() { return $this->belongsTo(TipeBarang::class); }
    public function lokasi() { return $this->belongsTo(Lokasi::class); }
    public function kondisi() { return $this->belongsTo(Kondisi::class); }
    public function pemilik() { return $this->belongsTo(PemilikAset::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
}
