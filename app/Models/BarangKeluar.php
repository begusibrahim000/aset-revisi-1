<?php

// app/Models/BarangKeluar.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $fillable = [
        'barang_consumable_id', 'departemen_id', 'tanggal_keluar', 'jumlah', 'keperluan'
    ];

    public function barang()
    {
        return $this->belongsTo(BarangConsumable::class, 'barang_consumable_id');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }
}
