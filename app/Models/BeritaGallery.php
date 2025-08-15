<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BeritaGallery extends Model
{
    use HasFactory;

    protected $fillable = ['berita_paroki_id', 'gambar'];

    public function berita()
    {
        return $this->belongsTo(BeritaParoki::class, 'berita_paroki_id');
    }
}