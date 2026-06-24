<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WisataPolygon extends Model
{
    protected $table = 'wisata_polygons';

    protected $fillable = [
        'nama_kawasan',
        'deskripsi',
        'foto',
        'geom'
    ];
}
