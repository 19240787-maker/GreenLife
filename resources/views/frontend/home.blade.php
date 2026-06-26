@extends('layouts.app')

@section('title', 'GreenLife - Toko Tanaman & Layanan Instalasi')

@section('content')
<section class="relative bg-gradient-to-r from-nature-green to-dark-green text-white py-24">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl">
            <h1 class="text-5xl font-bold mb-6">Bawa Alam ke Dalam Ruangan Anda</h1>
            <p class="text-xl mb-8">Tanaman premium dan layanan instalasi profesional untuk kantor dan rumah. Ciptakan lingkungan yang lebih sehat dan indah.</p>
            <div class="flex space-x-4">
                <a href="{{ route('products.index') }}" class="bg-white text-dark-green px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                    Belanja Tanaman
                </a>
                <a href="{{ route('services.index') }}" class="border-2 border-white px-8 py-3 rounded-full font-semibold hover:bg-white hover:text-dark-green transition">
                    Layanan Kami
                </a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-0 right-0 opacity-20">
        <i class="fas fa-leaf text-9xl"></i>
    </div>
</section>

<section class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center p-6">
                <div class="bg-nature-green/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-seedling text-4xl text-nature-green"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Kualitas Premium</h3>
                <p class="text-gray-600">Tanaman sehat yang dipilih secara teliti dari petani terpercaya</p>
            </div>
            
            <div class="text-center p-6">
                <div class="bg-nature-green/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tools text-4xl text-nature-green"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Instalasi Ahli</h3>
                <p class="text-gray-600">Tim profesional untuk penataan kantor dan residensial</p>
            </div>
            
            <div class="text-center p-6">
                <div class="bg-nature-green/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-heart text-4xl text-nature-green"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Dukungan Perawatan</h3>
                <p class="text-gray-600">Panduan berkelanjutan agar tanaman Anda tetap tumbuh subur</p>
            </div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-dark-green mb-4">Tanaman Pilihan</h2>
            <p class="text-gray-600">Temukan koleksi tanaman kami yang paling populer</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @forelse($featuredProducts as $product)
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="h-64 bg-gray-200 flex items-center justify-center">
                        @if($product->primaryImage)
                            <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                        @else
                            <i class="fas fa-leaf text-6xl text-nature-green"></i>
                        @endif
                    </div>
                    <div class="p-6">
                        <span class="text-sm text-nature-green font-semibold">{{ $product->category->name }}</span>
                        <h3 class="text-xl font-bold mt-2 mb-2">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-4">{{ Str::limit($product->description, 80) }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-dark-green">@rupiah($product->price)</span>
                            <a href="{{ route('products.show', $product->slug) }}" class="bg-nature-green text-white px-6 py-2 rounded-full hover:bg-dark-green transition">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-3 text-center py-12">
                    <p class="text-gray-500">Tidak ada produk pilihan tersedia.</p>
                </div>
            @endforelse
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('products.index') }}" class="bg-dark-green text-white px-8 py-3 rounded-full hover:bg-nature-green transition inline-block">
                Lihat Semua Tanaman
            </a>
        </div>
    </div>
</section>

<section class="py-16 bg-nature-green text-white">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-4xl font-bold mb-4">Butuh Instalasi Profesional?</h2>
        <p class="text-xl mb-8">Ubah suasana kantor atau rumah Anda dengan layanan instalasi tanaman ahli kami</p>
        <a href="{{ route('services.index') }}" class="bg-white text-nature-green px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition inline-block">
            Jelajahi Layanan
        </a>
    </div>
</section>
@endsection