@extends('layouts.app')

@section('title', 'Kategori Berita - PSI Sulawesi Tengah')

@section('content')

{{-- ===== HERO HEADER ===== --}}
<div class="relative bg-gray-900 overflow-hidden" style="min-height: 220px;">
    <div class="absolute inset-0">
        <img src="https://images.unsplash.com/photo-1504711434969-e33886168f5c?auto=format&fit=crop&w=1920&q=60"
             class="w-full h-full object-cover opacity-25" alt="Header">
        <div class="absolute inset-0" style="background: linear-gradient(135deg, rgba(154,27,21,0.92) 0%, rgba(30,30,30,0.85) 100%);"></div>
    </div>
    <div class="relative container mx-auto px-4 max-w-6xl py-14 md:py-20 flex flex-col md:flex-row md:items-end md:justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-3" data-aos="fade-up">
                <span class="w-8 h-1 bg-white rounded-full inline-block opacity-60"></span>
                <span class="text-red-200 text-sm font-semibold uppercase tracking-widest">PSI Sulteng</span>
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold text-white mb-2 leading-tight" data-aos="fade-up" data-aos-delay="80">
                Kategori Berita
            </h1>
            <p class="text-red-100/80 text-base max-w-lg" data-aos="fade-up" data-aos-delay="160">
                Temukan berita terkini PSI Sulawesi Tengah berdasarkan topik pilihan Anda.
            </p>
        </div>
        {{-- Search terintegrasi di hero --}}
        <div data-aos="fade-up" data-aos-delay="200" style="min-width: 300px;">
            <form action="{{ url('/news') }}" method="GET">
                @if(request('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                @endif
                <div style="display:flex; background:rgba(255,255,255,0.12); border:1px solid rgba(255,255,255,0.25); border-radius:50px; overflow:hidden; backdrop-filter:blur(8px);">
                    <svg style="width:20px;height:20px;color:#fff;opacity:0.7;margin:auto 14px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari berita..."
                           style="flex:1;background:transparent;border:none;outline:none;color:#fff;font-size:14px;padding:11px 0;">
                    <button type="submit" style="background:#DA251D;border:none;color:#fff;font-weight:700;font-size:13px;padding:0 20px;cursor:pointer;letter-spacing:0.03em;transition:background .2s;"
                            onmouseover="this.style.background='#9B1B15'" onmouseout="this.style.background='#DA251D'">
                        CARI
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 max-w-6xl py-10">

    {{-- ===== FILTER KATEGORI ===== --}}
    <div class="mb-8" data-aos="fade-up">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
            <h2 class="text-base font-bold text-gray-700 uppercase tracking-wider">Filter Kategori</h2>
            @if(request('category') || request('search'))
            <a href="{{ url('/news') }}" style="font-size:12px;color:#DA251D;font-weight:600;display:flex;align-items:center;gap:4px;text-decoration:none;">
                <svg style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                Hapus Filter
            </a>
            @endif
        </div>

        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            {{-- Semua --}}
            <a href="{{ url('/news') }}"
               style="display:inline-flex;align-items:center;gap:8px;padding:8px 18px;border-radius:50px;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;border:1.5px solid;
               {{ !request('category') && !request('search') ? 'background:#DA251D;color:#fff;border-color:#DA251D;box-shadow:0 4px 14px rgba(218,37,29,0.3);' : 'background:#fff;color:#374151;border-color:#E5E7EB;' }}">
                <svg style="width:15px;height:15px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                Semua Berita
                <span style="font-size:11px;padding:1px 7px;border-radius:50px;font-weight:700;
                    {{ !request('category') && !request('search') ? 'background:rgba(255,255,255,0.25);color:#fff;' : 'background:#F3F4F6;color:#6B7280;' }}">
                    {{ $categories->sum('beritas_count') }}
                </span>
            </a>

            @foreach($categories as $cat)
            <a href="{{ url('/news?category='.$cat->id) }}"
               style="display:inline-flex;align-items:center;gap:8px;padding:8px 18px;border-radius:50px;font-size:13px;font-weight:600;text-decoration:none;transition:all .2s;border:1.5px solid;
               {{ request('category') == $cat->id ? 'background:#DA251D;color:#fff;border-color:#DA251D;box-shadow:0 4px 14px rgba(218,37,29,0.3);' : 'background:#fff;color:#374151;border-color:#E5E7EB;' }}">
                <span style="width:18px;height:18px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    @if($cat->image_icon)
                        <img src="{{ asset('storage/' . $cat->image_icon) }}" alt="{{ $cat->title }}" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">
                    @elseif($cat->icon)
                        {!! $cat->icon !!}
                    @endif
                </span>
                {{ $cat->title }}
                <span style="font-size:11px;padding:1px 7px;border-radius:50px;font-weight:700;
                    {{ request('category') == $cat->id ? 'background:rgba(255,255,255,0.25);color:#fff;' : 'background:#F3F4F6;color:#6B7280;' }}">
                    {{ $cat->beritas_count }}
                </span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- ===== INFO FILTER AKTIF ===== --}}
    @if($activeCategory || request('search'))
    <div style="display:flex;align-items:center;gap:10px;margin-bottom:24px;padding:12px 16px;background:#FFF8F8;border:1px solid #FEE2E2;border-radius:10px;" data-aos="fade-up">
        <svg style="width:16px;height:16px;color:#DA251D;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
        <span style="font-size:13px;color:#6B7280;">Menampilkan:</span>
        @if($activeCategory)
            <span style="font-size:12px;font-weight:700;padding:3px 12px;border-radius:50px;background:#DA251D;color:#fff;">{{ $activeCategory->title }}</span>
        @endif
        @if(request('search'))
            <span style="font-size:12px;font-weight:700;padding:3px 12px;border-radius:50px;background:#1F2937;color:#fff;">"{{ request('search') }}"</span>
        @endif
        <span style="font-size:13px;color:#9CA3AF;margin-left:auto;">{{ $beritas->total() }} berita ditemukan</span>
    </div>
    @endif

    {{-- ===== DIVIDER ===== --}}
    <div style="border-top:1px solid #F3F4F6;margin-bottom:28px;"></div>

    {{-- ===== GRID BERITA ===== --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 mb-12">
        @forelse($beritas as $index => $news)
        <article data-aos="fade-up" data-aos-delay="{{ 60 * ($index % 3 + 1) }}"
             style="background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,0.07);border:1px solid #F3F4F6;display:flex;flex-direction:column;transition:box-shadow .25s,transform .25s;"
             onmouseover="this.style.boxShadow='0 12px 32px rgba(0,0,0,0.12)';this.style.transform='translateY(-3px)'"
             onmouseout="this.style.boxShadow='0 1px 4px rgba(0,0,0,0.07)';this.style.transform='none'">

            {{-- Gambar --}}
            <a href="{{ url('/news/'.$news->id) }}" style="display:block;overflow:hidden;position:relative;height:195px;">
                <img src="{{ $news->image }}" alt="{{ $news->title }}"
                     style="width:100%;height:100%;object-fit:cover;transition:transform .5s;"
                     onmouseover="this.style.transform='scale(1.06)'" onmouseout="this.style.transform='scale(1)'">
                {{-- Overlay gradient --}}
                <div style="position:absolute;inset:0;background:linear-gradient(to top, rgba(0,0,0,0.45) 0%, transparent 55%);"></div>
                @if($news->kategori)
                <span style="position:absolute;top:12px;left:12px;background:#DA251D;color:#fff;font-size:10px;font-weight:800;padding:4px 10px;border-radius:50px;text-transform:uppercase;letter-spacing:0.05em;">
                    {{ $news->kategori->title }}
                </span>
                @endif
                {{-- Tanggal di atas gambar --}}
                <span style="position:absolute;bottom:10px;left:12px;color:rgba(255,255,255,0.85);font-size:11px;display:flex;align-items:center;gap:4px;">
                    <svg style="width:12px;height:12px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $news->created_at->format('d M Y') }}
                </span>
            </a>

            {{-- Konten --}}
            <div style="padding:18px 20px 20px;display:flex;flex-direction:column;flex:1;">
                <h3 style="font-weight:700;font-size:15px;color:#111827;margin:0 0 8px;line-height:1.45;flex:1;">
                    <a href="{{ url('/news/'.$news->id) }}" style="color:inherit;text-decoration:none;transition:color .2s;"
                       onmouseover="this.style.color='#DA251D'" onmouseout="this.style.color='#111827'">
                        {{ Str::limit($news->title, 72) }}
                    </a>
                </h3>
                <p style="font-size:13px;color:#6B7280;line-height:1.6;margin:0 0 16px;">
                    {{ Str::limit(strip_tags($news->content), 95) }}
                </p>
                <div style="border-top:1px solid #F9FAFB;padding-top:12px;">
                    <a href="{{ url('/news/'.$news->id) }}"
                       style="display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:700;color:#DA251D;text-decoration:none;letter-spacing:0.02em;transition:gap .2s;"
                       onmouseover="this.style.gap='10px'" onmouseout="this.style.gap='5px'">
                        BACA SELENGKAPNYA
                        <svg style="width:13px;height:13px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            </div>
        </article>
        @empty
        <div class="col-span-3" style="text-align:center;padding:80px 0;" data-aos="fade-up">
            <div style="width:80px;height:80px;background:#FEF2F2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;">
                <svg style="width:36px;height:36px;color:#FCA5A5;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <p style="font-size:17px;font-weight:700;color:#9CA3AF;margin:0 0 8px;">Belum ada berita ditemukan.</p>
            <p style="font-size:13px;color:#D1D5DB;margin:0 0 20px;">Coba ubah kata kunci atau pilih kategori lain.</p>
            @if(request('search') || request('category'))
            <a href="{{ url('/news') }}" style="display:inline-block;padding:10px 24px;background:#DA251D;color:#fff;font-size:13px;font-weight:700;border-radius:50px;text-decoration:none;">
                Tampilkan Semua Berita
            </a>
            @endif
        </div>
        @endforelse
    </div>

    {{-- ===== PAGINATION ===== --}}
    @if($beritas->hasPages())
    <div style="display:flex;justify-content:center;">
        {{ $beritas->appends(request()->query())->links('pagination::tailwind') }}
    </div>
    @endif

</div>
@endsection
