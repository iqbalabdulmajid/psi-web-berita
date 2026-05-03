@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('header', 'Detail Pesan')

@section('content')
<div class="max-w-3xl">
    <a href="{{ url('/admin/pesan') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-psi-red mb-6 transition">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Daftar Pesan
    </a>

    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="bg-psi-red px-6 py-4">
            <h2 class="text-white font-bold text-lg">{{ $pesan->subject }}</h2>
            <p class="text-red-200 text-sm">{{ $pesan->created_at->format('d F Y, H:i') }} WITA</p>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Nama Pengirim</p>
                    <p class="text-gray-800 font-semibold">{{ $pesan->name }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Email</p>
                    <a href="mailto:{{ $pesan->email }}" class="text-blue-600 hover:underline">{{ $pesan->email }}</a>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">No. WhatsApp</p>
                    <p class="text-gray-800">{{ $pesan->whatsapp ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-1">Subjek</p>
                    <p class="text-gray-800">{{ $pesan->subject }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Isi Pesan</p>
                <div class="bg-gray-50 border border-gray-100 rounded-lg p-4 text-gray-700 leading-relaxed whitespace-pre-line">{{ $pesan->message }}</div>
            </div>
        </div>

        <div class="px-6 pb-6 flex gap-3">
            @if($pesan->whatsapp)
            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $pesan->whatsapp) }}" target="_blank"
               class="bg-green-500 hover:bg-green-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition flex items-center">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.888-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                Balas via WhatsApp
            </a>
            @endif
            <a href="mailto:{{ $pesan->email }}"
               class="bg-blue-500 hover:bg-blue-600 text-white text-sm font-semibold px-4 py-2 rounded-lg transition flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                Balas via Email
            </a>
            <form action="{{ url('/admin/pesan/'.$pesan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')" class="ml-auto">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-gray-100 hover:bg-red-500 hover:text-white text-gray-600 text-sm font-semibold px-4 py-2 rounded-lg transition">
                    Hapus Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
