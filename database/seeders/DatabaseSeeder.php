<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Kategori;
use App\Models\Pengaturan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin PSI',
            'email' => 'admin@psi.id',
            'password' => Hash::make('password'),
        ]);

        // Default Categories
        Kategori::create(['title' => 'Berita Utama', 'icon' => '<svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" /></svg>']);
        Kategori::create(['title' => 'Kegiatan', 'icon' => '<svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>']);
        Kategori::create(['title' => 'Pengumuman', 'icon' => '<svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" /></svg>']);
        Kategori::create(['title' => 'Galeri', 'icon' => '<svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>']);

        // Default Settings
        Pengaturan::create([
            'site_name' => 'PSI Sulawesi Tengah',
            'logo_url' => 'https://upload.wikimedia.org/wikipedia/commons/thumb/1/12/Partai_Solidaritas_Indonesia_logo.svg/120px-Partai_Solidaritas_Indonesia_logo.svg.png',
            'site_description' => 'Partai Solidaritas Indonesia (PSI) Sulawesi Tengah hadir untuk membawa semangat baru dalam dunia politik yang transparan, toleran, dan progresif.',
            'about_profile' => '<p>DPW Partai Solidaritas Indonesia (PSI) Sulawesi Tengah didirikan dengan semangat untuk merangkul generasi muda dan elemen masyarakat yang menginginkan perubahan politik yang bersih dan berintegritas.</p>',
            'about_vision' => 'Menjadi partai politik progresif yang membawa nilai solidaritas dan keberagaman di Sulawesi Tengah.',
            'about_mission' => "1. Memperjuangkan keadilan sosial.\n2. Menghapus intoleransi.\n3. Mewujudkan pemerintahan yang transparan.",
            'socmed_facebook' => 'https://facebook.com/psisulteng',
            'socmed_instagram' => 'https://instagram.com/psi.sulteng',
            'socmed_twitter' => 'https://x.com/psi_id',
            'socmed_youtube' => '',
        ]);

        // Iklan
        $iklan = \App\Models\Iklan::create([
            'name' => 'Sponsor Toko Pembangunan',
            'link' => 'https://tokobangun.com',
            'image' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?w=600&h=400&fit=crop',
            'status' => 'Aktif'
        ]);

        // Berita
        \App\Models\Berita::create([
            'title' => 'DPW PSI Sulteng Perkuat Konsolidasi Menuju Partai Modern dan Terbuka',
            'content' => '<p>DPW PSI Sulawesi Tengah terus melakukan konsolidasi internal untuk memperkuat struktur organisasi dan memperluas gerakan politik yang progresif dan berpihak pada rakyat. Kegiatan ini dihadiri oleh berbagai tokoh penting.</p>',
            'image' => 'https://images.unsplash.com/photo-1540910419892-4a36d2c3266c?w=1920&q=80',
            'kategori_id' => 1,
            'iklan_id' => $iklan->id
        ]);

        \App\Models\Berita::create([
            'title' => 'Pengurus PSI Sulteng Bahas Program Kerja Tahun 2026',
            'content' => '<p>Dalam rapat tahunan, pengurus PSI Sulteng merumuskan berbagai program kerja strategis yang berfokus pada pendidikan politik, pemberdayaan pemuda, dan transparansi anggaran daerah.</p>',
            'image' => 'https://images.unsplash.com/photo-1522071820081-009f0129c71c?w=600&q=80',
            'kategori_id' => 1,
            'iklan_id' => null
        ]);

        \App\Models\Berita::create([
            'title' => 'PSI Sulteng Siap Dukung Anak Muda dalam Dunia Politik',
            'content' => '<p>Melihat tingginya antusiasme generasi muda, PSI Sulteng membuka pintu seluas-luasnya bagi para milenial dan Gen Z untuk terjun langsung ke dunia politik membawa gagasan-gagasan segar.</p>',
            'image' => 'https://images.unsplash.com/photo-1517048676732-d65bc937f952?w=600&q=80',
            'kategori_id' => 1,
            'iklan_id' => null
        ]);

        // Kegiatan
        \App\Models\Kegiatan::create([
            'title' => 'Kopi Darat Wilayah (Kopdarwil) PSI se-Sulteng',
            'content' => '<p>Pertemuan rutin pengurus wilayah untuk sinkronisasi program kerja tahun 2026.</p>',
            'image' => 'https://images.unsplash.com/photo-1511556532299-8f662fc26c06?w=600&q=80',
            'kategori_id' => 2,
        ]);

        // Pengumuman
        \App\Models\Pengumuman::create([
            'title' => 'Pendaftaran Calon Legislatif PSI Sulteng 2029',
            'content' => '<p>Dibuka pendaftaran caleg PSI untuk DPRD Provinsi dan Kabupaten/Kota se-Sulawesi Tengah. Terbuka untuk umum tanpa mahar politik.</p>',
            'kategori_id' => 3,
        ]);

        // Galeri
        \App\Models\Galeri::create([
            'title' => 'Kegiatan Sosial Pembagian Sembako',
            'image' => 'https://images.unsplash.com/photo-1593113588432-84a86b51c883?w=600&q=80',
            'kategori_id' => 4,
        ]);
        
        \App\Models\Galeri::create([
            'title' => 'Pelatihan Jurnalistik Kader PSI',
            'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=600&q=80',
            'kategori_id' => 4,
        ]);
    }
}
