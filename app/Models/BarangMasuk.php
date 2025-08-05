<?php

// app/Models/BarangMasuk.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $fillable = [
        'barang_consumable_id', 'barang_tetap_id', 'supplier_id', 'tanggal_masuk', 'jumlah', 'harga_satuan', 'keterangan'
    ];

    // revisi 1
    public function barangTetap()
    {
        return $this->belongsTo(BarangTetap::class, 'barang_tetap_id');
    }

    public function barang()
    {
        return $this->belongsTo(BarangConsumable::class, 'barang_consumable_id');
    }



    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}
