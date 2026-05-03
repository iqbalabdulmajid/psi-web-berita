<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\Iklan;
use App\Models\Kategori;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = Berita::latest();
        
        if ($request->has('category')) {
            $query->where('kategori_id', $request->category);
        }
        
        $beritas = $query->paginate(9);
        $categories = Kategori::all();
        return view('news.index', compact('beritas', 'categories'));
    }

    public function show($id)
    {
        $berita = Berita::with(['kategori', 'iklan'])->findOrFail($id);
        $related_news = Berita::where('kategori_id', $berita->kategori_id)
            ->where('id', '!=', $id)
            ->take(3)
            ->get();

        return view('news.show', compact('berita', 'related_news'));
    }
}
