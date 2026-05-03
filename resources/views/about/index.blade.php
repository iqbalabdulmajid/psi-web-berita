@extends('layouts.app')

@section('title', 'Tentang Kami - PSI Sulawesi Tengah')

@section('content')
    <!-- Page Header -->
    <div class="relative bg-psi-dark text-white py-20">
        <!-- Background Image Overlay -->
        <div class="absolute inset-0 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80"
                class="w-full h-full object-cover opacity-20 mix-blend-luminosity" alt="Background">
            <div class="absolute inset-0 bg-gradient-to-r from-psi-red to-psi-dark/90 mix-blend-multiply"></div>
        </div>
        <div class="container mx-auto px-4 max-w-6xl relative z-10">
            <h1 data-aos="fade-up" class="text-3xl md:text-5xl font-bold uppercase mb-4 tracking-tight">Tentang Kami</h1>
            <p data-aos="fade-up" data-aos-delay="100" class="text-sm md:text-base text-red-100 font-medium">Beranda &gt;
                Tentang Kami</p>
        </div>
    </div>

    <div class="container mx-auto px-4 max-w-6xl py-12 md:py-20">
        <!-- About Section -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-16 items-start">

            <!-- Kiri: Teks & Visi Misi -->
            <div class="md:col-span-2" data-aos="fade-right">
                <h2 class="text-2xl md:text-3xl font-bold mb-6 border-b-4 border-psi-red pb-2 inline-block">Tentang PSI
                    Sulawesi Tengah</h2>
                <div class="text-gray-700 leading-relaxed text-lg mb-12 space-y-4">
                    {!! $pengaturan->about_profile ?? '<p>Partai Solidaritas Indonesia (PSI) Sulawesi Tengah berkomitmen mendorong politik yang bersih, transparan, dan partisipatif.</p>' !!}
                </div>

                <!-- Visi & Misi -->
                <div class="space-y-10">
                    <!-- Visi -->
                    <div class="flex flex-col sm:flex-row items-start" data-aos="fade-up">
                        <div
                            class="bg-red-50 text-psi-red p-4 rounded-full mb-4 sm:mb-0 sm:mr-6 shrink-0 border border-red-100 shadow-sm">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </div>
                        <div>
                            <h3
                                class="text-xl font-bold mb-3 uppercase text-gray-900 border-b-2 border-gray-100 pb-2 inline-block">
                                Visi</h3>
                            <p class="text-gray-700 leading-relaxed">{{ $pengaturan->about_vision ?? 'Menjadi partai politik yang modern, terbuka, dan progresif.' }}</p>
                        </div>
                    </div>

                    <!-- Misi -->
                    <div class="flex flex-col sm:flex-row items-start" data-aos="fade-up" data-aos-delay="100">
                        <div
                            class="bg-red-50 text-psi-red p-4 rounded-full mb-4 sm:mb-0 sm:mr-6 shrink-0 border border-red-100 shadow-sm">
                            <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <div>
                            <h3
                                class="text-xl font-bold mb-3 uppercase text-gray-900 border-b-2 border-gray-100 pb-2 inline-block">
                                Misi</h3>
                            <div class="text-gray-700 space-y-2 leading-relaxed whitespace-pre-line">
                                {{ $pengaturan->about_mission ?? '- Mendorong politik bersih dan transparan.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Logo Box -->
            <div class="md:col-span-1" data-aos="fade-left">
                <div
                    class="bg-white border border-gray-200 p-8 rounded-xl shadow-lg text-center flex flex-col justify-center items-center sticky top-32 transition-transform hover:-translate-y-1 duration-300">
                    <img src="{{ asset('images/logo-psi2.png') }}" alt="PSI Logo" class="h-32 mx-auto mb-6 object-contain"
                        onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/1200px-Partai_Solidaritas_Indonesia_logo.svg.png'">
                    <h3 class="font-bold text-xl uppercase leading-tight text-gray-900">PSI<br><span
                            class="text-sm font-medium text-gray-500 mt-2 block tracking-wider">Partai 16<br>DPW PSI
                            SULTENG</span></h3>
                </div>
            </div>

        </div>

        <!-- Struktur Pengurus -->
        <div class="mt-20 pt-16 border-t border-gray-100">
            <div class="text-center mb-16" data-aos="fade-up">
                <h2 class="text-3xl font-bold uppercase mb-2 border-b-4 border-psi-red pb-2 inline-block">Dewan Pimpinan
                    Wilayah</h2>
                <p class="text-gray-500 mt-4">Struktur Pengurus Utama PSI Sulawesi Tengah Periode 2026-2031</p>
            </div>

            <div class="space-y-20 max-w-5xl mx-auto">
                <!-- 1. Ketua (Kiri Foto, Kanan Teks) -->
                <div class="flex flex-col md:flex-row items-center gap-10" data-aos="fade-up">
                    <div class="w-full md:w-1/2">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl group">
                            <img src="{{ asset('images/ketua.png') }}" alt="DR Agus Lamakarate"
                                class="w-full h-[400px] object-cover transition duration-700 group-hover:scale-105"
                                onerror="this.src='https://images.unsplash.com/photo-1556157382-97eda2d62296?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            <div
                                class="absolute inset-0 bg-psi-red opacity-0 group-hover:opacity-20 transition duration-500">
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <span
                            class="text-psi-red text-sm font-bold px-4 py-1.5 bg-red-50 rounded-full uppercase tracking-wider mb-4 inline-block border border-red-100">Ketua
                            DPW</span>
                        <h3 class="font-bold text-3xl md:text-4xl text-gray-900 mb-4 leading-tight">Dr. H. MOHAMAD AGUS
                            RAHMAT LAMAKARATE, SP,MES</h3>
                        <div class="border-l-4 border-psi-red pl-5">
                            <p class="text-gray-600 leading-relaxed text-lg italic">
                                "Berkomitmen membangun PSI Sulawesi Tengah yang modern, transparan, dan selalu hadir untuk
                                masyarakat. Politik adalah jalan pengabdian yang mulia."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 2. Sekretaris (Kiri Teks, Kanan Foto) -->
                <div class="flex flex-col md:flex-row-reverse items-center gap-10" data-aos="fade-up">
                    <div class="w-full md:w-1/2">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl group">
                            <img src="{{ asset('images/bendahara.jpeg') }}" alt="Husin Alwi, ST., AIFO. P."
                                class="w-full h-[400px] object-cover transition duration-700 group-hover:scale-105"
                                onerror="this.src='https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            <div
                                class="absolute inset-0 bg-gray-800 opacity-0 group-hover:opacity-20 transition duration-500">
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2 md:text-right">
                        <span
                            class="text-gray-800 text-sm font-bold px-4 py-1.5 bg-gray-100 rounded-full uppercase tracking-wider mb-4 inline-block border border-gray-200">Sekretaris</span>
                        <h3 class="font-bold text-3xl md:text-4xl text-gray-900 mb-1">Husin Alwi, ST.</h3>
                        <div class="border-l-4 md:border-l-0 md:border-r-4 border-gray-300 pl-5 md:pl-0 md:pr-5">
                            <p class="text-gray-600 leading-relaxed text-lg italic">
                                "Menjaga roda organisasi berjalan dengan profesionalisme tinggi dan menjunjung teguh
                                nilai-nilai kebhinekaan serta solidaritas partai."
                            </p>
                        </div>
                    </div>
                </div>

                <!-- 3. Bendahara (Kiri Foto, Kanan Teks) -->
                <div class="flex flex-col md:flex-row items-center gap-10" data-aos="fade-up">
                    <div class="w-full md:w-1/2">
                        <div class="relative rounded-2xl overflow-hidden shadow-xl group">
                            <img src="{{ asset('images/wakil.png') }}" alt="Farid Podungge"
                                class="w-full h-[400px] object-cover transition duration-700 group-hover:scale-105"
                                onerror="this.src='https://images.unsplash.com/photo-1560250097-0b93528c311a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            <div
                                class="absolute inset-0 bg-gray-800 opacity-0 group-hover:opacity-20 transition duration-500">
                            </div>
                        </div>
                    </div>
                    <div class="w-full md:w-1/2">
                        <span
                            class="text-gray-800 text-sm font-bold px-4 py-1.5 bg-gray-100 rounded-full uppercase tracking-wider mb-4 inline-block border border-gray-200">Bendahara
                            Umum</span>
                        <h3 class="font-bold text-3xl md:text-4xl text-gray-900 mb-4 leading-tight">Farid Podungge</h3>
                        <div class="border-l-4 border-gray-300 pl-5">
                            <p class="text-gray-600 leading-relaxed text-lg italic">
                                "Transparansi dan akuntabilitas adalah kunci utama dalam mengelola amanah perjuangan bersama
                                menuju kesejahteraan."
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gallery -->
        <div class="mt-20 pt-16 border-t border-gray-100" data-aos="fade-up">
            <h2 class="text-2xl font-bold mb-8 border-b-4 border-psi-red pb-2 inline-block">Galeri Kegiatan</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                <div class="overflow-hidden rounded-lg shadow-sm group cursor-pointer relative">
                    <div
                        class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition duration-300 z-10 pointer-events-none">
                    </div>
                    <img src="https://images.unsplash.com/photo-1555848962-6e79363ec58f?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Gallery 1"
                        class="w-full h-40 md:h-48 object-cover transform group-hover:scale-110 transition duration-700">
                </div>
                <div class="overflow-hidden rounded-lg shadow-sm group cursor-pointer relative">
                    <div
                        class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition duration-300 z-10 pointer-events-none">
                    </div>
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Gallery 2"
                        class="w-full h-40 md:h-48 object-cover transform group-hover:scale-110 transition duration-700">
                </div>
                <div class="overflow-hidden rounded-lg shadow-sm group cursor-pointer relative">
                    <div
                        class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition duration-300 z-10 pointer-events-none">
                    </div>
                    <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Gallery 3"
                        class="w-full h-40 md:h-48 object-cover transform group-hover:scale-110 transition duration-700">
                </div>
                <div class="overflow-hidden rounded-lg shadow-sm group cursor-pointer relative">
                    <div
                        class="absolute inset-0 bg-black/20 group-hover:bg-transparent transition duration-300 z-10 pointer-events-none">
                    </div>
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80"
                        alt="Gallery 4"
                        class="w-full h-40 md:h-48 object-cover transform group-hover:scale-110 transition duration-700">
                </div>
            </div>
        </div>
    </div>
@endsection