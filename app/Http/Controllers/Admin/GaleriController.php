<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kategori;
use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeris = Galeri::with('kategori')->latest()->get();
        return view('admin.galeri.index', compact('galeris'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.galeri.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'kategori_id' => 'required',
            'image' => 'required',
        ]);
        Galeri::create($request->all());
        return redirect('/admin/galeri')->with('success', 'Galeri berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $galeri = Galeri::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.galeri.update', compact('galeri', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'kategori_id' => 'required',
            'image' => 'required',
        ]);
        $galeri = Galeri::findOrFail($id);
        $galeri->update($request->all());
        return redirect('/admin/galeri')->with('success', 'Galeri berhasil diupdate!');
    }

    public function destroy($id)
    {
        Galeri::findOrFail($id)->delete();
        return back()->with('success', 'Galeri berhasil dihapus!');
    }
}
