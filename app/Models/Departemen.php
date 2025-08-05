<?php

// app/Models/Departemen.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $fillable = ['name'];

    public function barangKeluar()
    {
        return $this->hasMany(\App\Models\TransaksiBarangKeluar::class);
    }

    public function barangKeluarAset()
    {
        return $this->hasMany(\App\Models\BarangKeluarAset::class);
    }
}
