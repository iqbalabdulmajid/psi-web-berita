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
        $data = $request->all();

        // Handle Logo Image Upload
        if ($request->hasFile('logo_image')) {
            if ($pengaturan && $pengaturan->logo_image && \Storage::disk('public')->exists($pengaturan->logo_image)) {
                \Storage::disk('public')->delete($pengaturan->logo_image);
            }
            $data['logo_image'] = $request->file('logo_image')->store('pengaturan', 'public');
        }

        // Handle Site Icon Upload
        if ($request->hasFile('site_icon')) {
            if ($pengaturan && $pengaturan->site_icon && \Storage::disk('public')->exists($pengaturan->site_icon)) {
                \Storage::disk('public')->delete($pengaturan->site_icon);
            }
            $data['site_icon'] = $request->file('site_icon')->store('pengaturan', 'public');
        }

        if ($pengaturan) {
            $pengaturan->update($data);
        } else {
            Pengaturan::create($data);
        }
        return back()->with('success', 'Pengaturan berhasil disimpan!');
    }
}
