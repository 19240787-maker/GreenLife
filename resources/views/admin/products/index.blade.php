@extends('layouts.admin')

@section('title', 'Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Kelola daftar produk tanaman Anda</p>
    <a href="{{ route('admin.products.create') }}"
       class="bg-nature-green text-white px-5 py-2 rounded-lg hover:bg-dark-green transition flex items-center gap-2">
        <i class="fas fa-plus"></i> Tambah Produk
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Gambar</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kode</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kategori</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Harga</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Stok</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($products as $product)
                <tr class="hover:bg-gray-50 transition">
                    {{-- Gambar --}}
                    <td class="px-4 py-3">
                        <div class="w-14 h-14 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                            @if($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-leaf text-nature-green text-xl"></i>
                            @endif
                        </div>
                    </td>

                    {{-- Kode Produk --}}
                    <td class="px-4 py-3">
                        <span class="font-mono text-xs font-semibold text-nature-green bg-green-50 px-2 py-1 rounded">
                            {{ $product->product_code ?? '#' . $product->id }}
                        </span>
                    </td>

                    {{-- Nama & Slug --}}
                    <td class="px-4 py-3">
                        <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                        <p class="text-xs text-gray-400">{{ $product->slug }}</p>
                    </td>

                    {{-- Kategori --}}
                    <td class="px-4 py-3 text-sm text-gray-600">
                        {{ $product->category->name }}
                    </td>

                    {{-- Harga --}}
                    <td class="px-4 py-3 font-semibold text-gray-800">
                        @rupiah($product->price)
                    </td>

                    {{-- Stok --}}
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                            {{ $product->stock }}
                        </span>
                    </td>

                    {{-- Status --}}
                    <td class="px-4 py-3">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500' }}">
                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>

                    {{-- Aksi --}}
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.products.edit', $product) }}"
                               class="text-blue-500 hover:text-blue-700 p-1.5 hover:bg-blue-50 rounded transition"
                               title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                  class="inline" onsubmit="return confirm('Hapus produk {{ addslashes($product->name) }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="text-red-500 hover:text-red-700 p-1.5 hover:bg-red-50 rounded transition"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center text-gray-400">
                        <i class="fas fa-box-open text-4xl mb-3 block"></i>
                        Produk tidak ditemukan
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>
@endsection
