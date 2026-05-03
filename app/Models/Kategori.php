<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategoris';
    protected $fillable = ['title', 'icon', 'image_icon'];

    public function beritas()
    {
        return $this->hasMany(Berita::class);
    }
}
