<?php

// app/Models/Kondisi.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kondisi extends Model
{
    protected $fillable = ['name'];

    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
