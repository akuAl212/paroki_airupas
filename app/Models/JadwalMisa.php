<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalMisa extends Model
{
    protected $table = 'jadwal_misa';
    protected $fillable = ['hari', 'waktu', 'tempat', 'keterangan'];
}
