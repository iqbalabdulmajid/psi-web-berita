@extends('layouts.admin')

@section('title', 'Tambah Iklan')
@section('header', 'Tambah Iklan')

@section('content')
<div class="mb-6">
    <a href="{{ url('/admin/iklan') }}" class="text-gray-500 hover:text-psi-red transition flex items-center inline-block">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Kembali ke Daftar
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden p-6 max-w-2xl">
    <form action="{{ url('/admin/iklan') }}" method="POST">
        @csrf
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan / Iklan</label>
                <input type="text" name="name" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" placeholder="Masukkan nama iklan" required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tautan / URL Tujuan (Link)</label>
                <input type="url" name="link" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" placeholder="https://..." required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">URL Gambar Banner</label>
                <input type="url" name="image" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" placeholder="https://..." required>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status Iklan</label>
                <select name="status" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">
                    <option value="Aktif">Aktif (Ditampilkan)</option>
                    <option value="Nonaktif">Non-aktif (Disembunyikan)</option>
                </select>
            </div>
            
            <div class="pt-4">
                <button type="submit" class="w-full bg-psi-red text-white py-2 px-4 rounded hover:bg-psi-dark transition font-semibold flex justify-center items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                    Simpan Iklan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
