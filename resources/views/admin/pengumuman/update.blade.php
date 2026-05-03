@extends('layouts.admin')

@section('title', 'Edit Pengumuman')
@section('header', 'Edit Pengumuman')

@section('content')
<div class="mb-6">
    <a href="{{ url('/admin/pengumuman') }}" class="text-gray-500 hover:text-psi-red transition flex items-center inline-block">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Kembali ke Daftar
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden p-6 max-w-4xl">
    <form action="{{ url('/admin/pengumuman/'.$pengumuman->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pengumuman</label>
                    <input type="text" name="title" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $pengumuman->title }}" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konten Pengumuman</label>
                    <textarea name="content" rows="12" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none font-mono text-sm" required>{{ $pengumuman->content }}</textarea>
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori_id" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ $pengumuman->kategori_id == $kategori->id ? 'selected' : '' }}>{{ $kategori->title }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Utama (URL)</label>
                    <input type="url" name="image" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $pengumuman->image }}" required>
                </div>
                
                <div class="pt-4">
                    <button type="submit" class="w-full bg-psi-red text-white py-2 px-4 rounded hover:bg-psi-dark transition font-semibold flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        Update Pengumuman
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
