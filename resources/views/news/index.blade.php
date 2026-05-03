@extends('layouts.app')

@section('title', 'Kumpulan Berita - PSI Sulawesi Tengah')

@section('content')
<!-- Page Header -->
<div class="bg-psi-red text-white py-12 md:py-16 mt-0">
    <div class="container mx-auto px-4 max-w-6xl">
        <h1 class="text-3xl md:text-5xl font-bold mb-4" data-aos="fade-up">Berita PSI Sulteng</h1>
        <p class="text-lg text-red-100 max-w-2xl" data-aos="fade-up" data-aos-delay="100">Kumpulan berita, liputan, dan siaran pers terbaru dari Dewan Pimpinan Wilayah Partai Solidaritas Indonesia Sulawesi Tengah.</p>
    </div>
</div>

<div class="container mx-auto px-4 max-w-6xl py-12">
    <div class="flex flex-col md:flex-row gap-8">
        
        <!-- Main Content (News Grid) -->
        <div class="md:w-3/4">
            <!-- Filter Info -->
            @if(request('category'))
                <div class="bg-gray-100 border-l-4 border-psi-red p-4 mb-6 rounded flex justify-between items-center">
                    <span class="font-medium text-gray-700">Menampilkan berita untuk kategori: <strong>{{ $categories->firstWhere('id', request('category'))->title ?? 'Tidak Diketahui' }}</strong></span>
                    <a href="{{ url('/news') }}" class="text-sm text-red-600 hover:underline">Hapus Filter &times;</a>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                @forelse($beritas as $index => $news)
                <div data-aos="fade-up" data-aos-delay="{{ 100 * ($index % 3 + 1) }}" class="bg-white rounded overflow-hidden shadow-sm hover:shadow-md transition flex flex-col h-full border border-gray-100">
                    <a href="{{ url('/news/'.$news->id) }}" class="block overflow-hidden relative">
                        <img src="{{ $news->image }}" alt="{{ $news->title }}" class="w-full h-48 object-cover transform hover:scale-105 transition duration-500">
                        @if($news->kategori)
                        <span class="absolute top-4 left-4 bg-psi-red text-white text-xs font-bold px-2 py-1 uppercase rounded-sm">{{ $news->kategori->title }}</span>
                        @endif
                    </a>
                    <div class="p-5 flex flex-col flex-grow">
                        <div class="text-xs text-gray-500 mb-2 flex items-center">
                            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            {{ $news->created_at->format('d F Y') }}
                        </div>
                        <h3 class="font-bold text-lg mb-3 leading-snug"><a href="{{ url('/news/'.$news->id) }}" class="hover:text-psi-red transition">{{ $news->title }}</a></h3>
                        <p class="text-gray-600 text-sm mb-4 flex-grow">{{ Str::limit(strip_tags($news->content), 100) }}</p>
                        
                        <a href="{{ url('/news/'.$news->id) }}" class="text-psi-red text-sm font-semibold flex items-center mt-auto group">
                            Baca Selengkapnya <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                        </a>
                    </div>
                </div>
                @empty
                <div class="col-span-full py-12 text-center text-gray-500 bg-gray-50 rounded border border-dashed border-gray-300">
                    <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                    <p class="text-lg">Belum ada berita yang diterbitkan.</p>
                    @if(request('category'))
                    <a href="{{ url('/news') }}" class="text-psi-red mt-2 inline-block hover:underline">Tampilkan semua berita</a>
                    @endif
                </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                {{ $beritas->appends(request()->query())->links('pagination::tailwind') }}
            </div>
        </div>

        <!-- Sidebar -->
        <div class="md:w-1/4">
            <!-- Search Widget (Optional, can be added later) -->
            <!-- <div class="bg-white p-6 rounded shadow-sm border border-gray-100 mb-8" data-aos="fade-left">
                <h3 class="font-bold uppercase text-sm mb-4 border-b pb-2">Cari Berita</h3>
                <form action="" method="GET" class="flex">
                    <input type="text" name="search" placeholder="Kata kunci..." class="w-full px-3 py-2 border rounded-l focus:outline-none focus:border-psi-red">
                    <button type="submit" class="bg-psi-red text-white px-3 py-2 rounded-r hover:bg-psi-dark"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg></button>
                </form>
            </div> -->

            <!-- Categories Widget -->
            <div class="bg-white p-6 rounded shadow-sm border border-gray-100 mb-8" data-aos="fade-left" data-aos-delay="100">
                <h3 class="font-bold uppercase text-sm mb-4 border-b pb-2">Kategori Berita</h3>
                <ul class="space-y-2">
                    <li>
                        <a href="{{ url('/news') }}" class="flex items-center text-sm {{ !request('category') ? 'text-psi-red font-bold' : 'text-gray-600 hover:text-psi-red' }} transition">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            Semua Berita
                        </a>
                    </li>
                    @foreach($categories as $cat)
                    <li>
                        <a href="{{ url('/news?category='.$cat->id) }}" class="flex items-center text-sm {{ request('category') == $cat->id ? 'text-psi-red font-bold' : 'text-gray-600 hover:text-psi-red' }} transition">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                            {{ $cat->title }}
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>
            
            <!-- Global Ads Widget (if any) -->
            @if(isset($global_pengaturan) && isset($global_iklan))
                <!-- Maybe later logic for global ads -->
            @endif
        </div>
        
    </div>
</div>
@endsection
