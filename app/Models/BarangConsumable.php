<?php

// app/Models/BarangConsumable.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangConsumable extends Model
{
    protected $fillable = [
        'kode', 'nama', 'kategori_id', 'brand_id', 'supplier_id', 'stok',
        'harga_beli', 'deskripsi', 'foto'
    ];

    public function kategori() { return $this->belongsTo(KategoriBarang::class); }
    public function brand() { return $this->belongsTo(Brand::class); }
    public function supplier() { return $this->belongsTo(Supplier::class); }
}
