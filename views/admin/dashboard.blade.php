@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Produk</p>
                <p class="text-3xl font-bold text-dark-green">{{ $stats['total_products'] }}</p>
            </div>
            <div class="bg-nature-green/10 w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-leaf text-3xl text-nature-green"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Pesanan</p>
                <p class="text-3xl font-bold text-dark-green">{{ $stats['total_orders'] }}</p>
                <p class="text-sm text-orange-600">{{ $stats['pending_orders'] }} tertunda</p>
            </div>
            <div class="bg-blue-100 w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-cart text-3xl text-blue-600"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Permintaan Layanan</p>
                <p class="text-3xl font-bold text-dark-green">{{ $stats['total_service_requests'] }}</p>
                <p class="text-sm text-orange-600">{{ $stats['pending_requests'] }} tertunda</p>
            </div>
            <div class="bg-purple-100 w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-clipboard-list text-3xl text-purple-600"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-gradient-to-r from-nature-green to-dark-green text-white rounded-xl shadow-lg p-6 mb-8">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-white/80 text-sm">Total Pendapatan</p>
            <p class="text-4xl font-bold">@rupiah($stats['total_revenue'])</p>
        </div>
        <div class="bg-white/20 w-16 h-16 rounded-full flex items-center justify-center">
            <span class="text-2xl font-bold">Rp</span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold mb-4">Pesanan Bulanan</h3>
        <canvas id="ordersChart"></canvas>
    </div>
    
    <div class="bg-white rounded-xl shadow-lg p-6">
        <h3 class="text-xl font-bold mb-4">Aktivitas Terbaru</h3>
        <div class="space-y-3">
            @foreach($recentOrders->take(5) as $order)
                <div class="flex items-center justify-between border-b pb-2">
                    <div>
                        <p class="font-semibold">{{ $order->order_number }}</p>
                        <p class="text-sm text-gray-500">{{ $order->customer_name }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'delivered') bg-green-100 text-green-800
                        @else bg-blue-100 text-blue-800
                        @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-lg p-6 mb-8">
    <h3 class="text-xl font-bold mb-4">Pesanan Terbaru</h3>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left">No. Pesanan</th>
                    <th class="px-4 py-3 text-left">Pelanggan</th>
                    <th class="px-4 py-3 text-left">Total</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-left">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">{{ $order->customer_name }}</td>
                        <td class="px-4 py-3">@rupiah($order->total)</td>
                        <td class="px-4 py-3">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                @else bg-blue-100 text-blue-800
                                @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $order->created_at->format('d M Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada pesanan</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('ordersChart');
        if (ctx) {
            const ordersChart = new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    // Gunakan tanda kutip untuk membungkus tag Blade agar VS Code tidak bingung
                    labels: {!! json_encode($monthlyOrders->pluck('month')) !!},
                    datasets: [{
                        label: 'Pesanan',
                        data: {!! json_encode($monthlyOrders->pluck('count')) !!},
                        borderColor: '#2ecc71',
                        backgroundColor: 'rgba(46, 204, 113, 0.1)',
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }
    });
</script>
@endpush