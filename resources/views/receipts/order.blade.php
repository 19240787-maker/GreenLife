@extends('layouts.app')

@section('title', 'Invoice #' . $order->order_number)

@section('content')
@php
    $paymentMethod = 'bank_transfer';

    $statusSteps = ['pending', 'processing', 'shipped', 'delivered'];
    $currentStep = array_search($order->status, $statusSteps);
    $isCancelled = $order->status === 'cancelled';
@endphp

<div class="container mx-auto px-4 py-10 no-print-padding">
    {{-- Action Bar (hidden on print) --}}
    <div class="max-w-4xl mx-auto mb-6 flex flex-wrap gap-3 justify-between items-center no-print">
        <a href="{{ route('home') }}" class="text-nature-green hover:text-dark-green flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
        <div class="flex gap-3">
            <button onclick="window.print()" class="bg-dark-green text-white px-5 py-2 rounded-full hover:bg-nature-green transition text-sm">
                <i class="fas fa-print mr-2"></i>Cetak Invoice
            </button>
            <a href="{{ route('receipts.order.download', $order->order_number) }}" class="bg-nature-green text-white px-5 py-2 rounded-full hover:bg-dark-green transition text-sm">
                <i class="fas fa-file-pdf mr-2"></i>Unduh PDF
            </a>
        </div>
    </div>

    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-lg overflow-hidden" id="invoice">

        {{-- Invoice Header --}}
        <div class="bg-dark-green text-white px-8 py-6">
            <div class="flex justify-between items-start">
                <div>
                    <div class="flex items-center gap-3 mb-1">
                        <i class="fas fa-leaf text-nature-green text-2xl"></i>
                        <span class="text-2xl font-bold">GreenLife</span>
                    </div>
                    <p class="text-green-200 text-sm">Toko Tanaman & Layanan Instalasi</p>
                    <p class="text-green-300 text-xs mt-1">rayan050205@gmail.com | +62 812-3456-7890</p>
                </div>
                <div class="text-right">
                    <p class="text-green-300 text-xs uppercase tracking-widest mb-1">Invoice</p>
                    <p class="text-xl font-bold">{{ $order->order_number }}</p>
                    <p class="text-green-200 text-sm mt-1">{{ $order->created_at->translatedFormat('d F Y') }}</p>
                </div>
            </div>
        </div>

        {{-- Status Tracker --}}
        @if(!$isCancelled)
        <div class="bg-gray-50 px-8 py-5 border-b">
            <p class="text-xs text-gray-500 uppercase tracking-widest mb-4 font-semibold">Status Pesanan</p>
            <div class="flex items-center">
                @foreach(['pending' => ['Menunggu', 'fa-clock'], 'processing' => ['Diproses', 'fa-cog'], 'shipped' => ['Dikirim', 'fa-truck'], 'delivered' => ['Diterima', 'fa-check-circle']] as $step => $info)
                    @php $stepIndex = array_search($step, $statusSteps); @endphp
                    <div class="flex-1 flex flex-col items-center relative">
                        @if(!$loop->first)
                            <div class="absolute top-4 right-1/2 w-full h-0.5 {{ $stepIndex <= $currentStep ? 'bg-nature-green' : 'bg-gray-200' }} -translate-y-1/2 z-0"></div>
                        @endif
                        <div class="w-8 h-8 rounded-full flex items-center justify-center z-10 text-sm
                            {{ $stepIndex < $currentStep ? 'bg-nature-green text-white' : ($stepIndex == $currentStep ? 'bg-dark-green text-white ring-4 ring-green-100' : 'bg-gray-200 text-gray-400') }}">
                            <i class="fas {{ $info[1] }}"></i>
                        </div>
                        <p class="text-xs mt-2 font-medium {{ $stepIndex <= $currentStep ? 'text-dark-green' : 'text-gray-400' }}">{{ $info[0] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
        @else
        <div class="bg-red-50 px-8 py-4 border-b border-red-100">
            <div class="flex items-center gap-3 text-red-700">
                <i class="fas fa-times-circle text-xl"></i>
                <span class="font-semibold">Pesanan ini telah dibatalkan</span>
            </div>
        </div>
        @endif

        <div class="px-8 py-6">
            {{-- Customer & Shipping Info --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8 pb-6 border-b">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Tagihan Kepada</p>
                    <p class="font-bold text-gray-800">{{ $order->customer_name }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->customer_email }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Kirim Ke</p>
                    <p class="text-gray-700 text-sm leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Detail Pembayaran</p>
                    <div class="space-y-1 text-sm">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-university text-nature-green"></i>
                            <span class="text-gray-700">Transfer Bank (BCA)</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i class="fas fa-calendar text-gray-400"></i>
                            <span class="text-gray-600">{{ $order->created_at->translatedFormat('d F Y, H:i') }}</span>
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold
                                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800 @endif">
                                @switch($order->status)
                                    @case('pending') Menunggu Pembayaran @break
                                    @case('processing') Sedang Diproses @break
                                    @case('shipped') Dalam Pengiriman @break
                                    @case('delivered') Sudah Diterima @break
                                    @case('cancelled') Dibatalkan @break
                                @endswitch
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Order Items Table --}}
            <div class="mb-8">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-4 font-semibold">Rincian Produk</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-xs uppercase tracking-wider">
                                <th class="px-4 py-3 text-left rounded-l-lg">No</th>
                                <th class="px-4 py-3 text-left">Produk</th>
                                <th class="px-4 py-3 text-left">Tipe Tanaman</th>
                                <th class="px-4 py-3 text-center">Qty</th>
                                <th class="px-4 py-3 text-right">Harga Satuan</th>
                                <th class="px-4 py-3 text-right rounded-r-lg">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $index => $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-4 text-gray-400">{{ $index + 1 }}</td>
                                <td class="px-4 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                            <i class="fas fa-leaf text-nature-green text-xs"></i>
                                        </div>
                                        <span class="font-semibold text-gray-800">{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-gray-500">{{ $item->product->category->name ?? '-' }}</td>
                                <td class="px-4 py-4 text-center font-medium">{{ $item->quantity }}</td>
                                <td class="px-4 py-4 text-right text-gray-600">@rupiah($item->price)</td>
                                <td class="px-4 py-4 text-right font-semibold text-gray-800">@rupiah($item->subtotal)</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Totals --}}
            <div class="flex justify-end mb-8">
                <div class="w-full md:w-72 space-y-2">
                    <div class="flex justify-between text-sm text-gray-600 py-2 border-b">
                        <span>Subtotal ({{ $order->items->count() }} item)</span>
                        <span class="font-medium text-gray-800">@rupiah($order->subtotal)</span>
                    </div>
                    <div class="flex justify-between text-sm text-gray-600 py-2 border-b">
                        <span>PPN (8%)</span>
                        <span class="font-medium text-gray-800">@rupiah($order->tax)</span>
                    </div>
                    <div class="flex justify-between py-3 bg-dark-green text-white rounded-xl px-4 mt-2">
                        <span class="font-bold text-base">Total Pembayaran</span>
                        <span class="font-bold text-base">@rupiah($order->total)</span>
                    </div>
                </div>
            </div>

            {{-- Bank Transfer Info --}}
            @if($paymentMethod === 'bank_transfer' && in_array($order->status, ['pending', 'processing']))
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5 mb-6">
                <div class="flex items-center gap-2 mb-3">
                    <i class="fas fa-university text-yellow-600"></i>
                    <span class="font-semibold text-yellow-800">Instruksi Transfer Bank</span>
                </div>
                <div class="grid grid-cols-2 gap-x-6 gap-y-1 text-sm">
                    <span class="text-gray-600">Bank</span><span class="font-medium">BCA (Bank Central Asia)</span>
                    <span class="text-gray-600">Nama Rekening</span><span class="font-medium">GreenLife Plant Shop</span>
                    <span class="text-gray-600">Nomor Rekening</span><span class="font-mono font-bold text-lg">1234-5678-9012</span>
                    <span class="text-gray-600">Jumlah Transfer</span><span class="font-bold text-nature-green">@rupiah($order->total)</span>
                    <span class="text-gray-600">Berita Transfer</span><span class="font-mono font-semibold">{{ $order->order_number }}</span>
                </div>
                <p class="text-xs text-yellow-700 mt-3 italic">⚠️ Sertakan nomor pesanan pada berita transfer. Pesanan diproses setelah pembayaran dikonfirmasi (1–2 hari kerja).</p>
            </div>
            @endif

            {{-- Notes --}}
            @php
                $cleanNotes = preg_replace('/Payment method:\s*(bank_transfer)/i', '', $order->notes ?? '');
                $cleanNotes = trim($cleanNotes);
            @endphp
            @if($cleanNotes)
            <div class="bg-gray-50 rounded-xl p-4 mb-6">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Catatan Pesanan</p>
                <p class="text-gray-700 text-sm">{{ $cleanNotes }}</p>
            </div>
            @endif
        </div>

        {{-- Invoice Footer --}}
        <div class="bg-gray-50 px-8 py-5 border-t text-center">
            <p class="text-gray-500 text-sm">Terima kasih telah berbelanja di <strong class="text-dark-green">GreenLife</strong>! 🌿</p>
            <p class="text-gray-400 text-xs mt-1">Pertanyaan? Hubungi kami di rayan050205@gmail.com atau +62 812-3456-7890</p>
        </div>
    </div>

    {{-- Action Buttons (no print) --}}
    <div class="max-w-4xl mx-auto mt-6 flex flex-wrap gap-3 justify-center no-print">
        <a href="{{ route('products.index') }}" class="bg-nature-green text-white px-6 py-3 rounded-full hover:bg-dark-green transition">
            <i class="fas fa-leaf mr-2"></i>Belanja Lagi
        </a>
        <a href="{{ route('home') }}" class="border-2 border-gray-300 text-gray-600 px-6 py-3 rounded-full hover:bg-gray-100 transition">
            <i class="fas fa-home mr-2"></i>Beranda
        </a>
    </div>
</div>

<style>
@media print {
    .no-print { display: none !important; }
    body { background: white !important; }
    #invoice { box-shadow: none !important; border-radius: 0 !important; }
    .container { padding: 0 !important; }
}
</style>
@endsection