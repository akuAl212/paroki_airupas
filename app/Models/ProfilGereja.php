<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfilGereja extends Model
{
    protected $table = 'profil_gereja';

    protected $fillable = ['jenis', 'konten'];
}