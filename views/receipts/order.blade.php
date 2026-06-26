@extends('layouts.app')

@section('title', 'Tanda Terima Pesanan - ' . $order->order_number)

@section('content')
<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-dark-green flex items-center">
                        <i class="fas fa-leaf text-nature-green mr-3"></i>
                        GreenLife
                    </h1>
                    <p class="text-gray-600">Toko Tanaman & Layanan Instalasi</p>
                </div>
                <div class="text-right">
                    <h2 class="text-2xl font-bold text-dark-green">TANDA TERIMA PESANAN</h2>
                    <p class="text-gray-600">{{ $order->created_at->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <div class="bg-nature-green text-white p-4 rounded-xl mb-6 text-center">
                <h3 class="text-xl font-bold">{{ $order->order_number }}</h3>
                <p class="opacity-90">Status Pesanan: 
                    <span class="px-3 py-1 bg-white/20 rounded-full text-sm font-semibold ml-2">
                        @if($order->status == 'pending') Menunggu @elseif($order->status == 'processing') Diproses @elseif($order->status == 'shipped') Dikirim @elseif($order->status == 'delivered') Sampai @else {{ ucfirst($order->status) }} @endif
                    </span>
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <div>
                    <h4 class="font-bold text-lg mb-4 text-dark-green">Informasi Pelanggan</h4>
                    <div class="space-y-2">
                        <p><span class="text-gray-600">Nama:</span> <strong>{{ $order->customer_name }}</strong></p>
                        <p><span class="text-gray-600">Email:</span> <strong>{{ $order->customer_email }}</strong></p>
                        <p><span class="text-gray-600">Telepon:</span> <strong>{{ $order->customer_phone }}</strong></p>
                    </div>
                </div>
                
                <div>
                    <h4 class="font-bold text-lg mb-4 text-dark-green">Alamat Pengiriman</h4>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <p>{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="font-bold text-lg mb-4 text-dark-green">Item Pesanan</h4>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left">Tanaman</th>
                                <th class="px-4 py-3 text-left">Kategori</th>
                                <th class="px-4 py-3 text-center">Jml</th>
                                <th class="px-4 py-3 text-right">Harga</th>
                                <th class="px-4 py-3 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr class="border-b">
                                <td class="px-4 py-4">
                                    <div class="flex items-center">
                                        <i class="fas fa-leaf text-nature-green mr-3"></i>
                                        <strong>{{ $item->product->name }}</strong>
                                    </div>
                                </td>
                                <td class="px-4 py-4">{{ $item->product->category->name }}</td>
                                <td class="px-4 py-4 text-center">{{ $item->quantity }}</td>
                                <td class="px-4 py-4 text-right">@rupiah($item->price)</td>
                                <td class="px-4 py-4 text-right font-semibold">@rupiah($item->subtotal)</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-right font-semibold">Subtotal:</td>
                                <td class="px-4 py-3 text-right font-semibold">@rupiah($order->subtotal)</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="px-4 py-3 text-right font-semibold">Pajak:</td>
                                <td class="px-4 py-3 text-right font-semibold">@rupiah($order->tax)</td>
                            </tr>
                            <tr class="bg-nature-green text-white">
                                <td colspan="4" class="px-4 py-4 text-right font-bold text-lg">Total Akhir:</td>
                                <td class="px-4 py-4 text-right font-bold text-lg">@rupiah($order->total)</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if($order->notes)
            <div class="mb-8">
                <h4 class="font-bold text-lg mb-4 text-dark-green">Catatan Pesanan</h4>
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p>{{ $order->notes }}</p>
                </div>
            </div>
            @endif

            <div class="bg-nature-green/10 border border-nature-green/20 rounded-xl p-6 mb-6">
                <h4 class="font-bold text-lg mb-4 text-dark-green flex items-center">
                    <i class="fas fa-info-circle text-nature-green mr-2"></i>
                    Tips Perawatan Tanaman
                </h4>
                <ul class="space-y-2 text-gray-700">
                    <li>• Segera buka kemasan tanaman Anda setelah tiba</li>
                    <li>• Siram sedikit jika tanah terasa kering</li>
                    <li>• Letakkan di tempat dengan cahaya tidak langsung untuk beberapa hari pertama</li>
                    <li>• Biarkan tanaman menyesuaikan diri sebelum dipindahkan ke pot baru</li>
                    <li>• Ikuti instruksi perawatan khusus untuk setiap jenis tanaman</li>
                </ul>
            </div>

            <div class="flex flex-wrap gap-4 justify-center">
                <button onclick="window.print()" class="bg-dark-green text-white px-6 py-3 rounded-full hover:bg-nature-green transition">
                    <i class="fas fa-print mr-2"></i>Cetak Tanda Terima
                </button>
                <a href="{{ route('products.index') }}" class="bg-nature-green text-white px-6 py-3 rounded-full hover:bg-dark-green transition">
                    <i class="fas fa-shopping-cart mr-2"></i>Belanja Tanaman Lagi
                </a>
                <a href="{{ route('home') }}" class="bg-gray-300 text-gray-700 px-6 py-3 rounded-full hover:bg-gray-400 transition">
                    <i class="fas fa-home mr-2"></i>Kembali ke Beranda
                </a>
            </div>
        </div>

        <div class="text-center text-gray-600">
            <p>Terima kasih telah memilih GreenLife! 🌿</p>
            <p class="text-sm mt-2">
                Ada pertanyaan? Hubungi kami di rayan050205@gmail.com atau +62 812-3456-7890
            </p>
        </div>
    </div>
</div>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    .container, .container * {
        visibility: visible;
    }
    .container {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    button, .no-print, a {
        display: none !important;
    }
}
</style>
@endsection