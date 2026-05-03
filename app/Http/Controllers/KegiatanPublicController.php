<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kegiatan;

class KegiatanPublicController extends Controller
{
    public function index()
    {
        $kegiatans = Kegiatan::with('kategori')->latest()->paginate(9);
        return view('kegiatan.index', compact('kegiatans'));
    }
}
