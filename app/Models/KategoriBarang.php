<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barangs';
    protected $fillable = ['name'];

    // Relasi ke barang tetap
    public function barangTetap()
    {
        return $this->hasMany(\App\Models\BarangTetap::class, 'kategori_id');
    }

    // Relasi ke barang habis pakai
    public function barangConsumable()
    {
        return $this->hasMany(\App\Models\BarangConsumable::class, 'kategori_id');
    }
}
