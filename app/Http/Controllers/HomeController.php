<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Iklan;
use App\Models\Pengaturan;

class HomeController extends Controller
{
    public function index()
    {
        $hero_news = Berita::latest()->take(4)->get();
        $latest_news = Berita::latest()->skip(4)->take(4)->get();
        $categories = Kategori::all();
        $pengaturan = Pengaturan::first();
        $iklan = Iklan::where('status', 'Aktif')->inRandomOrder()->first();
        
        return view('home.index', compact('hero_news', 'latest_news', 'categories', 'pengaturan', 'iklan'));
    }
}
