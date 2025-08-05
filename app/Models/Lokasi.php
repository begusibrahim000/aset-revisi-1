<?php

// app/Models/Lokasi.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lokasi extends Model
{
    protected $fillable = ['name'];

    // Relasi ke barang (nanti)
    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
