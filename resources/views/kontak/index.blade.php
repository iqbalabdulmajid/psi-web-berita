@extends('layouts.app')

@section('title', 'Kontak - PSI Sulawesi Tengah')

@section('content')
<!-- Page Header -->
<div class="relative bg-psi-dark text-white py-20">
    <!-- Background Image Overlay -->
    <div class="absolute inset-0 overflow-hidden">
        <img src="https://images.unsplash.com/photo-1596524430615-b46475ddff6e?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80" class="w-full h-full object-cover opacity-20 mix-blend-luminosity" alt="Background">
        <div class="absolute inset-0 bg-gradient-to-r from-psi-red to-psi-dark/90 mix-blend-multiply"></div>
    </div>
    <div class="container mx-auto px-4 max-w-6xl relative z-10">
        <h1 data-aos="fade-up" class="text-3xl md:text-5xl font-bold uppercase mb-4 tracking-tight">Hubungi Kami</h1>
        <p data-aos="fade-up" data-aos-delay="100" class="text-sm md:text-base text-red-100 font-medium">Beranda &gt; Kontak</p>
    </div>
</div>

<div class="container mx-auto px-4 max-w-6xl py-12 md:py-20">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-20">
        
        <!-- Informasi Kontak -->
        <div data-aos="fade-right">
            <h2 class="text-3xl font-bold uppercase mb-6 border-b-4 border-psi-red pb-2 inline-block">Informasi Kontak</h2>
            <p class="text-gray-600 mb-10 text-lg leading-relaxed">
                Punya pertanyaan, saran, atau ingin bergabung bersama kami di Partai Solidaritas Indonesia Sulawesi Tengah? Silakan hubungi kami melalui detail di bawah ini atau kunjungi kantor sekretariat kami.
            </p>

            <div class="space-y-8">
                <div class="flex items-start">
                    <div class="bg-red-50 text-psi-red p-4 rounded-full mr-6 shrink-0 shadow-sm border border-red-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-xl mb-1">Alamat Kantor</h4>
                        <p class="text-gray-600 leading-relaxed">Jl. Basuki Rahmat No. 45<br>Palu, Sulawesi Tengah 94111<br>Indonesia</p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="bg-red-50 text-psi-red p-4 rounded-full mr-6 shrink-0 shadow-sm border border-red-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-xl mb-1">Telepon / WhatsApp</h4>
                        <p class="text-gray-600 leading-relaxed">+62 812-3456-7890<br><span class="text-sm text-gray-400">Senin - Jumat, 09:00 - 17:00 WITA</span></p>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="bg-red-50 text-psi-red p-4 rounded-full mr-6 shrink-0 shadow-sm border border-red-100">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-gray-900 text-xl mb-1">Email</h4>
                        <p class="text-gray-600 leading-relaxed">info@psisulteng.id<br>humas@psisulteng.id</p>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="mt-12 pt-8 border-t border-gray-100">
                <h4 class="font-bold text-gray-900 text-lg mb-4">Media Sosial Resmi</h4>
                <div class="flex space-x-4">
                    <a href="#" class="bg-gray-100 text-gray-600 p-3 rounded-full hover:bg-psi-red hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                    </a>
                    <a href="#" class="bg-gray-100 text-gray-600 p-3 rounded-full hover:bg-psi-red hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/></svg>
                    </a>
                    <a href="#" class="bg-gray-100 text-gray-600 p-3 rounded-full hover:bg-psi-red hover:text-white transition shadow-sm">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        <!-- Form Kontak -->
        <div data-aos="fade-left">
            <div class="bg-white p-8 md:p-10 rounded-2xl shadow-xl border border-gray-100">
                <h3 class="text-2xl font-bold mb-2 text-gray-900">Kirim Pesan</h3>
                <p class="text-gray-500 mb-8">Kami akan segera merespons pesan Anda.</p>
                
                @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ url('/kontak') }}" method="POST">
                    @csrf
                    <div class="space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-psi-red">*</span></label>
                            <input type="text" name="name" value="{{ old('name') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-psi-red/50 focus:border-psi-red transition" placeholder="Masukkan nama Anda" required>
                        </div>
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-psi-red">*</span></label>
                                <input type="email" name="email" value="{{ old('email') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-psi-red/50 focus:border-psi-red transition" placeholder="email@anda.com" required>
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">No. WhatsApp</label>
                                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-psi-red/50 focus:border-psi-red transition" placeholder="0812...">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Subjek <span class="text-psi-red">*</span></label>
                            <select name="subject" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-psi-red/50 focus:border-psi-red transition text-gray-700 bg-white" required>
                                <option value="">Pilih Subjek...</option>
                                <option value="Pertanyaan Umum" {{ old('subject') == 'Pertanyaan Umum' ? 'selected' : '' }}>Pertanyaan Umum</option>
                                <option value="Pendaftaran Anggota" {{ old('subject') == 'Pendaftaran Anggota' ? 'selected' : '' }}>Pendaftaran Anggota</option>
                                <option value="Pengaduan Masyarakat" {{ old('subject') == 'Pengaduan Masyarakat' ? 'selected' : '' }}>Pengaduan Masyarakat</option>
                                <option value="Kerja Sama / Media" {{ old('subject') == 'Kerja Sama / Media' ? 'selected' : '' }}>Kerja Sama / Media</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Pesan <span class="text-psi-red">*</span></label>
                            <textarea rows="4" name="message" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:outline-none focus:ring-2 focus:ring-psi-red/50 focus:border-psi-red transition" placeholder="Tuliskan pesan Anda di sini..." required>{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-psi-red hover:bg-psi-dark text-white font-bold py-3.5 px-4 rounded-lg transition duration-300 shadow-md flex justify-center items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" /></svg>
                            Kirim Pesan Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>

<!-- Map Section (Full Width) -->
<div class="h-96 w-full bg-gray-200 relative mt-10">
    <!-- Embed Google Maps -->
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127641.87955519888!2d119.78918204689617!3d-0.8978502396386348!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2d8bede65a0b7cb3%3A0x6e09eb8ef92eb49!2sPalu%2C%20Kota%20Palu%2C%20Sulawesi%20Tengah!5e0!3m2!1sid!2sid!4v1714322400000!5m2!1sid!2sid" class="absolute inset-0 w-full h-full border-0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
</div>
@endsection
