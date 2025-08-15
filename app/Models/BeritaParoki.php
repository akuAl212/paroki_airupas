<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaParoki extends Model
{
    protected $fillable = [
        'judul',
        'thumbnail',
        'konten'
    ];

    
    public function galleries()
    {
        return $this->hasMany(BeritaGallery::class, 'berita_paroki_id');
    }


}
