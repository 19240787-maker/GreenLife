@extends('layouts.admin')

@section('title', 'Galeri')
@section('page-title', 'Manajemen Galeri')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Kelola gambar galeri portofolio</p>
    <a href="{{ route('admin.galleries.create') }}" class="bg-nature-green text-white px-6 py-2 rounded-lg hover:bg-dark-green transition">
        <i class="fas fa-plus mr-2"></i> Tambah Item Galeri
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left">Judul</th>
                <th class="px-6 py-3 text-left">Layanan</th>
                <th class="px-6 py-3 text-left">Tipe</th>
                <th class="px-6 py-3 text-left">Unggulan</th>
                <th class="px-6 py-3 text-left">Urutan</th>
                <th class="px-6 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($galleries as $gallery)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold">{{ $gallery->title }}</td>
                    <td class="px-6 py-4">{{ $gallery->service->name ?? 'T/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            @if($gallery->type == 'office') bg-blue-100 text-blue-800
                            @elseif($gallery->type == 'residential') bg-green-100 text-green-800
                            @else bg-gray-100 text-gray-800
                            @endif">
                            {{ $gallery->type == 'office' ? 'Kantor' : ($gallery->type == 'residential' ? 'Residensial' : ucfirst($gallery->type)) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($gallery->is_featured)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">
                                <i class="fas fa-star"></i> Unggulan
                            </span>
                        @else
                            <span class="text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4">{{ $gallery->order }}</td>
                    <td class="px-6 py-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('admin.galleries.edit', $gallery) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.galleries.destroy', $gallery) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">Item galeri tidak ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $galleries->links() }}
</div>
@endsection