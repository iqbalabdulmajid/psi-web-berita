<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $global_pengaturan->site_name ?? 'PSI Sulawesi Tengah')</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('meta_description', $global_pengaturan->site_description ?? 'Portal berita resmi DPW Partai Solidaritas Indonesia (PSI) Sulawesi Tengah.')">
    <meta name="keywords" content="PSI, PSI Sulteng, Partai Solidaritas Indonesia, Sulawesi Tengah, Berita Politik, Kaesang Pangarep">
    <meta name="author" content="PSI Sulawesi Tengah">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook / WhatsApp -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', $global_pengaturan->site_name ?? 'PSI Sulawesi Tengah')">
    <meta property="og:description" content="@yield('meta_description', $global_pengaturan->site_description ?? 'Portal berita resmi DPW Partai Solidaritas Indonesia (PSI) Sulawesi Tengah.')">
    <meta property="og:image" content="@yield('meta_image', $global_pengaturan->logo_url ?? asset('images/logo-psi.png'))">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:url" content="{{ url()->current() }}">
    <meta property="twitter:title" content="@yield('title', $global_pengaturan->site_name ?? 'PSI Sulawesi Tengah')">
    <meta property="twitter:description" content="@yield('meta_description', $global_pengaturan->site_description ?? 'Portal berita resmi DPW Partai Solidaritas Indonesia (PSI) Sulawesi Tengah.')">
    <meta property="twitter:image" content="@yield('meta_image', $global_pengaturan->logo_url ?? asset('images/logo-psi.png'))">

    <!-- Favicon -->
    @if($global_pengaturan && $global_pengaturan->site_icon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_pengaturan->site_icon) }}">
    @endif
    <!-- Tailwind CSS (Offline Generated) -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-800 font-sans pt-[72px]">
    <!-- Page Loader -->
    <div id="page-loader"
        class="fixed inset-0 z-[100] bg-white flex flex-col items-center justify-center transition-opacity duration-300">
        <!-- Logo Image (Original) -->
        <img src="{{ asset('images/logo-loader.png') }}" alt="PSI Loading..."
            class="h-32 w-auto animate-pulse mb-6 object-contain"
            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/1200px-Partai_Solidaritas_Indonesia_logo.svg.png'">
        <!-- Loading Dots -->
        <div class="flex space-x-2">
            <div class="w-3 h-3 bg-psi-red rounded-full animate-bounce" style="animation-delay: 0s"></div>
            <div class="w-3 h-3 bg-psi-red rounded-full animate-bounce" style="animation-delay: 0.15s"></div>
            <div class="w-3 h-3 bg-psi-red rounded-full animate-bounce" style="animation-delay: 0.3s"></div>
        </div>
    </div>

    <!-- Script to handle page transition loader -->
    <script>
        function hideLoader() {
            const loader = document.getElementById('page-loader');
            if (loader.style.display !== 'none') {
                loader.classList.add('opacity-0');
                setTimeout(() => {
                    loader.style.display = 'none';
                }, 300);
            }
        }

        // Hide loader when page finishes loading
        window.addEventListener('load', hideLoader);

        // Safety Timeout: Paksa tutup loading setelah 3 detik jika load event kelamaan
        setTimeout(hideLoader, 3000);

        // Show loader when clicking links to transition to another page
        document.addEventListener('DOMContentLoaded', () => {
            const links = document.querySelectorAll('a[href]:not([target="_blank"]):not([href^="#"]):not([href^="javascript"])');
            links.forEach(link => {
                link.addEventListener('click', (e) => {
                    // Only show if the link actually navigates somewhere else
                    const isSamePage = link.pathname === window.location.pathname && link.search === window.location.search;
                    if (!isSamePage && !e.ctrlKey && !e.metaKey) {
                        const loader = document.getElementById('page-loader');
                        loader.style.display = 'flex';
                        setTimeout(() => {
                            loader.classList.remove('opacity-0');
                        }, 10);
                    }
                });
            });
        });
    </script>

    <!-- Navbar -->
    <nav id="main-navbar"
        class="bg-white/95 backdrop-blur-sm fixed top-0 inset-x-0 z-50 transition-all duration-500 shadow-sm">
        <div class="container mx-auto px-4 max-w-6xl">
            <div id="navbar-container" class="flex justify-between items-center py-4 transition-all duration-300">
                <a href="{{ url('/') }}" class="flex items-center shrink">
                    @php
                        $navLogo = asset('images/logo-psi.png');
                        if($global_pengaturan) {
                            if($global_pengaturan->logo_image) {
                                $navLogo = asset('storage/' . $global_pengaturan->logo_image);
                            } elseif($global_pengaturan->logo_url) {
                                $navLogo = $global_pengaturan->logo_url;
                            }
                        }
                    @endphp
                    <img id="navbar-logo" src="{{ $navLogo }}" alt="PSI Logo"
                        class="h-16 w-auto max-w-[65vw] object-contain mr-2 transition-all duration-300"
                        onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/1200px-Partai_Solidaritas_Indonesia_logo.svg.png'">
                </a>

                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6 items-center font-semibold text-sm">
                    <a href="{{ url('/') }}"
                        class="hover:text-psi-red transition {{ request()->is('/') ? 'text-psi-red' : '' }}">BERANDA</a>
                    <a href="{{ url('/about') }}"
                        class="hover:text-psi-red transition {{ request()->is('about') ? 'text-psi-red' : '' }}">TENTANG
                        KAMI</a>
                    <a href="{{ url('/news') }}"
                        class="hover:text-psi-red transition {{ request()->is('news*') ? 'text-psi-red' : '' }}">KATEGORI</a>
                    <a href="{{ url('/kegiatan') }}"
                        class="hover:text-psi-red transition {{ request()->is('kegiatan') ? 'text-psi-red' : '' }}">KEGIATAN</a>
                    <a href="{{ url('/kontak') }}"
                        class="hover:text-psi-red transition {{ request()->is('kontak') ? 'text-psi-red' : '' }}">KONTAK</a>
                    <form action="{{ url('/news') }}" method="GET" class="relative flex items-center group">
                        <input type="text" name="search" placeholder="Cari berita..." value="{{ request('search') }}" class="pl-4 pr-10 py-1.5 rounded-full border border-gray-200 text-sm focus:outline-none focus:border-psi-red transition-all w-32 focus:w-48 bg-gray-50 focus:bg-white" required>
                        <button type="submit" class="absolute bg-psi-red text-white rounded-full hover:bg-psi-dark transition flex items-center justify-center" style="right: 5px; top: 50%; transform: translateY(-50%); height: 26px; width: 26px;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="height: 14px; width: 14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </form>
                </div>

                <!-- Mobile Menu Button -->
                <div class="md:hidden flex items-center shrink-0 ml-4">
                    <button id="mobile-menu-button"
                        class="text-gray-700 hover:text-psi-red focus:outline-none p-2 bg-gray-50 rounded-lg border border-gray-100">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu"
            class="hidden md:hidden bg-white border-t border-gray-100 shadow-lg absolute w-full left-0">
            <div class="flex flex-col px-6 py-4 space-y-4 font-semibold text-sm pb-6">
                <a href="{{ url('/') }}"
                    class="hover:text-psi-red transition {{ request()->is('/') ? 'text-psi-red' : '' }}">BERANDA</a>
                <a href="{{ url('/about') }}"
                    class="hover:text-psi-red transition {{ request()->is('about') ? 'text-psi-red' : '' }}">TENTANG
                    KAMI</a>
                <a href="{{ url('/news') }}"
                    class="hover:text-psi-red transition {{ request()->is('news*') ? 'text-psi-red' : '' }}">KATEGORI</a>
                <a href="{{ url('/kegiatan') }}"
                    class="hover:text-psi-red transition {{ request()->is('kegiatan') ? 'text-psi-red' : '' }}">KEGIATAN</a>
                <a href="{{ url('/kontak') }}"
                    class="hover:text-psi-red transition {{ request()->is('kontak') ? 'text-psi-red' : '' }}">KONTAK</a>
                
                <form action="{{ url('/news') }}" method="GET" class="relative flex items-center mt-2">
                    <input type="text" name="search" placeholder="Cari berita..." value="{{ request('search') }}" class="w-full pl-4 pr-12 py-2 rounded-full border border-gray-200 text-sm focus:outline-none focus:border-psi-red bg-gray-50" required>
                    <button type="submit" class="absolute bg-psi-red text-white rounded-full hover:bg-psi-dark transition flex items-center justify-center" style="right: 6px; top: 50%; transform: translateY(-50%); height: 30px; width: 30px;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="height: 16px; width: 16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-psi-red text-white pt-12 pb-6 mt-12">
        <div class="container mx-auto px-4 max-w-6xl">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div class="md:col-span-2">
                    <div class="flex items-center mb-4">
                        @php
                            $footerLogo = asset('images/logo-psi.png');
                            if($global_pengaturan) {
                                if($global_pengaturan->logo_image) {
                                    $footerLogo = asset('storage/' . $global_pengaturan->logo_image);
                                } elseif($global_pengaturan->logo_url) {
                                    $footerLogo = $global_pengaturan->logo_url;
                                }
                            }
                        @endphp
                        <img src="{{ $footerLogo }}" alt="PSI Logo"
                            class="h-10 bg-white p-1 rounded mr-3"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/1200px-Partai_Solidaritas_Indonesia_logo.svg.png'">
                        <h3 class="font-bold text-lg leading-tight">{{ $global_pengaturan->site_name ?? 'Partai Solidaritas Indonesia' }}</h3>
                    </div>
                    <p class="text-sm text-red-100 mb-4 pr-8">PSI hadir untuk politik bersih, transparan, dan berpihak
                        kepada rakyat.</p>
                    <div class="flex space-x-3">
                        <a href="#" class="bg-white text-psi-red p-2 rounded-full hover:bg-gray-100"><svg
                                class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z" />
                            </svg></a>
                        <a href="#" class="bg-white text-psi-red p-2 rounded-full hover:bg-gray-100"><svg
                                class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg></a>
                    </div>
                </div>
                <div>
                    <h4 class="font-bold mb-4 uppercase text-sm">Menu</h4>
                    <ul class="space-y-2 text-sm text-red-100">
                        <li><a href="{{ url('/') }}" class="hover:text-white transition">• Beranda</a></li>
                        <li><a href="{{ url('/about') }}" class="hover:text-white transition">• Tentang Kami</a></li>
                        <li><a href="{{ url('/news') }}" class="hover:text-white transition">• Berita</a></li>
                        <li><a href="{{ url('/kegiatan') }}" class="hover:text-white transition">• Kegiatan</a></li>
                        <li><a href="{{ url('/kontak') }}" class="hover:text-white transition">• Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-bold mb-4 uppercase text-sm">Kontak</h4>
                    <ul class="space-y-3 text-sm text-red-100">
                        <li class="flex items-start">
                            <svg class="h-5 w-5 mr-2 mt-0.5 shrink-0" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>Jl. Basuki Rahmat No. 45<br>Palu, Sulawesi Tengah</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            +62 812-3456-7890
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            info@psisulteng.id
                        </li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-red-800 pt-6 mt-4 text-center text-xs text-red-200">
                &copy; {{ date('Y') }} {{ $global_pengaturan->site_name ?? 'DPW PSI Sulawesi Tengah' }}. All Rights Reserved.
            </div>
        </div>
    </footer>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100,
        });

        // Navbar scroll effect (Modern Floating Pill)
        window.addEventListener('scroll', () => {
            const navbar = document.getElementById('main-navbar');
            const container = document.getElementById('navbar-container');
            const logo = document.getElementById('navbar-logo');

            if (window.scrollY > 50) {
                // Curved floating navbar
                navbar.classList.add('shadow-lg', 'border', 'border-gray-100/50', 'rounded-b-3xl', 'md:rounded-full', 'md:top-4', 'md:max-w-5xl', 'mx-auto');
                navbar.classList.remove('top-0', 'shadow-sm');

                // Adjust inner padding
                container.classList.remove('py-4');
                container.classList.add('py-2', 'md:px-8');

                // Shrink logo slightly
                logo.classList.remove('h-16');
                logo.classList.add('h-12');
            } else {
                navbar.classList.remove('shadow-lg', 'border', 'border-gray-100/50', 'rounded-b-3xl', 'md:rounded-full', 'md:top-4', 'md:max-w-5xl', 'mx-auto');
                navbar.classList.add('top-0', 'shadow-sm');

                container.classList.remove('py-2', 'md:px-8');
                container.classList.add('py-4');

                logo.classList.remove('h-12');
                logo.classList.add('h-16');
            }
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#DA251D'
            });
        @endif
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: '{{ session('error') }}',
                confirmButtonColor: '#DA251D'
            });
        @endif

        // Mobile Menu Toggle
        const mobileMenuBtn = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');

        if (mobileMenuBtn && mobileMenu) {
            mobileMenuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }
    </script>
</body>

</html>