<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategori extends Model
{
    public function beritas()
    {
        return $this->hasMany(berita::class);
    }
}
