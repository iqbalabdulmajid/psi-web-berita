<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    protected $table = 'pengaturans';
    protected $fillable = [
        'site_name', 'logo_url', 'logo_image', 'site_icon', 'site_description', 
        'about_profile', 'about_vision', 'about_mission', 
        'socmed_facebook', 'socmed_instagram', 'socmed_twitter', 'socmed_youtube'
    ];
}
