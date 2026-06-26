@extends('layouts.app')

@section('title', $product->name . ' - GreenLife')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div>
            <div class="bg-white rounded-2xl shadow-lg p-8 mb-4">
                <div class="h-96 bg-gray-100 rounded-xl flex items-center justify-center">
                    @if($product->images->count() > 0)
                        <img src="{{ asset('storage/' . $product->images->first()->image_path) }}" 
                             alt="{{ $product->name }}" class="max-h-full max-w-full object-contain">
                    @else
                        <div class="text-center">
                            <i class="fas fa-leaf text-9xl text-nature-green"></i>
                            <p class="mt-4 text-gray-400">Gambar tidak tersedia</p>
                        </div>
                    @endif
                </div>
            </div>
            
            @if($product->images->count() > 1)
                <div class="grid grid-cols-4 gap-4">
                    @foreach($product->images as $image)
                        <div class="bg-white rounded-xl shadow p-2 cursor-pointer hover:shadow-lg transition">
                            <img src="{{ asset('storage/' . $image->image_path) }}" alt="{{ $product->name }}" class="w-full h-20 object-cover rounded">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        
        <div>
            <span class="text-nature-green font-semibold">{{ $product->category->name }}</span>
            <h1 class="text-4xl font-bold text-dark-green mt-2 mb-4">{{ $product->name }}</h1>
            
            <div class="flex items-center space-x-4 mb-6">
                <span class="text-4xl font-bold text-nature-green">@rupiah($product->price)</span>
                @if($product->stock > 0)
                    <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm">Stok Tersedia ({{ $product->stock }})</span>
                @else
                    <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm">Stok Habis</span>
                @endif
            </div>
            
            <div class="bg-gray-50 rounded-xl p-6 mb-6">
                <h3 class="font-bold mb-2">Detail Produk</h3>
                <ul class="space-y-2 text-gray-700">
                    @if($product->size)
                        <li><i class="fas fa-ruler text-nature-green mr-2"></i> Ukuran: {{ $product->size }}</li>
                    @endif
                    @if($product->plant_type)
                        <li><i class="fas fa-tag text-nature-green mr-2"></i> Tipe: {{ $product->plant_type }}</li>
                    @endif
                </ul>
            </div>
            
            <div class="mb-6">
                <h3 class="font-bold text-lg mb-2">Deskripsi</h3>
                <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
            </div>
            
            @if($product->care_instructions)
                <div class="bg-nature-green/10 rounded-xl p-6 mb-6">
                    <h3 class="font-bold text-lg mb-2 flex items-center">
                        <i class="fas fa-info-circle text-nature-green mr-2"></i>
                        Instruksi Perawatan
                    </h3>
                    <p class="text-gray-700">{{ $product->care_instructions }}</p>
                </div>
            @endif
            
            @auth
                {{-- Sudah login → bisa tambah ke keranjang --}}
                <form action="{{ route('cart.add') }}" method="POST" id="addToCartForm">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex items-center space-x-4 mb-4">
                        <label class="font-semibold">Jumlah:</label>
                        <div class="flex items-center">
                            <button type="button" onclick="decreaseQuantity()" class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300">
                                <i class="fas fa-minus text-sm"></i>
                            </button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" 
                                   class="w-16 text-center mx-2 border rounded-lg py-1">
                            <button type="button" onclick="increaseQuantity()" class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300">
                                <i class="fas fa-plus text-sm"></i>
                            </button>
                        </div>
                        <span class="text-sm text-gray-600">{{ $product->stock }} tersedia</span>
                    </div>
                    
                    <button type="submit"
                            class="w-full bg-nature-green text-white py-4 rounded-full text-lg font-semibold hover:bg-dark-green transition"
                            {{ $product->stock == 0 ? 'disabled' : '' }}>
                        <i class="fas fa-shopping-cart mr-2"></i>
                        {{ $product->stock == 0 ? 'Stok Habis' : 'Tambah ke Keranjang' }}
                    </button>
                </form>
            @else
                {{-- Belum login → arahkan ke halaman daftar/login --}}
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 mb-4">
                    <div class="flex items-start gap-3">
                        <i class="fas fa-lock text-amber-500 text-xl mt-0.5"></i>
                        <div>
                            <p class="font-semibold text-amber-800">Masuk untuk membeli</p>
                            <p class="text-sm text-amber-600 mt-1">Buat akun atau masuk terlebih dahulu untuk menambahkan produk ke keranjang dan melakukan pembelian.</p>
                        </div>
                    </div>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('user.register') }}"
                       class="flex-1 bg-nature-green text-white py-4 rounded-full text-lg font-semibold hover:bg-dark-green transition text-center">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                    </a>
                    <a href="{{ route('user.login') }}"
                       class="flex-1 border-2 border-nature-green text-nature-green py-4 rounded-full text-lg font-semibold hover:bg-nature-green hover:text-white transition text-center">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </a>
                </div>
            @endauth
        </div>
    </div>
    
    @if($relatedProducts->count() > 0)
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-dark-green mb-8">Tanaman Terkait</h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            @if($related->primaryImage)
                                <img src="{{ asset('storage/' . $related->primaryImage->image_path) }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                            @else
                                <i class="fas fa-leaf text-5xl text-nature-green"></i>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-bold">{{ $related->name }}</h3>
                            <div class="flex justify-between items-center mt-2">
                                <span class="text-lg font-bold text-dark-green">@rupiah($related->price)</span>
                                <a href="{{ route('products.show', $related->slug) }}" class="text-nature-green hover:underline">Lihat</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection