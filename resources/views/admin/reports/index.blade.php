@extends('layouts.admin')

@section('title', 'Laporan')
@section('page-title', 'Laporan & ID Referensi')

@section('content')

{{-- Period Filter --}}
<div class="flex flex-wrap gap-2 mb-6">
    @foreach(['week' => '7 Hari', 'month' => '30 Hari', 'year' => '1 Tahun', 'all' => 'Semua'] as $val => $label)
        <a href="{{ route('admin.reports.index', ['period' => $val]) }}"
           class="px-4 py-2 rounded-lg text-sm font-medium transition
               {{ $period == $val ? 'bg-dark-green text-white' : 'bg-white text-gray-600 border hover:bg-gray-50' }}">
            {{ $label }}
        </a>
    @endforeach
    <div class="ml-auto bg-gray-100 text-gray-500 text-xs px-3 py-2 rounded-lg font-mono flex items-center">
        <i class="fas fa-file-alt mr-2"></i>Laporan ID: <strong class="ml-1 text-gray-700">{{ $reportId }}</strong>
    </div>
</div>

{{-- Kirim Laporan via Email --}}
<div class="bg-white rounded-xl shadow-sm p-5 mb-6 border border-gray-100">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-envelope text-nature-green"></i> Kirim Laporan via Email
            </h3>
            <p class="text-sm text-gray-500 mt-0.5">
                Kirim laporan periode <strong>{{ ['week'=>'7 Hari','month'=>'30 Hari','year'=>'1 Tahun','all'=>'Semua'][$period] }}</strong>
                ke <span class="font-mono text-gray-700">19240787@bsi.ac.id</span>
            </p>
            <p class="text-xs text-gray-400 mt-1">
                <i class="fas fa-clock mr-1"></i>Otomatis: setiap Senin 08:00 (mingguan) &amp; tanggal 1 setiap bulan 08:00 (bulanan)
            </p>
        </div>
        <form action="{{ route('admin.reports.send') }}" method="POST">
            @csrf
            <input type="hidden" name="period" value="{{ $period }}">
            <button type="submit"
                    onclick="return confirm('Kirim laporan periode ini ke 19240787@bsi.ac.id?')"
                    class="flex items-center gap-2 bg-dark-green text-white px-5 py-2.5 rounded-lg hover:bg-nature-green transition font-semibold text-sm">
                <i class="fas fa-paper-plane"></i> Kirim Sekarang
            </button>
        </form>
    </div>
</div>

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-blue-400">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Total Pesanan</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalOrders }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-yellow-400">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Menunggu</p>
        <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $pendingOrders }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-nature-green">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Selesai</p>
        <p class="text-2xl font-bold text-green-600 mt-1">{{ $completedOrders }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-red-400">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Dibatalkan</p>
        <p class="text-2xl font-bold text-red-500 mt-1">{{ $cancelledOrders }}</p>
    </div>
    <div class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-orange-400">
        <p class="text-xs text-gray-500 uppercase tracking-wide">Stok Menipis</p>
        <p class="text-2xl font-bold text-orange-500 mt-1">{{ $lowStock }}</p>
    </div>
    <div class="bg-dark-green text-white rounded-xl p-4 shadow-sm">
        <p class="text-xs text-green-300 uppercase tracking-wide">Pendapatan</p>
        <p class="text-lg font-bold mt-1">@rupiah($totalRevenue)</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

    {{-- Top Products --}}
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-trophy text-yellow-500"></i> Produk Terlaris
        </h3>
        @forelse($topProducts as $i => $item)
            <div class="flex items-center justify-between py-2 {{ !$loop->last ? 'border-b' : '' }}">
                <div class="flex items-center gap-3">
                    <span class="w-6 h-6 bg-gray-100 text-gray-500 rounded-full text-xs flex items-center justify-center font-bold">
                        {{ $i + 1 }}
                    </span>
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ $item->product->name ?? '-' }}</p>
                        <p class="text-xs text-gray-400">Produk ID: <span class="font-mono">{{ $item->product_id }}</span></p>
                    </div>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-nature-green">{{ $item->total_qty }} terjual</p>
                    <p class="text-xs text-gray-400">@rupiah($item->total_revenue)</p>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-sm text-center py-4">Belum ada data penjualan</p>
        @endforelse
    </div>

    {{-- ID Reference Table --}}
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i class="fas fa-id-card text-blue-500"></i> Referensi ID
        </h3>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-2 text-left text-xs text-gray-500 uppercase">Pesanan ID</th>
                        <th class="px-3 py-2 text-left text-xs text-gray-500 uppercase">Pembayaran ID</th>
                        <th class="px-3 py-2 text-left text-xs text-gray-500 uppercase">Pelanggan</th>
                        <th class="px-3 py-2 text-left text-xs text-gray-500 uppercase">Total</th>
                        <th class="px-3 py-2 text-left text-xs text-gray-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50">
                            <td class="px-3 py-3">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="font-mono text-xs text-blue-600 hover:underline">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="px-3 py-3 font-mono text-xs text-purple-600">
                                {{ $order->payment_id ?? '-' }}
                            </td>
                            <td class="px-3 py-3">
                                <p class="font-medium text-gray-800 text-xs">{{ $order->customer_name }}</p>
                            </td>
                            <td class="px-3 py-3 font-semibold text-xs">@rupiah($order->total)</td>
                            <td class="px-3 py-3">
                                <span class="px-2 py-0.5 rounded text-xs font-semibold
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                    @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800 @endif">
                                    @switch($order->status)
                                        @case('pending') Menunggu @break
                                        @case('processing') Diproses @break
                                        @case('shipped') Dikirim @break
                                        @case('delivered') Diterima @break
                                        @case('cancelled') Dibatalkan @break
                                    @endswitch
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-3 py-8 text-center text-gray-400 text-sm">
                                Belum ada pesanan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $orders->links() }}</div>
    </div>
</div>

{{-- Product ID Table --}}
<div class="bg-white rounded-xl shadow-sm p-6">
    <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i class="fas fa-leaf text-nature-green"></i> Daftar Produk ID
    </h3>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">No</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">Produk ID</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">Nama Produk</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">Tipe</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">Harga</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">Stok</th>
                    <th class="px-4 py-2 text-left text-xs text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach(\App\Models\Product::with('category')->latest()->get() as $i => $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3">
                            <span class="font-mono text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded">
                                #{{ $product->id }}
                            </span>
                        </td>
                        <td class="px-4 py-3 font-semibold text-gray-800">{{ $product->name }}</td>
                        <td class="px-4 py-3 text-gray-500 text-xs">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-semibold text-nature-green">@rupiah($product->price)</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold
                                {{ $product->stock > 10 ? 'bg-green-100 text-green-800' : ($product->stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded text-xs font-semibold
                                {{ $product->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-500' }}">
                                {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
