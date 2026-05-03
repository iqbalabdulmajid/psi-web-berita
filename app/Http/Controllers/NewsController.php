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
        $query = Berita::with('kategori')->latest();

        if ($request->has('category') && $request->category != '') {
            $query->where('kategori_id', $request->category);
        }

        if ($request->has('search') && $request->search != '') {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('content', 'like', '%' . $request->search . '%');
            });
        }

        $beritas    = $query->paginate(9);
        $categories = Kategori::withCount('beritas')->get();
        $activeCategory = $request->category ? Kategori::find($request->category) : null;

        return view('news.index', compact('beritas', 'categories', 'activeCategory'));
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
