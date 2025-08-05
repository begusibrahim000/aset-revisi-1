<?php

// app/Models/Perawatan.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perawatan extends Model
{
    protected $fillable = [
        'barang_tetap_id', 'tanggal_masuk', 'tanggal_selesai', 'deskripsi_kerusakan', 'status'
    ];

    public function barang()
    {
        return $this->belongsTo(BarangTetap::class, 'barang_tetap_id');
    }
}
