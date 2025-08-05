<?php

// app/Models/BarangKeluarAset.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangKeluarAset extends Model
{
    protected $fillable = [
        'barang_tetap_id', 'departemen_id', 'tanggal_keluar', 'jam_keluar',
        'jam_kembali', 'status', 'pengguna', 'keperluan'
    ];

    public function barang()
    {
        return $this->belongsTo(BarangTetap::class, 'barang_tetap_id');
    }

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);
    }
}
