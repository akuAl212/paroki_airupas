<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PetugasGereja extends Model
{
    protected $table = 'petugas_gereja';

    protected $fillable = ['nama', 'kategori', 'foto', 'keterangan'];
}