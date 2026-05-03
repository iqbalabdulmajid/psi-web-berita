@extends('layouts.app')

@section('title', 'Kegiatan - PSI Sulawesi Tengah')

@section('content')
<!-- Page Header -->
<div class="relative bg-psi-dark text-white py-20">
    <!-- Background Image Overlay -->
    <div class="absolute inset-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover opacity-20 mix-blend-luminosity" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-r from-psi-red to-psi-dark/90 mix-blend-multiply"></div>
    </div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <h1 data-aos="fade-up" class="text-3xl md:text-5xl font-bold uppercase mb-4 tracking-tight">Kegiatan Partai</h1>
        <p data-aos="fade-up" data-aos-delay="100" class="text-sm md:text-base text-red-100 font-medium">Beranda &gt; Kegiatan</p>
    </div>
</div>

<div class="container mx-auto px-4 max-w-6xl py-12 md:py-20">
    <div class="text-center mb-12" data-aos="fade-up">
        <h2 class="text-3xl font-bold uppercase mb-2 border-b-4 border-psi-red pb-2 inline-block">Agenda & Aktivitas</h2>
        <p class="text-gray-500 mt-4 max-w-2xl mx-auto">Pantau terus berbagai kegiatan, aksi sosial, dan agenda politik Partai Solidaritas Indonesia di wilayah Sulawesi Tengah.</p>
    </div>

    <!-- Filter/Tabs (Dummy) -->
    <div class="flex flex-wrap justify-center gap-2 mb-12" data-aos="fade-up" data-aos-delay="100">
        <a href="#" class="px-6 py-2 bg-psi-red text-white rounded-full font-semibold text-sm hover:bg-psi-dark transition shadow-md">Semua</a>
        <a href="#" class="px-6 py-2 bg-white text-gray-700 rounded-full font-semibold text-sm hover:bg-gray-100 transition border border-gray-200">Aksi Sosial</a>
        <a href="#" class="px-6 py-2 bg-white text-gray-700 rounded-full font-semibold text-sm hover:bg-gray-100 transition border border-gray-200">Kopdar</a>
        <a href="#" class="px-6 py-2 bg-white text-gray-700 rounded-full font-semibold text-sm hover:bg-gray-100 transition border border-gray-200">Pendidikan Politik</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Kegiatan 1 -->
        <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="100">
            <div class="h-56 overflow-hidden relative">
                <img src="https://images.unsplash.com/photo-1555848962-6e79363ec58f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kegiatan 1" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-bold text-psi-red rounded uppercase tracking-wider">Aksi Sosial</div>
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg> 15 April 2026</span>
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg> Palu</span>
                </div>
                <h3 class="font-bold text-xl mb-3 text-gray-900 group-hover:text-psi-red transition">PSI Sulteng Gelar Aksi Sosial di Beberapa Kabupaten</h3>
                <p class="text-gray-600 line-clamp-3 mb-4">Membagikan ribuan paket sembako dan mengadakan pengobatan gratis untuk warga yang membutuhkan di wilayah pelosok.</p>
                <span class="text-psi-red font-semibold text-sm flex items-center group-hover:translate-x-1 transition">Selengkapnya <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg></span>
            </div>
        </div>

        <!-- Kegiatan 2 -->
        <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="200">
            <div class="h-56 overflow-hidden relative">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kegiatan 2" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-bold text-psi-red rounded uppercase tracking-wider">Kopdar</div>
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg> 10 April 2026</span>
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg> Donggala</span>
                </div>
                <h3 class="font-bold text-xl mb-3 text-gray-900 group-hover:text-psi-red transition">Kopi Darat Wilayah (Kopdarwil) PSI Sulteng</h3>
                <p class="text-gray-600 line-clamp-3 mb-4">Pertemuan seluruh pengurus wilayah dan daerah untuk menyamakan visi dan strategi pemenangan.</p>
                <span class="text-psi-red font-semibold text-sm flex items-center group-hover:translate-x-1 transition">Selengkapnya <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg></span>
            </div>
        </div>

        <!-- Kegiatan 3 -->
        <div class="bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition duration-300 group cursor-pointer" data-aos="fade-up" data-aos-delay="300">
            <div class="h-56 overflow-hidden relative">
                <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" alt="Kegiatan 3" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-700">
                <div class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm px-3 py-1 text-xs font-bold text-psi-red rounded uppercase tracking-wider">Pendidikan Politik</div>
            </div>
            <div class="p-6">
                <div class="flex items-center text-sm text-gray-500 mb-3 space-x-4">
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg> 5 April 2026</span>
                    <span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg> Luwuk</span>
                </div>
                <h3 class="font-bold text-xl mb-3 text-gray-900 group-hover:text-psi-red transition">Sekolah Kader Solidaritas Batch 1</h3>
                <p class="text-gray-600 line-clamp-3 mb-4">Pembekalan bagi calon legislatif dan pengurus daerah mengenai ideologi partai dan strategi komunikasi.</p>
                <span class="text-psi-red font-semibold text-sm flex items-center group-hover:translate-x-1 transition">Selengkapnya <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg></span>
            </div>
        </div>
    </div>

    <!-- Pagination (Dummy) -->
    <div class="mt-16 flex justify-center" data-aos="fade-up">
        <nav class="flex items-center space-x-2">
            <a href="#" class="p-2 rounded-md bg-white border border-gray-200 text-gray-500 hover:bg-gray-50"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg></a>
            <a href="#" class="px-4 py-2 rounded-md bg-psi-red text-white font-medium shadow">1</a>
            <a href="#" class="px-4 py-2 rounded-md bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium">2</a>
            <a href="#" class="px-4 py-2 rounded-md bg-white border border-gray-200 text-gray-700 hover:bg-gray-50 font-medium">3</a>
            <a href="#" class="p-2 rounded-md bg-white border border-gray-200 text-gray-500 hover:bg-gray-50"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg></a>
        </nav>
    </div>
</div>
@endsection
