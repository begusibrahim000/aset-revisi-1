<?php

// app/Models/TipeBarang.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeBarang extends Model
{
    protected $fillable = ['name'];

    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
