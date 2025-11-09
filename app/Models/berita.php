<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class berita extends Model
{
    public function kategori()
    {
        return $this->belongsTo(kategori::class, 'kategori_id');
    }
    public function author()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
