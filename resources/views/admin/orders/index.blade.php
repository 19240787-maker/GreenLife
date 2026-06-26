@extends('layouts.admin')

@section('title', 'Transaksi')
@section('page-title', 'Manajemen Transaksi')

@section('content')

{{-- Filter & Search Bar --}}
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-48">
            <label class="block text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wide">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama, email, atau no. transaksi..."
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wide">Status</label>
            <select name="status" class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="">Semua Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>Diproses</option>
                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Diterima</option>
                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>
        <div>
            <label class="block text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wide">Metode Bayar</label>
            <select name="payment" class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="">Semua</option>
                <option value="bank_transfer" {{ request('payment') == 'bank_transfer' ? 'selected' : '' }}>Transfer Bank</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-nature-green text-white px-4 py-2 rounded-lg text-sm hover:bg-dark-green transition">
                <i class="fas fa-search mr-1"></i> Filter
            </button>
            @if(request()->hasAny(['search','status','payment']))
                <a href="{{ route('admin.orders.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">
                    <i class="fas fa-times mr-1"></i> Reset
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Stats Summary --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
    @php
        $allOrders = \App\Models\Order::query();
        $stats = [
            'pending'    => ['label' => 'Menunggu',  'color' => 'yellow', 'icon' => 'fa-clock'],
            'processing' => ['label' => 'Diproses',  'color' => 'blue',   'icon' => 'fa-cog'],
            'shipped'    => ['label' => 'Dikirim',   'color' => 'purple', 'icon' => 'fa-truck'],
            'delivered'  => ['label' => 'Diterima',  'color' => 'green',  'icon' => 'fa-check-circle'],
            'cancelled'  => ['label' => 'Dibatalkan','color' => 'red',    'icon' => 'fa-times-circle'],
        ];
    @endphp    @foreach($stats as $status => $info)
    <a href="{{ route('admin.orders.index', ['status' => $status]) }}"
       class="bg-white rounded-xl p-4 shadow-sm border-l-4 hover:shadow-md transition
           {{ request('status') == $status ? 'ring-2 ring-offset-1 ring-nature-green' : '' }}
           border-{{ $info['color'] }}-400">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-xs text-gray-500">{{ $info['label'] }}</p>
                <p class="text-2xl font-bold text-gray-800">{{ \App\Models\Order::where('status', $status)->count() }}</p>
            </div>
            <i class="fas {{ $info['icon'] }} text-{{ $info['color'] }}-400 text-xl"></i>
        </div>
    </a>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <p class="text-sm text-gray-500">
            Menampilkan <strong>{{ $orders->count() }}</strong> dari <strong>{{ $orders->total() }}</strong> transaksi
            @if(request()->hasAny(['search','status','payment']))
                <span class="ml-2 text-nature-green">(difilter)</span>
            @endif
        </p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Pesanan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pembayaran</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Item</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                    @php $pm = str_contains($order->notes ?? '', 'bank_transfer') ? 'bank_transfer' : ''; @endphp
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4">
                            <span class="font-mono text-sm font-semibold text-dark-green">{{ $order->order_number }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-800">{{ $order->customer_name }}</div>
                            <div class="text-xs text-gray-500">{{ $order->customer_email }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="flex items-center gap-1 text-xs text-green-700">
                                <i class="fas fa-university"></i> Transfer Bank
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $order->items->count() }} produk</td>
                        <td class="px-6 py-4 font-semibold text-gray-800">@rupiah($order->total)</td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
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
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $order->created_at->format('d M Y') }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-eye mr-1"></i>Detail
                                </a>
                                <a href="{{ route('receipts.order', $order->order_number) }}" target="_blank" class="text-gray-500 hover:text-dark-green text-sm" title="Lihat Invoice">
                                    <i class="fas fa-file-invoice"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-6 py-16 text-center text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            Tidak ada transaksi ditemukan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $orders->appends(request()->query())->links() }}
</div>
@endsection