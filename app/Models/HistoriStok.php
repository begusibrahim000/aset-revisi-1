<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoriStok extends Model
{
    protected $fillable = [
        // 'barang_habis_pakai_id', 'jenis', 'jumlah', 'sumber', 'keterangan', 'waktu'
        'barang_consumables_id', 'barang_tetaps_id', 'jenis', 'jumlah', 'sumber', 'keterangan', 'waktu' // revisi 1
    ];

    // public function barang()
    // {
    //     // return $this->belongsTo(BarangHabisPakai::class);
    //     return $this->belongsTo(BarangConsumable::class);
    // }

    public function barang()
{
    // return $this->belongsTo(BarangConsumable::class, 'barang_habis_pakai_id');
    return $this->belongsTo(BarangConsumable::class, 'barang_consumables_id'); // revisi 1
}
// 
}
