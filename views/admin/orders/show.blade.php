@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-dark-green">{{ $order->order_number }}</h2>
                <p class="text-gray-500">Dipesan pada {{ $order->created_at->format('d M Y') }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-semibold
                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif">
                @switch($order->status)
                    @case('pending') Menunggu @break
                    @case('processing') Diproses @break
                    @case('shipped') Dikirim @break
                    @case('delivered') Diterima @break
                    @case('cancelled') Dibatalkan @break
                    @default {{ ucfirst($order->status) }}
                @endswitch
            </span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-bold text-lg mb-4">Informasi Pelanggan</h3>
                <div class="space-y-2">
                    <p><span class="text-gray-600">Nama:</span> <strong>{{ $order->customer_name }}</strong></p>
                    <p><span class="text-gray-600">Email:</span> <strong>{{ $order->customer_email }}</strong></p>
                    <p><span class="text-gray-600">Telepon:</span> <strong>{{ $order->customer_phone }}</strong></p>
                </div>
            </div>
            
            <div>
                <h3 class="font-bold text-lg mb-4">Alamat Pengiriman</h3>
                <p class="text-gray-700">{{ $order->shipping_address }}</p>
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-4">Item Pesanan</h3>
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">Produk</th>
                        <th class="px-4 py-3 text-left">Jumlah</th>
                        <th class="px-4 py-3 text-left">Harga</th>
                        <th class="px-4 py-3 text-left">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-b">
                            <td class="px-4 py-3">{{ $item->product->name }}</td>
                            <td class="px-4 py-3 text-center md:text-left">{{ $item->quantity }}</td>
                            <td class="px-4 py-3">@rupiah($item->price)</td>
                            <td class="px-4 py-3">@rupiah($item->subtotal)</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-semibold">Subtotal:</td>
                        <td class="px-4 py-3 font-semibold">@rupiah($order->subtotal)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-semibold">Pajak (PPN):</td>
                        <td class="px-4 py-3 font-semibold">@rupiah($order->tax)</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="px-4 py-3 text-right font-bold text-lg">Total:</td>
                        <td class="px-4 py-3 font-bold text-lg text-nature-green">@rupiah($order->total)</td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        @if($order->notes)
            <div class="mb-6">
                <h3 class="font-bold text-lg mb-2">Catatan</h3>
                <p class="text-gray-700 bg-gray-50 p-4 rounded-lg italic">"{{ $order->notes }}"</p>
            </div>
        @endif
        
        <div class="border-t pt-6">
            <h3 class="font-bold text-lg mb-4">Perbarui Status</h3>
            <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center space-x-4">
                @csrf
                @method('PATCH')
                
                <select name="status" class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Diterima</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                
                <button type="submit" class="bg-nature-green text-white px-6 py-2 rounded-lg hover:bg-dark-green transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
    
    <a href="{{ route('admin.orders.index') }}" class="text-nature-green hover:text-dark-green inline-flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Pesanan
    </a>
</div>
@endsection