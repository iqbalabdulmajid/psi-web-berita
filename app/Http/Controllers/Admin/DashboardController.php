<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kegiatan;
use App\Models\Pengumuman;
use App\Models\Galeri;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'berita' => Berita::count(),
            'kegiatan' => Kegiatan::count(),
            'pengumuman' => Pengumuman::count(),
            'galeri' => Galeri::count(),
        ];
        
        $recent_beritas = Berita::latest()->take(5)->get();
        
        return view('admin.dashboard.index', compact('stats', 'recent_beritas'));
    }
}
