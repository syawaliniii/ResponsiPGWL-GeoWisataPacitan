<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WisataPoint extends Model
{
    protected $fillable = [
        'nama_wisata',
        'kategori',
        'kecamatan',
        'alamat',
        'deskripsi',
        'harga_tiket',
        'foto',
        'latitude',
        'longitude'
    ];
}
