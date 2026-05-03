<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - PSI Sulteng</title>
    <!-- Favicon -->
    @if($global_pengaturan && $global_pengaturan->site_icon)
        <link rel="icon" type="image/png" href="{{ asset('storage/' . $global_pengaturan->site_icon) }}">
    @endif
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { psi: { red: '#DA251D', dark: '#9B1B15' } } } }
        }
    </script>
    <style>
        /* Custom scrollbar untuk sidebar */
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
        }
        .sidebar-nav::-webkit-scrollbar-thumb:hover {
            background: rgba(218, 37, 29, 0.6);
        }
        /* Custom scrollbar untuk konten utama */
        .main-content::-webkit-scrollbar {
            width: 6px;
        }
        .main-content::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        .main-content::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .main-content::-webkit-scrollbar-thumb:hover {
            background: #DA251D;
        }
        /* Sembunyikan scrollbar default Firefox */
        .sidebar-nav {
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,0.15) transparent;
        }
        .main-content {
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
    </style>
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white flex flex-col">
        <div class="h-16 flex items-center justify-center border-b border-gray-800 bg-gray-950">
            <span class="text-lg font-bold tracking-wider uppercase text-psi-red">PSI <span class="text-white">Admin</span></span>
        </div>
        
        <nav class="sidebar-nav flex-1 overflow-y-auto py-4">
            <ul class="space-y-1">
                <li>
                    <a href="{{ url('/admin/dashboard') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/dashboard') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/berita') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/berita*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>
                        Manajemen Berita
                    </a>
                </li>
                <li>
                     <a href="{{ url('/admin/kegiatan') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/kegiatan*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                        Manajemen Kegiatan
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/pengumuman') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/pengumuman*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                        Manajemen Pengumuman
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/galeri') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/galeri*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        Manajemen Galeri
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/iklan') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/iklan*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>
                        Manajemen Iklan
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/kategori') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/kategori*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                        Manajemen Kategori
                    </a>
                </li>
                <li>
                    <a href="{{ url('/admin/pesan') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/pesan*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                        Pesan Masuk
                        @php $unreadCount = \App\Models\Pesan::where('is_read', false)->count(); @endphp
                        @if($unreadCount > 0)
                        <span class="ml-auto bg-psi-red text-white text-xs font-bold px-2 py-0.5 rounded-full {{ request()->is('admin/pesan*') ? 'bg-white text-psi-red' : '' }}">{{ $unreadCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="pt-4 mt-2 border-t border-gray-800">
                    <a href="{{ url('/admin/pengaturan') }}" class="flex items-center px-6 py-3 {{ request()->is('admin/pengaturan*') ? 'bg-psi-red text-white' : 'text-gray-400 hover:bg-gray-800 hover:text-white transition' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        Pengaturan Website
                    </a>
                </li>
            </ul>
        </nav>
        
        <div class="p-4 border-t border-gray-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-gray-400 hover:text-white hover:bg-gray-800 rounded transition">
                    <svg class="w-5 h-5 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-screen overflow-hidden">
        <!-- Topbar -->
        <header class="h-16 bg-white shadow-sm flex items-center justify-between px-6 z-10">
            <h2 class="text-xl font-semibold text-gray-800">@yield('header')</h2>
            <div class="flex items-center">
                <span class="text-sm text-gray-600 mr-2">Admin PSI Sulteng</span>
                <img src="https://ui-avatars.com/api/?name=Admin+PSI&background=DA251D&color=fff" alt="Avatar" class="h-8 w-8 rounded-full">
            </div>
        </header>

        <!-- Content Area -->
        <div class="main-content flex-1 overflow-y-auto p-6">
            @yield('content')
        </div>
    </main>

    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                confirmButtonColor: '#DA251D',
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000
            });
        @endif
    </script>
</body>
</html>
