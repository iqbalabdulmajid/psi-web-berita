<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Kategori;
use App\Models\Iklan;
use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::with('kategori')->latest()->get();
        return view('admin.berita.index', compact('beritas'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        $iklans = Iklan::where('status', 'Aktif')->get();
        return view('admin.berita.create', compact('kategoris', 'iklans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'kategori_id' => 'required',
        ]);
        Berita::create($request->all());
        return redirect('/admin/berita')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        $kategoris = Kategori::all();
        $iklans = Iklan::where('status', 'Aktif')->get();
        return view('admin.berita.update', compact('berita', 'kategoris', 'iklans'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'kategori_id' => 'required',
        ]);
        $berita = Berita::findOrFail($id);
        $berita->update($request->all());
        return redirect('/admin/berita')->with('success', 'Berita berhasil diupdate!');
    }

    public function destroy($id)
    {
        Berita::findOrFail($id)->delete();
        return back()->with('success', 'Berita berhasil dihapus!');
    }
}
