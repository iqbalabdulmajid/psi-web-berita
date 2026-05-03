@extends('layouts.app')

@section('title', 'Berita - DPW PSI Sulteng Perkuat Konsolidasi')

@section('content')
<div class="container mx-auto px-4 max-w-6xl py-8">
    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 mb-6 flex items-center">
        <a href="{{ url('/') }}" class="hover:text-psi-red">Beranda</a>
        <span class="mx-2">&gt;</span>
        <a href="{{ url('/news') }}" class="hover:text-psi-red">Berita</a>
        <span class="mx-2">&gt;</span>
        <span class="text-gray-700">DPW PSI Sulteng Perkuat Konsolidasi Menuju Partai Modern dan Terbuka</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main Content -->
        <div class="lg:col-span-2">
            <h1 class="text-3xl md:text-4xl font-bold mb-4 leading-tight">DPW PSI Sulteng Perkuat Konsolidasi Menuju Partai Modern dan Terbuka</h1>
            
            <!-- Meta -->
            <div class="flex items-center text-sm text-gray-500 mb-6 space-x-4">
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    22 April 2026
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                    Berita
                </div>
                <div class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    Admin PSI Sulteng
                </div>
            </div>

            <!-- Featured Image -->
            <img src="https://images.unsplash.com/photo-1555848962-6e79363ec58f?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Featured Image" class="w-full rounded-lg mb-8 shadow-sm">

            <!-- Article Body -->
            <div class="prose max-w-none text-gray-800 leading-relaxed mb-8">
                <p class="mb-4">
                    DPW Partai Solidaritas Indonesia (PSI) Sulawesi Tengah menggelar rapat koordinasi guna memperkuat konsolidasi internal dan menyusun langkah strategis untuk menghadapi tantangan politik ke depan.
                </p>
                <p class="mb-4">
                    Rapat yang berlangsung di Kantor DPW PSI Sulteng ini dihadiri oleh seluruh jajaran pengurus dan membahas berbagai agenda penting, termasuk penguatan struktur organisasi, program kerja, serta perluasan gerakan politik yang modern, terbuka, dan berpihak pada rakyat.
                </p>
                
                <blockquote class="border-l-4 border-psi-red pl-4 my-6 italic text-gray-600 bg-gray-50 py-3 pr-3 rounded-r">
                    "PSI hadir untuk membawa semangat baru dalam politik, dengan mengedepankan transparansi, partisipasi anak muda, serta solusi atas masalah yang dihadapi masyarakat," ujar salah satu pengurus dalam rapat tersebut.
                </blockquote>

                <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" alt="Content Image" class="w-full rounded-lg mb-6 shadow-sm">

                <p class="mb-4">
                    Melalui konsolidasi ini, DPW PSI Sulteng menegaskan komitmennya untuk terus tumbuh menjadi partai yang relevan dengan kebutuhan masyarakat dan menjadi rumah bagi generasi muda yang ingin berkontribusi bagi Indonesia.
                </p>
            </div>

            <!-- Share Buttons -->
            <div class="flex items-center space-x-3 border-t border-b py-4 mb-10">
                <span class="font-semibold text-gray-700">Bagikan:</span>
                <a href="#" class="bg-blue-600 text-white p-2 rounded-full hover:bg-blue-700 transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg></a>
                <a href="#" class="bg-green-500 text-white p-2 rounded-full hover:bg-green-600 transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.888-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg></a>
                <a href="#" class="bg-black text-white p-2 rounded-full hover:bg-gray-800 transition"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
            </div>

            <!-- Berita Terkait -->
            <div>
                <h2 class="text-xl font-bold uppercase border-b-4 border-psi-red pb-2 mb-6 inline-block">Berita Terkait</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div class="bg-white rounded overflow-hidden shadow-sm hover:shadow-md transition">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="News" class="w-full h-32 object-cover">
                        <div class="p-4">
                            <div class="text-xs text-gray-500 mb-1">20 April 2026</div>
                            <h3 class="font-bold text-sm mb-2 leading-snug"><a href="#" class="hover:text-psi-red">Pengurus PSI Sulteng Bahas Program Kerja Tahun 2026</a></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded overflow-hidden shadow-sm hover:shadow-md transition">
                        <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="News" class="w-full h-32 object-cover">
                        <div class="p-4">
                            <div class="text-xs text-gray-500 mb-1">18 April 2026</div>
                            <h3 class="font-bold text-sm mb-2 leading-snug"><a href="#" class="hover:text-psi-red">PSI Sulteng Siap Dukung Anak Muda dalam Dunia Politik</a></h3>
                        </div>
                    </div>
                    <div class="bg-white rounded overflow-hidden shadow-sm hover:shadow-md transition">
                        <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="News" class="w-full h-32 object-cover">
                        <div class="p-4">
                            <div class="text-xs text-gray-500 mb-1">15 April 2026</div>
                            <h3 class="font-bold text-sm mb-2 leading-snug"><a href="#" class="hover:text-psi-red">PSI Sulteng Gelar Aksi Sosial di Beberapa Kabupaten</a></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="hidden lg:block">
            <!-- Papan Reklame/Banner dummy -->
            <div class="bg-gray-100 p-6 rounded text-center mb-8">
                <span class="text-xs text-gray-400 block mb-2">- IKLAN -</span>
                <div class="bg-psi-red text-white p-4 rounded h-64 flex flex-col justify-center items-center">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/120px-Partai_Solidaritas_Indonesia_logo.svg.png" class="h-10 bg-white p-1 rounded mb-2" alt="PSI Logo">
                    <h3 class="font-bold text-lg uppercase mb-1">Mari Bergabung!</h3>
                    <p class="text-sm text-red-100">Bersama PSI Membangun Sulawesi Tengah</p>
                    <a href="#" class="mt-4 bg-white text-psi-red font-bold py-2 px-4 rounded text-sm hover:bg-gray-100">Daftar Sekarang</a>
                </div>
            </div>

            <!-- Popular News Sidebar -->
            <h3 class="font-bold uppercase border-b-2 border-psi-red pb-2 mb-4">Berita Populer</h3>
            <div class="space-y-4">
                <a href="#" class="flex group">
                    <img src="https://images.unsplash.com/photo-1555848962-6e79363ec58f?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" class="w-20 h-20 object-cover rounded mr-3" alt="Thumb">
                    <div>
                        <h4 class="font-bold text-sm group-hover:text-psi-red transition leading-tight">Konsolidasi Internal PSI Sulteng Hadapi Pemilu 2029</h4>
                        <span class="text-xs text-gray-500">22 April 2026</span>
                    </div>
                </a>
                <a href="#" class="flex group">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=150&q=80" class="w-20 h-20 object-cover rounded mr-3" alt="Thumb">
                    <div>
                        <h4 class="font-bold text-sm group-hover:text-psi-red transition leading-tight">Rapat Kerja Wilayah DPW PSI Sulawesi Tengah</h4>
                        <span class="text-xs text-gray-500">10 April 2026</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
