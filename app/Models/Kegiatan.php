<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    protected $table = 'kegiatan_gereja';

    protected $fillable = [
        'judul',
        'thumbnail',
        'isi',
        'tanggal_mulai',
        'status',
        'slug',
    ];
}
