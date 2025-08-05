<?php

// app/Models/Supplier.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name', 'contact', 'email', 'address'];

    // Relasi ke barang masuk
    public function barangMasuk()
    {
        return $this->hasMany(\App\Models\BarangMasuk::class);
    }

    // Relasi ke barang (optional)
    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
