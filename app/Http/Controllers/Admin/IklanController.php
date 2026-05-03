<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Iklan;
use Illuminate\Http\Request;

class IklanController extends Controller
{
    public function index()
    {
        $iklans = Iklan::all();
        return view('admin.iklan.index', compact('iklans'));
    }

    public function create()
    {
        return view('admin.iklan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        Iklan::create($request->all());
        return redirect('/admin/iklan')->with('success', 'Iklan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $iklan = Iklan::findOrFail($id);
        return view('admin.iklan.update', compact('iklan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $iklan = Iklan::findOrFail($id);
        $iklan->update($request->all());
        return redirect('/admin/iklan')->with('success', 'Iklan berhasil diupdate!');
    }

    public function destroy($id)
    {
        Iklan::findOrFail($id)->delete();
        return back()->with('success', 'Iklan berhasil dihapus!');
    }
}
