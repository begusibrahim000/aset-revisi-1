<?php

// app/Models/KategoriBarang.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barangs';
    protected $fillable = ['name'];

    // Relasi ke Barang (nanti)
    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
