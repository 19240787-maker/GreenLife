@extends('layouts.app')

@section('title', 'Katalog Tanaman - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Katalog Tanaman</h1>
        <p class="mt-2">Temukan tanaman terbaik untuk menghidupkan ruangan Anda</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h3 class="text-xl font-bold mb-4">Filter</h3>
                
                <form method="GET" action="{{ route('products.index') }}">
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Kategori</label>
                        <select name="category" class="w-full border rounded-lg px-3 py-2">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Tipe Tanaman</label>
                        <input type="text" name="plant_type" value="{{ request('plant_type') }}" 
                               class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: Indoor, Outdoor">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Ukuran</label>
                        <input type="text" name="size" value="{{ request('size') }}" 
                               class="w-full border rounded-lg px-3 py-2" placeholder="Contoh: Small,Medium,Large">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Rentang Harga</label>
                        <div class="flex space-x-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" 
                                   class="w-1/2 border rounded-lg px-3 py-2" placeholder="Min">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" 
                                   class="w-1/2 border rounded-lg px-3 py-2" placeholder="Max">
                        </div>
                    </div>
                    
                    <button type="submit" class="w-full bg-nature-green text-white py-2 rounded-lg hover:bg-dark-green transition">
                        Terapkan Filter
                    </button>
                    <a href="{{ route('products.index') }}" class="block text-center mt-2 text-gray-600 hover:text-nature-green">
                        Hapus Semua Filter
                    </a>
                </form>
            </div>
        </div>
        
        <div class="lg:col-span-3">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            @if($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center">
                                    <i class="fas fa-leaf text-5xl text-nature-green"></i>
                                    <p class="text-xs text-gray-400 mt-2">Gambar Tidak Tersedia</p>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <span class="text-xs text-nature-green font-semibold">{{ $product->category->name }}</span>
                            <h3 class="text-lg font-bold mt-1">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($product->description, 60) }}</p>
                            <div class="flex justify-between items-center mt-4">
                                <span class="text-xl font-bold text-dark-green">@rupiah($product->price)</span>
                                <a href="{{ route('products.show', $product->slug) }}" class="bg-nature-green text-white px-4 py-2 rounded-full text-sm hover:bg-dark-green transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500">Tanaman tidak ditemukan sesuai kriteria Anda.</p>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-8">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</div>
@endsection