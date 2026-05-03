@extends('layouts.admin')

@section('title', 'Pengaturan Website')
@section('header', 'Pengaturan Website')

@section('content')
<div class="mb-6">
    <h3 class="text-lg font-semibold text-gray-800">Pengaturan Umum</h3>
    <p class="text-sm text-gray-500">Kelola informasi utama, profil, dan tautan sosial media website Anda.</p>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden p-6 max-w-4xl">
    <form action="{{ url('/admin/pengaturan') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="space-y-8">
            <!-- Bagian 1: Informasi Dasar -->
            <div>
                <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-4">Informasi Dasar & Branding</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Website</label>
                            <input type="text" name="site_name" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $pengaturan->site_name ?? '' }}" required>
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Logo (Utama)</label>
                                @if($pengaturan && $pengaturan->logo_image)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $pengaturan->logo_image) }}" class="h-10 object-contain border rounded p-1 bg-gray-50">
                                    </div>
                                @endif
                                <input type="file" name="logo_image" class="w-full text-xs border rounded p-1" accept="image/*">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Upload Ikon (Favicon)</label>
                                @if($pengaturan && $pengaturan->site_icon)
                                    <div class="mb-2">
                                        <img src="{{ asset('storage/' . $pengaturan->site_icon) }}" class="w-10 h-10 object-contain border rounded p-1 bg-gray-50">
                                    </div>
                                @endif
                                <input type="file" name="site_icon" class="w-full text-xs border rounded p-1" accept="image/*">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Atau Gunakan Link Logo (Opsional)</label>
                            <input type="url" name="logo_url" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none text-sm" value="{{ $pengaturan->logo_url ?? '' }}" placeholder="https://example.com/logo.png">
                            <p class="text-[10px] text-gray-400 mt-1">Gunakan link jika tidak ingin mengupload gambar.</p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat (Footer/Meta)</label>
                        <textarea name="site_description" rows="4" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">{{ $pengaturan->site_description ?? '' }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Tentang Kami (About Us) -->
            <div>
                <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-4">Tentang Kami (Profil DPW PSI Sulteng)</h4>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sejarah / Profil Singkat</label>
                        <textarea name="about_profile" rows="5" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none font-mono text-sm">{{ $pengaturan->about_profile ?? '' }}</textarea>
                        <p class="text-xs text-gray-500 mt-1">Gunakan tag HTML dasar seperti &lt;p&gt;, &lt;b&gt; untuk format paragraf.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Visi</label>
                            <textarea name="about_vision" rows="4" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">{{ $pengaturan->about_vision ?? '' }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Misi</label>
                            <textarea name="about_mission" rows="4" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">{{ $pengaturan->about_mission ?? '' }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Social Media Links -->
            <div>
                <h4 class="text-md font-semibold text-gray-800 border-b pb-2 mb-4">Tautan Sosial Media</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-600 text-white rounded flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/></svg>
                        </div>
                        <input type="url" name="socmed_facebook" class="w-full px-4 py-2 border rounded focus:ring-blue-600 focus:border-blue-600 outline-none" placeholder="https://facebook.com/..." value="{{ $pengaturan->socmed_facebook ?? '' }}">
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-pink-600 text-white rounded flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                        </div>
                        <input type="url" name="socmed_instagram" class="w-full px-4 py-2 border rounded focus:ring-pink-600 focus:border-pink-600 outline-none" placeholder="https://instagram.com/..." value="{{ $pengaturan->socmed_instagram ?? '' }}">
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-black text-white rounded flex items-center justify-center flex-shrink-0">
                            <!-- X (Twitter) Logo -->
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                        </div>
                        <input type="url" name="socmed_twitter" class="w-full px-4 py-2 border rounded focus:ring-gray-900 focus:border-gray-900 outline-none" placeholder="https://x.com/..." value="{{ $pengaturan->socmed_twitter ?? '' }}">
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-red-600 text-white rounded flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.582 6.186c-.23-.86-.908-1.538-1.768-1.768C18.254 4 12 4 12 4s-6.254 0-7.814.418c-.86.23-1.538.908-1.768 1.768C2 7.746 2 12 2 12s0 4.254.418 5.814c.23.86.908 1.538 1.768 1.768C5.746 20 12 20 12 20s6.254 0 7.814-.418c.86-.23 1.538-.908 1.768-1.768C22 16.254 22 12 22 12s0-4.254-.418-5.814zM9.999 15.5v-7l6.5 3.5-6.5 3.5z"/></svg>
                        </div>
                        <input type="url" name="socmed_youtube" class="w-full px-4 py-2 border rounded focus:ring-red-600 focus:border-red-600 outline-none" placeholder="https://youtube.com/..." value="{{ $pengaturan->socmed_youtube ?? '' }}">
                    </div>
                </div>
            </div>

            <div class="pt-6 border-t border-gray-200">
                <button type="submit" class="w-full bg-psi-red text-white py-3 px-4 rounded hover:bg-psi-dark transition font-semibold flex justify-center items-center shadow">
                    <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                    Simpan Semua Pengaturan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
