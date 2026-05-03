@extends('layouts.app')

@section('title', 'Beranda - PSI Sulawesi Tengah')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gray-900 h-[500px] overflow-hidden" id="hero-slider">
    @if($hero_news->count() > 0)
        @foreach($hero_news as $index => $news)
        <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out {{ $index == 0 ? 'opacity-100 z-10' : 'opacity-0 z-0' }}" data-slide="{{ $index }}">
            <img src="{{ $news->image }}" class="w-full h-full object-cover opacity-60" alt="Hero Image">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
            <div class="absolute bottom-0 left-0 w-full p-8 md:p-16">
                <div class="container mx-auto max-w-6xl">
                    <span data-aos="fade-up" class="bg-psi-red text-white text-xs font-bold px-3 py-1 uppercase rounded-sm mb-3 inline-block">{{ $news->kategori ? $news->kategori->title : 'Berita Utama' }}</span>
                    <h1 data-aos="fade-up" data-aos-delay="100" class="text-3xl md:text-5xl font-bold text-white mb-4 leading-tight max-w-3xl">{{ $news->title }}</h1>
                    <p data-aos="fade-up" data-aos-delay="200" class="text-gray-200 mb-6 max-w-2xl text-sm md:text-base">{{ Str::limit(strip_tags($news->content), 150) }}</p>
                    <a data-aos="fade-up" data-aos-delay="300" href="{{ url('/news/'.$news->id) }}" class="bg-psi-red text-white font-bold py-2 px-6 rounded text-sm hover:bg-psi-dark transition flex items-center inline-flex">
                        <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
                        BACA SELENGKAPNYA
                    </a>
                </div>
            </div>
        </div>
        @endforeach
        
        <!-- Slider controls -->
        <div class="absolute bottom-6 right-16 flex space-x-2 z-20">
            @foreach($hero_news as $index => $news)
            <div class="hero-dot w-2 h-2 rounded-full bg-white cursor-pointer transition {{ $index == 0 ? 'opacity-100' : 'opacity-50' }}" onclick="changeSlide({{ $index }})"></div>
            @endforeach
        </div>
    @else
        <div class="hero-slide absolute inset-0 z-10 opacity-100">
            <img src="https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover opacity-60" alt="Hero Image">
            <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
        </div>
    @endif
</div>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    
    function changeSlide(index) {
        if(slides.length === 0) return;
        
        // Remove active class from current
        slides[currentSlide].classList.remove('opacity-100', 'z-10');
        slides[currentSlide].classList.add('opacity-0', 'z-0');
        if(dots[currentSlide]) {
            dots[currentSlide].classList.remove('opacity-100');
            dots[currentSlide].classList.add('opacity-50');
        }
        
        currentSlide = index;
        
        // Add active class to new
        slides[currentSlide].classList.remove('opacity-0', 'z-0');
        slides[currentSlide].classList.add('opacity-100', 'z-10');
        if(dots[currentSlide]) {
            dots[currentSlide].classList.remove('opacity-50');
            dots[currentSlide].classList.add('opacity-100');
        }
    }
    
    // Auto slide every 5 seconds
    if(slides.length > 1) {
        setInterval(() => {
            let next = (currentSlide + 1) % slides.length;
            changeSlide(next);
        }, 5000);
    }
</script>

<div class="container mx-auto px-4 max-w-6xl py-12">
    <!-- Berita Terbaru -->
    <div data-aos="fade-up" class="flex justify-between items-end mb-6 border-b pb-2">
        <h2 class="text-xl font-bold uppercase border-b-4 border-psi-red pb-2 -mb-[10px]">Berita Terbaru</h2>
        <a href="{{ url('/news') }}" class="text-psi-red text-sm font-semibold flex items-center hover:underline">Lihat Semua <svg class="w-4 h-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></path></svg></a>
    </div>
    
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-12">
        @forelse($latest_news as $index => $news)
        <div data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}" class="bg-white rounded overflow-hidden shadow-sm hover:shadow-md transition">
            <img src="{{ $news->image }}" alt="News {{ $index + 1 }}" class="w-full h-40 object-cover">
            <div class="p-4">
                <div class="text-xs text-gray-500 mb-2">{{ $news->created_at->format('d F Y') }}</div>
                <h3 class="font-bold text-sm mb-2 leading-snug"><a href="{{ url('/news/'.$news->id) }}" class="hover:text-psi-red transition">{{ Str::limit($news->title, 50) }}</a></h3>
                <a href="{{ url('/news/'.$news->id) }}" class="text-psi-red text-xs font-semibold flex items-center mt-4 group">
                    Baca Selengkapnya <svg class="w-3 h-3 ml-1 transform group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                </a>
            </div>
        </div>
        @empty
        <div class="col-span-4 text-center text-gray-500 py-8">
            Belum ada berita terbaru.
        </div>
        @endforelse
    </div>

    <!-- Kategori & Banner -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div data-aos="fade-right">
            <h2 class="text-xl font-bold uppercase border-b-4 border-psi-red pb-2 mb-6 inline-block">Kategori Populer</h2>
            <!-- TODO: Tambahkan kategori nanti untuk ditampilkan disini nantinya -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                @foreach($categories->take(4) as $kategori)
                <a href="{{ url('/news?category='.$kategori->id) }}" class="border rounded p-4 text-center hover:border-psi-red hover:shadow-md transition group bg-white flex flex-col items-center justify-center">
                    <div class="w-8 h-8 mb-2 text-gray-400 group-hover:text-psi-red transition flex items-center justify-center">
                        {!! $kategori->icon !!}
                    </div>
                    <span class="text-sm font-semibold">{{ $kategori->title }}</span>
                </a>
                @endforeach
            </div>
        </div>
        <div data-aos="fade-left">
            <h2 class="text-xl font-bold uppercase border-b-4 border-psi-red pb-2 mb-6 inline-block">Sponsor & Iklan</h2>
            @if($iklan)
            <a href="{{ $iklan->link }}" target="_blank" class="block bg-white rounded overflow-hidden shadow-sm hover:shadow-md transition">
                <img src="{{ $iklan->image }}" alt="{{ $iklan->name }}" class="w-full h-48 object-cover">
            </a>
            @else
            <div class="bg-psi-red text-white p-6 rounded text-center h-48 flex flex-col justify-center items-center shadow-md">
                <img src="{{ $pengaturan->logo_url ?? 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/120px-Partai_Solidaritas_Indonesia_logo.svg.png' }}" class="h-10 bg-white p-1 rounded mb-2" alt="PSI Logo">
                <h3 class="font-bold text-xl uppercase mb-1">Selamat & Sukses</h3>
                <p class="text-sm text-red-100 uppercase">Atas Pelantikan<br>Pengurus PSI Sulteng<br>Periode 2026 - 2031</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
