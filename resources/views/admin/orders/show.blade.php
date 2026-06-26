@extends('layouts.admin')

@section('title', 'Detail Transaksi - ' . $order->order_number)
@section('page-title', 'Detail Transaksi')

@section('content')
@php
    $statusSteps = ['pending', 'processing', 'shipped', 'delivered'];
    $currentStep = array_search($order->status, $statusSteps);
    $isCancelled = $order->status === 'cancelled';
@endphp

<div class="max-w-5xl">

    {{-- Top Action Bar --}}
    <div class="flex flex-wrap gap-3 justify-between items-center mb-6">
        <a href="{{ route('admin.orders.index') }}" class="text-nature-green hover:text-dark-green flex items-center gap-2 text-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Transaksi
        </a>
        <div class="flex gap-3">
            <a href="{{ route('receipts.order', $order->order_number) }}" target="_blank"
               class="bg-dark-green text-white px-4 py-2 rounded-lg text-sm hover:bg-nature-green transition">
                <i class="fas fa-file-invoice mr-2"></i>Lihat Invoice
            </a>
            <a href="{{ route('receipts.order.download', $order->order_number) }}"
               class="bg-nature-green text-white px-4 py-2 rounded-lg text-sm hover:bg-dark-green transition">
                <i class="fas fa-file-pdf mr-2"></i>Unduh PDF
            </a>
        </div>
    </div>

    {{-- Order Header Card --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
        <div class="bg-dark-green text-white px-8 py-5">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-green-300 text-xs uppercase tracking-widest mb-1">Nomor Transaksi</p>
                    <h2 class="text-2xl font-bold font-mono">{{ $order->order_number }}</h2>
                    <p class="text-green-200 text-sm mt-1">Dipesan pada {{ $order->created_at->translatedFormat('d F Y, H:i') }}</p>
                    @if($order->payment_id)
                        <p class="text-green-300 text-xs mt-1 font-mono">Pembayaran ID: {{ $order->payment_id }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <span class="px-4 py-2 rounded-full text-sm font-semibold
                        @if($order->status == 'pending') bg-yellow-400 text-yellow-900
                        @elseif($order->status == 'processing') bg-blue-400 text-blue-900
                        @elseif($order->status == 'shipped') bg-purple-400 text-purple-900
                        @elseif($order->status == 'delivered') bg-green-400 text-green-900
                        @else bg-red-400 text-red-900 @endif">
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
        </div>

        {{-- Status Tracker --}}
        @if(!$isCancelled)
        <div class="bg-gray-50 px-8 py-5 border-b">
            <p class="text-xs text-gray-500 uppercase tracking-widest mb-4 font-semibold">Progres Pesanan</p>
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
        @endif

        <div class="px-8 py-6">
            {{-- Customer & Shipping --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6 pb-6 border-b">
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Informasi Pelanggan</p>
                    <p class="font-bold text-gray-800">{{ $order->customer_name }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->customer_email }}</p>
                    <p class="text-gray-600 text-sm">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Alamat Pengiriman</p>
                    <p class="text-gray-700 text-sm leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
                <div>
                    <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Metode Pembayaran</p>
                    <div class="flex items-center gap-2 text-green-700">
                        <i class="fas fa-university"></i>
                        <span class="font-semibold">Transfer Bank (BCA)</span>
                    </div>
                    @if(in_array($order->status, ['pending', 'processing']))
                    <div class="mt-2 bg-yellow-50 border border-yellow-200 rounded-lg p-3 text-xs">
                        <p class="font-semibold text-yellow-800 mb-1">Rekening Tujuan:</p>
                        <p class="text-yellow-700">BCA · GreenLife Plant Shop</p>
                        <p class="font-mono font-bold text-yellow-900">1234-5678-9012</p>
                        <p class="text-yellow-600 mt-1">Ref: {{ $order->order_number }}</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Items Table --}}
            <div class="mb-6">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-3 font-semibold">Rincian Produk</p>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs text-gray-500 uppercase">Produk</th>
                                <th class="px-4 py-3 text-center text-xs text-gray-500 uppercase">Qty</th>
                                <th class="px-4 py-3 text-right text-xs text-gray-500 uppercase">Harga Satuan</th>
                                <th class="px-4 py-3 text-right text-xs text-gray-500 uppercase">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($order->items as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center flex-shrink-0">
                                                <i class="fas fa-leaf text-nature-green text-xs"></i>
                                            </div>
                                            <span class="font-semibold text-gray-800">{{ $item->product->name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-center font-medium">{{ $item->quantity }}</td>
                                    <td class="px-4 py-3 text-right text-gray-600">@rupiah($item->price)</td>
                                    <td class="px-4 py-3 text-right font-semibold text-gray-800">@rupiah($item->subtotal)</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50">
                                <td colspan="3" class="px-4 py-3 text-right text-sm text-gray-600">Subtotal:</td>
                                <td class="px-4 py-3 text-right font-semibold">@rupiah($order->subtotal)</td>
                            </tr>
                            <tr class="bg-gray-50">
                                <td colspan="3" class="px-4 py-3 text-right text-sm text-gray-600">PPN (8%):</td>
                                <td class="px-4 py-3 text-right font-semibold">@rupiah($order->tax)</td>
                            </tr>
                            <tr class="bg-dark-green text-white">
                                <td colspan="3" class="px-4 py-4 text-right font-bold">Total Pembayaran:</td>
                                <td class="px-4 py-4 text-right font-bold text-lg">@rupiah($order->total)</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Notes (cleaned) --}}
            @php
                $cleanNotes = preg_replace('/Payment method:\s*(bank_transfer)/i', '', $order->notes ?? '');
                $cleanNotes = trim($cleanNotes);
            @endphp
            @if($cleanNotes)
            <div class="mb-6">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-2 font-semibold">Catatan</p>
                <p class="text-gray-700 bg-gray-50 p-4 rounded-lg text-sm italic">"{{ $cleanNotes }}"</p>
            </div>
            @endif

            {{-- Update Status --}}
            <div class="border-t pt-6">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-3 font-semibold">Perbarui Status Transaksi</p>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex flex-wrap items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Menunggu (Pending)</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>⚙️ Diproses</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>✅ Diterima</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Dibatalkan</option>
                    </select>
                    <button type="submit" class="bg-nature-green text-white px-6 py-2 rounded-lg hover:bg-dark-green transition text-sm">
                        <i class="fas fa-save mr-2"></i>Simpan & Kirim Notifikasi Email
                    </button>
                    <p class="text-xs text-gray-400 w-full mt-1">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pelanggan akan otomatis menerima email notifikasi saat status transaksi berubah.
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection