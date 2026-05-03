@extends('layouts.admin')

@section('title', 'Edit Berita')
@section('header', 'Edit Berita')

@section('content')
<div class="mb-6">
    <a href="{{ url('/admin/berita') }}" class="text-gray-500 hover:text-psi-red transition flex items-center inline-block">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
        Kembali ke Daftar
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden p-6 max-w-4xl">
    <form action="{{ url('/admin/berita/'.$berita->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="md:col-span-2 space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Berita</label>
                    <input type="text" name="title" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $berita->title }}" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Konten Berita</label>
                    <textarea name="content" rows="12" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none font-mono text-sm" required>{{ $berita->content }}</textarea>
                </div>
            </div>
            
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
                    <select name="kategori_id" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ $berita->kategori_id == $kategori->id ? 'selected' : '' }}>{{ $kategori->title }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Template Layout</label>
                    <div class="flex space-x-2">
                        <select name="template_layout" id="template_layout" class="flex-1 px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">
                            <option value="1" {{ $berita->template_layout == 1 ? 'selected' : '' }}>Layout 1 (Standar)</option>
                            <option value="2" {{ $berita->template_layout == 2 ? 'selected' : '' }}>Layout 2 (Gambar Lebar)</option>
                            <option value="3" {{ $berita->template_layout == 3 ? 'selected' : '' }}>Layout 3 (Gambar Kiri)</option>
                        </select>
                        <button type="button" onclick="previewLayout()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded transition" title="Pratinjau Layout">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sematkan Iklan (Opsional)</label>
                    <select name="iklan_id" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none">
                        <option value="">-- Tidak Ada Iklan --</option>
                        @foreach($iklans as $iklan)
                            <option value="{{ $iklan->id }}" {{ $berita->iklan_id == $iklan->id ? 'selected' : '' }}>{{ $iklan->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Thumbnail / Gambar Utama</label>
                    <input type="url" name="image" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $berita->image }}" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Isi 1 (Opsional)</label>
                    <input type="url" name="image_content_1" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $berita->image_content_1 }}">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Isi 2 (Opsional)</label>
                    <input type="url" name="image_content_2" class="w-full px-4 py-2 border rounded focus:ring-psi-red focus:border-psi-red outline-none" value="{{ $berita->image_content_2 }}">
                </div>
                
                <div class="pt-4">
                    <button type="submit" class="w-full bg-psi-red text-white py-2 px-4 rounded hover:bg-psi-dark transition font-semibold flex justify-center items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" /></svg>
                        Update Berita
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Modal Pratinjau Layout -->
<div id="previewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl w-11/12 md:w-3/4 lg:w-2/3 max-h-[90vh] overflow-y-auto relative">
        <div class="p-4 border-b border-gray-200 flex justify-between items-center sticky top-0 bg-white z-10">
            <h3 class="text-lg font-bold text-gray-800">Pratinjau Template: <span id="previewTitle">Layout 1</span></h3>
            <button type="button" onclick="closePreview()" class="text-gray-500 hover:text-red-500">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>
        <div class="p-6 bg-gray-100" id="previewContainer">
            <!-- Layout Content Goes Here via JS -->
        </div>
    </div>
</div>

<script>
    function previewLayout() {
        const layoutId = document.getElementById('template_layout').value;
        const container = document.getElementById('previewContainer');
        const title = document.getElementById('previewTitle');
        const modal = document.getElementById('previewModal');
        
        let content = '';
        
        if (layoutId === '1') {
            title.innerText = 'Layout 1 (Standar)';
            content = `
                <div class="bg-white p-6 shadow-sm rounded">
                    <h1 class="text-2xl font-bold mb-4">Judul Berita Lorem Ipsum</h1>
                    <div class="flex mb-4">
                        <div class="w-full h-64 bg-gray-300 text-gray-600 flex items-center justify-center font-bold text-xl rounded shadow-inner">[ GAMBAR UTAMA / THUMBNAIL ]</div>
                    </div>
                    <div class="text-gray-700 leading-relaxed space-y-4">
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                        <div class="bg-yellow-100 h-32 flex items-center justify-center text-yellow-700 font-bold border border-dashed border-yellow-400 my-4">[ POSISI IKLAN DISINI ]</div>
                        <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                        <div class="grid grid-cols-2 gap-4 mt-4">
                            <div class="bg-gray-200 h-40 text-gray-500 flex items-center justify-center font-bold rounded shadow-inner">[ GAMBAR ISI 1 ]</div>
                            <div class="bg-gray-200 h-40 text-gray-500 flex items-center justify-center font-bold rounded shadow-inner">[ GAMBAR ISI 2 ]</div>
                        </div>
                    </div>
                </div>
            `;
        } else if (layoutId === '2') {
            title.innerText = 'Layout 2 (Gambar Lebar / Full Header)';
            content = `
                <div class="bg-white shadow-sm rounded overflow-hidden">
                    <div class="w-full h-80 bg-gray-300 text-gray-600 flex items-center justify-center font-bold text-2xl shadow-inner">[ GAMBAR UTAMA / THUMBNAIL LEBAR ]</div>
                    <div class="p-8">
                        <h1 class="text-3xl font-bold mb-6 text-center">Judul Berita Lorem Ipsum</h1>
                        <div class="text-gray-700 leading-relaxed space-y-4 max-w-3xl mx-auto text-lg">
                            <p class="font-semibold text-xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                            <p>Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                            <div class="bg-yellow-100 h-32 flex items-center justify-center text-yellow-700 font-bold border border-dashed border-yellow-400 my-6">[ POSISI IKLAN DISINI ]</div>
                            <div class="bg-gray-200 h-64 text-gray-500 flex items-center justify-center font-bold rounded my-4 shadow-inner text-xl">[ GAMBAR ISI 1 ]</div>
                            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                            <div class="bg-gray-200 h-64 text-gray-500 flex items-center justify-center font-bold rounded my-4 shadow-inner text-xl">[ GAMBAR ISI 2 ]</div>
                        </div>
                    </div>
                </div>
            `;
        } else if (layoutId === '3') {
            title.innerText = 'Layout 3 (Gambar Kiri / Majalah)';
            content = `
                <div class="bg-white p-6 shadow-sm rounded">
                    <h1 class="text-3xl font-bold mb-6 border-b pb-4 border-psi-red inline-block">Judul Berita Lorem Ipsum</h1>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="md:w-1/3">
                            <div class="w-full h-96 bg-gray-300 text-gray-600 flex items-center justify-center font-bold text-xl rounded shadow-inner text-center px-4">[ GAMBAR UTAMA / THUMBNAIL VERTIKAL ]</div>
                            <div class="bg-yellow-100 h-64 mt-6 flex items-center justify-center text-yellow-700 font-bold border border-dashed border-yellow-400">[ POSISI IKLAN DISINI ]</div>
                        </div>
                        <div class="md:w-2/3 text-gray-700 leading-relaxed space-y-4 text-justify">
                            <p><span class="text-4xl float-left mr-2 font-bold text-psi-red">L</span>orem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                            <p>Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                            <div class="bg-gray-200 h-48 text-gray-500 flex items-center justify-center font-bold rounded my-4 shadow-inner text-xl">[ GAMBAR ISI 1 ]</div>
                            <p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum. Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>
                            <div class="bg-gray-200 h-48 text-gray-500 flex items-center justify-center font-bold rounded my-4 shadow-inner text-xl">[ GAMBAR ISI 2 ]</div>
                        </div>
                    </div>
                </div>
            `;
        }
        
        container.innerHTML = content;
        modal.classList.remove('hidden');
    }
    
    function closePreview() {
        document.getElementById('previewModal').classList.add('hidden');
    }
</script>
@endsection
