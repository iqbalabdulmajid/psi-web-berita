<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $table = 'beritas';
    protected $fillable = ['title', 'content', 'kategori_id', 'template_layout', 'iklan_id', 'image', 'image_content_1', 'image_content_2'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function iklan()
    {
        return $this->belongsTo(Iklan::class);
    }
}
