<?php

// app/Models/PemilikAset.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PemilikAset extends Model
{
    protected $fillable = ['name'];

    public function barangs()
    {
        return $this->hasMany(\App\Models\Barang::class);
    }
}
