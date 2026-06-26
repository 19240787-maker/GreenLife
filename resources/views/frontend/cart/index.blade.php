@extends('layouts.app')

@section('title', 'Keranjang Belanja - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Keranjang Belanja</h1>
        <p class="mt-2">Tinjau tanaman pilihan Anda</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    @if(empty($cartItems))
        <div class="text-center py-16">
            <i class="fas fa-shopping-cart text-8xl text-gray-300 mb-6"></i>
            <h2 class="text-3xl font-bold text-gray-600 mb-4">Keranjang Anda kosong</h2>
            <p class="text-gray-500 mb-8">Mulai belanja untuk menemukan tanaman yang indah!</p>
            <a href="{{ route('products.index') }}" class="bg-nature-green text-white px-8 py-3 rounded-full hover:bg-dark-green transition">
                <i class="fas fa-leaf mr-2"></i>Belanja Tanaman
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6">Daftar Produk</h2>
                    
                    @foreach($cartItems as $item)
                        <div class="flex items-center border-b pb-6 mb-6 last:border-b-0 last:mb-0">
                            <div class="w-20 h-20 bg-gray-200 rounded-lg flex items-center justify-center mr-4">
                                @if($item['product']->primaryImage)
                                    <img src="{{ asset('storage/' . $item['product']->primaryImage->image_path) }}" 
                                         alt="{{ $item['product']->name }}" 
                                         class="w-full h-full object-cover rounded-lg">
                                @else
                                    <i class="fas fa-leaf text-2xl text-nature-green"></i>
                                @endif
                            </div>
                            
                            <div class="flex-1">
                                <h3 class="font-bold text-lg">{{ $item['product']->name }}</h3>
                                <p class="text-gray-600 text-sm">{{ $item['product']->category->name }}</p>
                                <p class="text-nature-green font-bold">@rupiah($item['product']->price)</p>
                            </div>
                            
                            <div class="flex items-center space-x-3">
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}" 
                                            class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300">
                                        <i class="fas fa-minus text-sm"></i>
                                    </button>
                                </form>
                                
                                <span class="w-12 text-center font-semibold">{{ $item['quantity'] }}</span>
                                
                                <form action="{{ route('cart.update') }}" method="POST" class="flex items-center">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                    <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}" 
                                            class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center hover:bg-gray-300"
                                            {{ $item['quantity'] >= $item['product']->stock ? 'disabled' : '' }}>
                                        <i class="fas fa-plus text-sm"></i>
                                    </button>
                                </form>
                            </div>
                            
                            <div class="text-right ml-6">
                                <p class="font-bold text-lg">@rupiah($item['subtotal'])</p>
                                <form action="{{ route('cart.remove') }}" method="POST" class="mt-2">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $item['product']->id }}">
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                        <i class="fas fa-trash mr-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                    
                    <div class="text-center mt-6">
                        <form action="{{ route('cart.clear') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800" 
                                    onclick="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                                <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">
                    <h2 class="text-2xl font-bold mb-6">Ringkasan Pesanan</h2>
                    
                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between">
                            <span>Subtotal:</span>
                            <span class="font-semibold">@rupiah($total)</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Pajak (8%):</span>
                            <span class="font-semibold">@rupiah($total * 0.08)</span>
                        </div>
                        <div class="border-t pt-3">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total:</span>
                                <span class="text-nature-green">@rupiah($total * 1.08)</span>
                            </div>
                        </div>
                    </div>
                    
                    <a href="{{ route('checkout.index') }}" 
                       class="w-full bg-nature-green text-white py-3 rounded-full text-center font-semibold hover:bg-dark-green transition block">
                        <i class="fas fa-credit-card mr-2"></i>Lanjut ke Pembayaran
                    </a>
                    
                    <a href="{{ route('products.index') }}" 
                       class="w-full border-2 border-nature-green text-nature-green py-3 rounded-full text-center font-semibold hover:bg-nature-green hover:text-white transition block mt-3">
                        <i class="fas fa-arrow-left mr-2"></i>Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection