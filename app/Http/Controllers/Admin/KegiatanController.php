<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::with('kategori')->latest()->get();
        return view('admin.kegiatan.index', compact('kegiatans'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.kegiatan.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'kategori_id' => 'required',
        ]);
        Kegiatan::create($request->all());
        return redirect('/admin/kegiatan')->with('success', 'Kegiatan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kegiatan = Kegiatan::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.kegiatan.update', compact('kegiatan', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'kategori_id' => 'required',
        ]);
        $kegiatan = Kegiatan::findOrFail($id);
        $kegiatan->update($request->all());
        return redirect('/admin/kegiatan')->with('success', 'Kegiatan berhasil diupdate!');
    }

    public function destroy($id)
    {
        Kegiatan::findOrFail($id)->delete();
        return back()->with('success', 'Kegiatan berhasil dihapus!');
    }
}
