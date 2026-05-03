@extends('layouts.admin')

@section('title', 'Pesan Masuk')
@section('header', 'Pesan Masuk')

@section('content')
<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <div class="p-6 border-b border-gray-100 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">Daftar Pesan Masuk</h2>
            <p class="text-sm text-gray-500">Pesan yang dikirim melalui form kontak website.</p>
        </div>
        @php $unread = $pesans->where('is_read', false)->count(); @endphp
        @if($unread > 0)
        <span class="bg-psi-red text-white text-xs font-bold px-3 py-1 rounded-full">{{ $unread }} belum dibaca</span>
        @endif
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3">Nama</th>
                    <th class="px-6 py-3">Email</th>
                    <th class="px-6 py-3">Subjek</th>
                    <th class="px-6 py-3">Tanggal</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($pesans as $pesan)
                <tr class="{{ !$pesan->is_read ? 'bg-red-50/40 font-semibold' : '' }} hover:bg-gray-50 transition">
                    <td class="px-6 py-4">{{ $pesan->name }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $pesan->email }}</td>
                    <td class="px-6 py-4">{{ $pesan->subject }}</td>
                    <td class="px-6 py-4 text-gray-500 text-xs">{{ $pesan->created_at->format('d M Y, H:i') }}</td>
                    <td class="px-6 py-4">
                        @if($pesan->is_read)
                            <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded-full">Dibaca</span>
                        @else
                            <span class="bg-red-100 text-psi-red text-xs px-2 py-1 rounded-full font-bold">Baru</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center flex justify-center gap-2">
                        <a href="{{ url('/admin/pesan/'.$pesan->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white text-xs px-3 py-1.5 rounded transition">Lihat</a>
                        <form action="{{ url('/admin/pesan/'.$pesan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pesan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-gray-200 hover:bg-red-500 hover:text-white text-gray-700 text-xs px-3 py-1.5 rounded transition">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                        <svg class="w-10 h-10 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Belum ada pesan masuk.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pesans->hasPages())
    <div class="px-6 py-4 border-t border-gray-100">
        {{ $pesans->links() }}
    </div>
    @endif
</div>
@endsection
