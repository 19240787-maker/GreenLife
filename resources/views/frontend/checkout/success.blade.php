@extends('layouts.app')

@section('title', 'Pesanan Berhasil - GreenLife')

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto text-center">
        <div class="bg-green-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-4xl text-green-600"></i>
        </div>
        
        <h1 class="text-4xl font-bold text-dark-green mb-4">Pesanan Berhasil Dibuat!</h1>
        <p class="text-xl text-gray-600 mb-8">Terima kasih atas pembelian Anda. Pesanan Anda telah dikonfirmasi dan invoice telah dikirim ke email Anda.</p>
        
        @php
            $paymentMethod = str_contains($order->notes ?? '', 'bank_transfer') ? 'bank_transfer' : '';
        @endphp

        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6 mb-8">
            <div class="flex items-center mb-3">
                <i class="fas fa-university text-2xl text-yellow-600 mr-3"></i>
                <h3 class="text-xl font-bold text-yellow-800">Selesaikan Pembayaran Transfer Bank</h3>
            </div>
            <p class="text-yellow-700 mb-4 text-left">
                Pesanan Anda berhasil dibuat! Transfer jumlah total ke rekening berikut:
            </p>
            <div class="bg-white rounded-lg p-4 mb-4">
                <div class="grid grid-cols-2 gap-2 text-sm text-left">
                    <div class="text-gray-600">Nama Bank:</div>
                    <div class="font-semibold">BCA (Bank Central Asia)</div>
                    <div class="text-gray-600">Nama Rekening:</div>
                    <div class="font-semibold">GreenLife Plant Shop</div>
                    <div class="text-gray-600">Nomor Rekening:</div>
                    <div class="font-mono font-bold text-lg">1234-5678-9012</div>
                    <div class="text-gray-600">Total Transfer:</div>
                    <div class="font-bold text-lg text-nature-green">@rupiah($order->total)</div>
                    <div class="text-gray-600">Berita Transfer:</div>
                    <div class="font-mono font-bold">{{ $order->order_number }}</div>
                </div>
            </div>
            <p class="text-sm text-yellow-600 text-left italic">
                ⚠️ Sertakan nomor pesanan pada berita transfer. Pesanan diproses setelah pembayaran dikonfirmasi (1–2 hari kerja).
            </p>
        </div>
        
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 border-b pb-4">
                <div class="text-left mb-4 md:mb-0">
                    <h2 class="text-2xl font-bold text-dark-green">Rincian Pesanan</h2>
                    <p class="text-gray-600">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <div class="text-left md:text-right">
                    <p class="text-sm text-gray-600">Nomor Pesanan</p>
                    <p class="text-2xl font-bold text-nature-green">{{ $order->order_number }}</p>
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="text-left">
                    <h3 class="font-bold text-lg mb-2 border-b">Informasi Pelanggan</h3>
                    <p class="mt-2"><strong>Nama:</strong> {{ $order->customer_name }}</p>
                    <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p><strong>Telepon:</strong> {{ $order->customer_phone }}</p>
                </div>
                
                <div class="text-left">
                    <h3 class="font-bold text-lg mb-2 border-b">Alamat Pengiriman</h3>
                    <p class="mt-2">{{ $order->shipping_address }}</p>
                </div>
            </div>
            
            <div class="mb-6">
                <h3 class="font-bold text-lg mb-4 text-left">Produk yang Dibeli</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-center">Jumlah</th>
                                <th class="px-4 py-3 text-right">Harga</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr class="border-b">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gray-100 rounded flex items-center justify-center mr-3">
                                                <i class="fas fa-leaf text-nature-green"></i>
                                            </div>
                                            <div class="text-left">
                                                <p class="font-semibold">{{ $item->product->name }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-right">@rupiah($item->price)</td>
                                    <td class="px-4 py-3 text-right">@rupiah($item->subtotal)</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right font-semibold">Subtotal:</td>
                                <td class="px-4 py-2 text-right">@rupiah($order->subtotal)</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right font-semibold">Pajak (8%):</td>
                                <td class="px-4 py-2 text-right">@rupiah($order->tax)</td>
                            </tr>
                            <tr>
                                <td colspan="3" class="px-4 py-4 text-right font-bold text-lg">Total Akhir:</td>
                                <td class="px-4 py-4 text-right font-bold text-lg text-nature-green">@rupiah($order->total)</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="flex flex-wrap gap-4 justify-center">
            <a href="{{ route('orders.tracking') }}"
               class="bg-dark-green text-white px-8 py-3 rounded-full hover:bg-nature-green transition shadow-lg">
                <i class="fas fa-box mr-2"></i>Lacak Pesanan
            </a>
            <a href="{{ route('receipts.order', $order->order_number) }}" 
               class="bg-nature-green text-white px-8 py-3 rounded-full hover:bg-dark-green transition shadow-lg">
                <i class="fas fa-file-invoice mr-2"></i>Lihat Invoice
            </a>
            <a href="{{ route('receipts.order.download', $order->order_number) }}" 
               class="border-2 border-nature-green text-nature-green px-8 py-3 rounded-full hover:bg-nature-green hover:text-white transition">
                <i class="fas fa-file-pdf mr-2"></i>Unduh PDF
            </a>
            <a href="{{ route('products.index') }}" 
               class="border-2 border-gray-300 text-gray-600 px-8 py-3 rounded-full hover:bg-gray-50 transition">
                <i class="fas fa-leaf mr-2"></i>Belanja Lagi
            </a>
        </div>
        
        <div class="mt-12 p-8 bg-green-50 rounded-2xl border border-green-100">
            <h3 class="font-bold text-xl mb-4 text-dark-green">Apa Langkah Selanjutnya?</h3>
            <div class="text-left max-w-2xl mx-auto">
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <div class="bg-nature-green text-white w-6 h-6 rounded-full flex items-center justify-center mr-4 flex-shrink-0 text-sm">1</div>
                        <span>Email konfirmasi pesanan dengan nomor pelacakan akan dikirimkan kepada Anda.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-nature-green text-white w-6 h-6 rounded-full flex items-center justify-center mr-4 flex-shrink-0 text-sm">2</div>
                        <span>Tanaman Anda akan dikemas dengan hati-hati dan dikirim dalam 1-2 hari kerja.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-nature-green text-white w-6 h-6 rounded-full flex items-center justify-center mr-4 flex-shrink-0 text-sm">3</div>
                        <span>Setiap tanaman dilengkapi dengan instruksi perawatan detail untuk membantu mereka tumbuh subur.</span>
                    </li>
                    <li class="flex items-start">
                        <div class="bg-nature-green text-white w-6 h-6 rounded-full flex items-center justify-center mr-4 flex-shrink-0 text-sm">4</div>
                        <span>Hubungi layanan pelanggan kami jika Anda memiliki pertanyaan tentang pesanan atau cara merawat tanaman.</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection