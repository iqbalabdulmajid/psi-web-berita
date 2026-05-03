@extends('layouts.admin')

@section('title', 'Manajemen Kategori')
@section('header', 'Manajemen Kategori')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <div>
        <h3 class="text-lg font-semibold text-gray-800">Daftar Kategori</h3>
        <p class="text-sm text-gray-500">Kelola semua artikel kategori yang tampil di website</p>
    </div>
    <a href="{{ url('/admin/kategori/create') }}" class="bg-psi-red hover:bg-psi-dark text-white font-semibold py-2 px-4 rounded shadow transition flex items-center">
        <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
        Tambah Kategori
    </a>
</div>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="py-3 px-6 text-xs font-semibold text-gray-600 uppercase tracking-wider w-12 text-center">No</th>
                    <th class="py-3 px-6 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center w-24">Ikon</th>
                    <th class="py-3 px-6 text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama Kategori</th>
                    <th class="py-3 px-6 text-xs font-semibold text-gray-600 uppercase tracking-wider text-center w-32">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-sm">
                @forelse($kategoris as $index => $kategori)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-3 px-6 text-center text-gray-500">{{ $index + 1 }}</td>
                    <td class="py-3 px-6 text-center text-psi-red flex justify-center">
                        @if($kategori->image_icon)
                            <img src="{{ asset('storage/' . $kategori->image_icon) }}" class="w-8 h-8 object-cover rounded shadow-sm">
                        @else
                            {!! $kategori->icon !!}
                        @endif
                    </td>
                    <td class="py-3 px-6">
                        <div class="font-medium text-gray-800">{{ $kategori->title }}</div>
                    </td>
                    <td class="py-3 px-6 text-center flex justify-center space-x-2">
                        <a href="{{ url('/admin/kategori/'.$kategori->id.'/edit') }}" class="text-blue-500 hover:text-blue-700 bg-blue-50 hover:bg-blue-100 p-2 rounded transition" title="Edit">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                        </a>
                        <form action="{{ url('/admin/kategori/'.$kategori->id) }}" method="POST" class="inline" onsubmit="return confirmDelete(event)">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 bg-red-50 hover:bg-red-100 p-2 rounded transition" title="Hapus">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 text-center text-gray-500">Belum ada data kategori</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between items-center text-sm text-gray-500">
        Menampilkan total {{ $kategoris->count() }} data
    </div>
</div>

<script>
    function confirmDelete(e) {
        e.preventDefault();
        const form = e.target;
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#DA251D',
            cancelButtonColor: '#6B7280',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        })
    }
</script>
@endsection
