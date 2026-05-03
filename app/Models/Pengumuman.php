<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';
    protected $fillable = ['title', 'content', 'kategori_id', 'image'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
