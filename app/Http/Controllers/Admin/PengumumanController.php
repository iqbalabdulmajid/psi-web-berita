<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\Kategori;
use Illuminate\Http\Request;

class PengumumanController extends Controller
{
    public function index()
    {
        $pengumumans = Pengumuman::with('kategori')->latest()->get();
        return view('admin.pengumuman.index', compact('pengumumans'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('admin.pengumuman.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'kategori_id' => 'required',
        ]);
        Pengumuman::create($request->all());
        return redirect('/admin/pengumuman')->with('success', 'Pengumuman berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $pengumuman = Pengumuman::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.pengumuman.update', compact('pengumuman', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'kategori_id' => 'required',
        ]);
        $pengumuman = Pengumuman::findOrFail($id);
        $pengumuman->update($request->all());
        return redirect('/admin/pengumuman')->with('success', 'Pengumuman berhasil diupdate!');
    }

    public function destroy($id)
    {
        Pengumuman::findOrFail($id)->delete();
        return back()->with('success', 'Pengumuman berhasil dihapus!');
    }
}
