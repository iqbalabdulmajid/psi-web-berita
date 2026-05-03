<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaturan;
use App\Models\Pesan;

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

    public function submitContact(Request $request)
    {
        $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'whatsapp'=> 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ], [
            'name.required'    => 'Nama lengkap wajib diisi.',
            'email.required'   => 'Email wajib diisi.',
            'email.email'      => 'Format email tidak valid.',
            'subject.required' => 'Subjek pesan wajib dipilih.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.min'      => 'Pesan minimal 10 karakter.',
        ]);

        Pesan::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'whatsapp' => $request->whatsapp,
            'subject'  => $request->subject,
            'message'  => $request->message,
        ]);

        return redirect('/kontak')->with('success', 'Terima kasih! Pesan Anda telah berhasil terkirim. Kami akan segera merespons.');
    }
}

