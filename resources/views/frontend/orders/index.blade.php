@extends('layouts.app')

@section('title', 'Pesanan Saya - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-10">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold">Pesanan Saya</h1>
        <p class="mt-1 text-gray-300">Lacak status semua pesanan Anda</p>
    </div>
</div>

<div class="container mx-auto px-4 py-10 max-w-4xl">

    @forelse($orders as $order)
        @php
            $pm = str_contains($order->notes ?? '', 'bank_transfer') ? 'bank_transfer' : 'transfer';
        @endphp
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-6 hover:shadow-xl transition">
            {{-- Header --}}
            <div class="bg-gray-50 border-b px-6 py-4 flex flex-wrap justify-between items-center gap-3">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-wider">Nomor Pesanan</p>
                    <p class="font-mono font-bold text-dark-green">{{ $order->order_number }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-500">{{ $order->created_at->translatedFormat('d F Y') }}</p>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold mt-1 inline-block
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                        @elseif($order->status == 'delivered') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        @switch($order->status)
                            @case('pending') ⏳ Menunggu @break
                            @case('processing') ⚙️ Diproses @break
                            @case('shipped') 🚚 Dikirim @break
                            @case('delivered') ✅ Diterima @break
                            @case('cancelled') ❌ Dibatalkan @break
                        @endswitch
                    </span>
                </div>
            </div>

            {{-- Progress tracker --}}
            @if($order->status !== 'cancelled')
            @php $steps = ['pending','processing','shipped','delivered']; $cur = array_search($order->status, $steps); @endphp
            <div class="px-6 py-4 border-b bg-white">
                <div class="flex items-center">
                    @foreach(['pending'=>['Menunggu','fa-clock'],'processing'=>['Diproses','fa-cog'],'shipped'=>['Dikirim','fa-truck'],'delivered'=>['Diterima','fa-check-circle']] as $s=>$info)
                        @php $idx = array_search($s, $steps); @endphp
                        <div class="flex-1 flex flex-col items-center relative">
                            @if(!$loop->first)
                                <div class="absolute top-4 right-1/2 w-full h-0.5 {{ $idx <= $cur ? 'bg-nature-green' : 'bg-gray-200' }} -translate-y-1/2 z-0"></div>
                            @endif
                            <div class="w-8 h-8 rounded-full flex items-center justify-center z-10 text-sm
                                {{ $idx < $cur ? 'bg-nature-green text-white' : ($idx == $cur ? 'bg-dark-green text-white ring-4 ring-green-100' : 'bg-gray-200 text-gray-400') }}">
                                <i class="fas {{ $info[1] }} text-xs"></i>
                            </div>
                            <p class="text-xs mt-1 font-medium {{ $idx <= $cur ? 'text-dark-green' : 'text-gray-400' }}">{{ $info[0] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Items preview --}}
            <div class="px-6 py-4 flex flex-wrap justify-between items-center gap-4">
                <div>
                    <p class="text-sm text-gray-500">{{ $order->items->count() }} produk</p>
                    <p class="text-xs text-gray-400">
                        {{ $order->items->take(2)->map(fn($i) => $i->product->name)->join(', ') }}
                        @if($order->items->count() > 2) <span>+{{ $order->items->count() - 2 }} lainnya</span> @endif
                    </p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Total</p>
                    <p class="text-lg font-bold text-dark-green">@rupiah($order->total)</p>
                </div>
                <a href="{{ route('orders.tracking.show', $order->order_number) }}"
                   class="bg-nature-green text-white px-4 py-2 rounded-xl text-sm hover:bg-dark-green transition">
                    <i class="fas fa-eye mr-1"></i>Detail
                </a>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl shadow-lg p-16 text-center">
            <i class="fas fa-box-open text-5xl text-gray-300 mb-4 block"></i>
            <p class="text-gray-500 text-lg">Belum ada pesanan</p>
            <a href="{{ route('products.index') }}"
               class="mt-4 inline-block bg-nature-green text-white px-6 py-2 rounded-xl hover:bg-dark-green transition text-sm">
                <i class="fas fa-leaf mr-2"></i>Mulai Belanja
            </a>
        </div>
    @endforelse

    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection
