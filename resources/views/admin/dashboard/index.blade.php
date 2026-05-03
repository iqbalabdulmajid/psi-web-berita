@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Dashboard Overview')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-psi-red">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Berita</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['berita'] ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-red-50 text-psi-red rounded-full">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Kegiatan</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['kegiatan'] ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-blue-50 text-blue-500 rounded-full">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Pengumuman</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['pengumuman'] ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-yellow-50 text-yellow-500 rounded-full">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm font-medium text-gray-500 uppercase tracking-wider mb-1">Galeri</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['galeri'] ?? 0 }}</h3>
            </div>
            <div class="p-3 bg-green-50 text-green-500 rounded-full">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-sm p-6">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Selamat Datang di Admin Panel</h3>
    <p class="text-gray-600 mb-4">Gunakan menu di sebelah kiri untuk mengelola konten website DPW PSI Sulawesi Tengah.</p>
</div>
@endsection
