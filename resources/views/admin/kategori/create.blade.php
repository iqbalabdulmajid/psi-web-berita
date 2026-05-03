@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('header', 'Tambah Kategori')

@section('content')
<div class="mb-6">
    <a href="{{ url('/admin/kategori') }}" class="text-gray-500 hover:text-psi-red transition flex items-center inline-block">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Kembali ke Daftar
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden p-6 max-w-4xl">
    <form action="{{ url('/admin/kategori') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori</label>
                    <input type="text" name="title" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" placeholder="Contoh: Berita Utama" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ikon Gambar (Foto)</label>
                    <input type="file" name="image_icon" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" accept="image/*">
                    <p class="text-xs text-gray-400 mt-1">Gunakan foto/ikon jika tidak ingin menggunakan SVG.</p>
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ikon SVG (Opsional)</label>
                    <input type="text" name="icon" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" placeholder="<svg>...</svg>">
                    <p class="text-xs text-gray-400 mt-1">Kosongkan jika menggunakan ikon gambar di atas.</p>
                </div>
                
                <div class="pt-4">
                    <button type="submit" class="w-full bg-psi-red text-white py-2 px-4 rounded hover:bg-psi-dark transition font-semibold flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                        Simpan Kategori
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
