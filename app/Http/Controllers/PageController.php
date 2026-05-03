<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;

class PageController extends Controller
{
    public function about()
    {
        $pengaturan = Pengaturan::first();
        return view('about.index', compact('pengaturan'));
    }

    public function contact()
    {
        $pengaturan = Pengaturan::first();
        return view('kontak.index', compact('pengaturan'));
    }
}
