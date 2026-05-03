<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $pengaturan = Pengaturan::first();
        if ($pengaturan) {
            $pengaturan->update($request->all());
        } else {
            Pengaturan::create($request->all());
        }
        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
