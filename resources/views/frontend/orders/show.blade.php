@extends('layouts.app')

@section('title', 'Detail Pesanan - ' . $order->order_number)

@section('content')
<div class="bg-dark-green text-white py-10">
    <div class="container mx-auto px-4">
        <a href="{{ route('orders.tracking') }}" class="text-green-300 hover:text-white text-sm mb-2 inline-block">
            <i class="fas fa-arrow-left mr-1"></i>Kembali ke Daftar Pesanan
        </a>
        <h1 class="text-3xl font-bold">Detail Pesanan</h1>
        <p class="font-mono text-green-300 mt-1">{{ $order->order_number }}</p>
    </div>
</div>

<div class="container mx-auto px-4 py-10 max-w-4xl">

    {{-- Status Card --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6">
        <div class="px-6 py-5 border-b flex flex-wrap justify-between items-center gap-3">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-1">Status Pesanan</p>
                <span class="px-4 py-2 rounded-full text-sm font-semibold
                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    @switch($order->status)
                        @case('pending') ⏳ Menunggu Konfirmasi @break
                        @case('processing') ⚙️ Sedang Diproses @break
                        @case('shipped') 🚚 Sedang Dikirim @break
                        @case('delivered') ✅ Pesanan Diterima @break
                        @case('cancelled') ❌ Dibatalkan @break
                    @endswitch
                </span>
            </div>
            <p class="text-sm text-gray-500">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
        </div>

        {{-- Progress Tracker --}}
        @if($order->status !== 'cancelled')
        @php $steps = ['pending','processing','shipped','delivered']; $cur = array_search($order->status, $steps); @endphp
        <div class="px-6 py-6 border-b bg-gray-50">
            <div class="flex items-center">
                @foreach(['pending'=>['Menunggu','fa-clock'],'processing'=>['Sedang Diproses','fa-cog'],'shipped'=>['Dikirim','fa-truck'],'delivered'=>['Diterima','fa-check-circle']] as $s=>$info)
                    @php $idx = array_search($s, $steps); @endphp
                    <div class="flex-1 flex flex-col items-center relative">
                        @if(!$loop->first)
                            <div class="absolute top-5 right-1/2 w-full h-0.5 {{ $idx <= $cur ? 'bg-nature-green' : 'bg-gray-200' }} -translate-y-1/2 z-0"></div>
                        @endif
                        <div class="w-10 h-10 rounded-full flex items-center justify-center z-10
                            {{ $idx < $cur ? 'bg-nature-green text-white' : ($idx == $cur ? 'bg-dark-green text-white ring-4 ring-green-100' : 'bg-gray-200 text-gray-400') }}">
                            <i class="fas {{ $info[1] }}"></i>
                        </div>
                        <p class="text-xs mt-2 font-medium text-center {{ $idx <= $cur ? 'text-dark-green' : 'text-gray-400' }}">{{ $info[0] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Info Customer & Pengiriman --}}
        <div class="px-6 py-5 grid grid-cols-1 md:grid-cols-2 gap-6 border-b">
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2 font-semibold">Informasi Pemesan</p>
                <p class="font-semibold text-gray-800">{{ $order->customer_name }}</p>
                <p class="text-sm text-gray-600">{{ $order->customer_email }}</p>
                <p class="text-sm text-gray-600">{{ $order->customer_phone }}</p>
            </div>
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-wider mb-2 font-semibold">Alamat Pengiriman</p>
                <p class="text-sm text-gray-700 leading-relaxed">{{ $order->shipping_address }}</p>
            </div>
        </div>

        {{-- Metode Pembayaran --}}
        @php $pm = str_contains($order->notes ?? '', 'bank_transfer') ? 'bank_transfer' : 'transfer'; @endphp
        <div class="px-6 py-4 border-b">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-2 font-semibold">Metode Pembayaran</p>
            <div class="flex items-center gap-2 text-green-700">
                <i class="fas fa-university"></i>
                <span class="font-semibold">Transfer Bank (BCA)</span>
            </div>
        </div>

        {{-- Produk --}}
        <div class="px-6 py-5 border-b">
            <p class="text-xs text-gray-500 uppercase tracking-wider mb-4 font-semibold">Rincian Produk</p>
            <div class="space-y-3">
                @foreach($order->items as $item)
                <div class="flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-leaf text-nature-green"></i>
                        </div>
                        <div>
                            <p class="font-semibold text-sm text-gray-800">{{ $item->product->name }}</p>
                            <p class="text-xs text-gray-500">{{ $item->quantity }} × @rupiah($item->price)</p>
                        </div>
                    </div>
                    <p class="font-semibold text-sm text-gray-800">@rupiah($item->subtotal)</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Total --}}
        <div class="px-6 py-5">
            <div class="max-w-xs ml-auto space-y-2 text-sm">
                <div class="flex justify-between text-gray-600">
                    <span>Subtotal</span>
                    <span>@rupiah($order->subtotal)</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>PPN (8%)</span>
                    <span>@rupiah($order->tax)</span>
                </div>
                <div class="flex justify-between font-bold text-base border-t pt-2">
                    <span>Total</span>
                    <span class="text-dark-green">@rupiah($order->total)</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap gap-3">
        <a href="{{ route('receipts.order', $order->order_number) }}" target="_blank"
           class="bg-dark-green text-white px-5 py-2.5 rounded-xl text-sm hover:bg-nature-green transition">
            <i class="fas fa-file-invoice mr-2"></i>Lihat Invoice
        </a>
        <a href="{{ route('receipts.order.download', $order->order_number) }}"
           class="bg-nature-green text-white px-5 py-2.5 rounded-xl text-sm hover:bg-dark-green transition">
            <i class="fas fa-file-pdf mr-2"></i>Unduh PDF
        </a>
        <a href="{{ route('orders.tracking') }}"
           class="border border-gray-300 text-gray-700 px-5 py-2.5 rounded-xl text-sm hover:bg-gray-50 transition">
            <i class="fas fa-arrow-left mr-2"></i>Kembali
        </a>
    </div>
</div>
@endsection
