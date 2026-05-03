<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $data = $request->all();

        if ($request->hasFile('image_icon')) {
            $data['image_icon'] = $request->file('image_icon')->store('kategori', 'public');
        }

        Kategori::create($data);
        return redirect('/admin/kategori')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.kategori.update', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $kategori = Kategori::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('image_icon')) {
            // Hapus ikon lama jika ada
            if ($kategori->image_icon && \Storage::disk('public')->exists($kategori->image_icon)) {
                \Storage::disk('public')->delete($kategori->image_icon);
            }
            $data['image_icon'] = $request->file('image_icon')->store('kategori', 'public');
        }

        $kategori->update($data);
        return redirect('/admin/kategori')->with('success', 'Kategori berhasil diupdate!');
    }

    public function destroy($id)
    {
        Kategori::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus!');
    }
}
