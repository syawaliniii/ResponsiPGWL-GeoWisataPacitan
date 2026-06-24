<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WisataPolyline extends Model
{
    protected $table = 'wisata_polylines';

    protected $fillable = [
        'nama_jalur',
        'deskripsi',
        'foto',
        'geom'
    ];
}
