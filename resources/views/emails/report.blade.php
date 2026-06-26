@extends('emails.layout')

@section('title', 'Laporan GreenLife - ' . $periodLabel)

@section('content')
<h2 style="color:#145a32;">📊 Laporan Penjualan</h2>

<div class="receipt-number">{{ $reportId }}</div>

<p>Halo Pemilik GreenLife,</p>
<p>Berikut adalah ringkasan laporan penjualan untuk periode <strong>{{ $periodLabel }}</strong>, dikirim pada <strong>{{ now()->translatedFormat('d F Y, H:i') }} WIB</strong>.</p>

{{-- Ringkasan Stats --}}
<h3 style="color:#145a32; border-bottom:2px solid #2ecc71; padding-bottom:8px;">Ringkasan</h3>
<table class="table">
    <tr>
        <td>📦 Total Pesanan</td>
        <td><strong>{{ $stats['total_orders'] }}</strong></td>
    </tr>
    <tr>
        <td>⏳ Menunggu Diproses</td>
        <td><strong style="color:#856404;">{{ $stats['pending_orders'] }}</strong></td>
    </tr>
    <tr>
        <td>✅ Selesai / Diterima</td>
        <td><strong style="color:#155724;">{{ $stats['completed_orders'] }}</strong></td>
    </tr>
    <tr>
        <td>❌ Dibatalkan</td>
        <td><strong style="color:#721c24;">{{ $stats['cancelled_orders'] }}</strong></td>
    </tr>
    <tr>
        <td>🌿 Total Produk Aktif</td>
        <td><strong>{{ $stats['total_products'] }}</strong></td>
    </tr>
    <tr>
        <td>⚠️ Stok Hampir Habis (&lt;5)</td>
        <td><strong style="color:#856404;">{{ $stats['low_stock'] }}</strong></td>
    </tr>
    <tr style="background-color:#2ecc71; color:white;">
        <td><strong>💰 Total Pendapatan</strong></td>
        <td><strong>Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</strong></td>
    </tr>
</table>

{{-- Produk Terlaris --}}
@if($topProducts->count() > 0)
<h3 style="color:#145a32; border-bottom:2px solid #2ecc71; padding-bottom:8px;">🏆 Produk Terlaris</h3>
<table class="table">
    <thead>
        <tr>
            <th>#</th>
            <th>Produk</th>
            <th>Terjual</th>
            <th>Pendapatan</th>
        </tr>
    </thead>
    <tbody>
        @foreach($topProducts as $i => $item)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td><strong>{{ $item->product->name ?? '-' }}</strong></td>
            <td>{{ $item->total_qty }} unit</td>
            <td>Rp {{ number_format($item->total_revenue, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

{{-- Pesanan Terbaru --}}
@if($recentOrders->count() > 0)
<h3 style="color:#145a32; border-bottom:2px solid #2ecc71; padding-bottom:8px;">📋 10 Pesanan Terbaru</h3>
<table class="table">
    <thead>
        <tr>
            <th>No. Pesanan</th>
            <th>Pelanggan</th>
            <th>Total</th>
            <th>Status</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($recentOrders as $order)
        <tr>
            <td><span style="font-family:monospace; font-size:12px; color:#0066cc;">{{ $order->order_number }}</span></td>
            <td>{{ $order->customer_name }}</td>
            <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
            <td>
                @switch($order->status)
                    @case('pending') <span style="color:#856404;">Menunggu</span> @break
                    @case('processing') <span style="color:#004085;">Diproses</span> @break
                    @case('shipped') <span style="color:#383d41;">Dikirim</span> @break
                    @case('delivered') <span style="color:#155724;">Diterima</span> @break
                    @case('cancelled') <span style="color:#721c24;">Dibatalkan</span> @break
                    @default {{ ucfirst($order->status) }}
                @endswitch
            </td>
            <td style="font-size:12px; color:#666;">{{ $order->created_at->format('d/m/Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endif

<div class="info-box">
    <strong>📅 Periode Laporan:</strong> {{ $periodLabel }}<br>
    <strong>🔖 ID Laporan:</strong> <span style="font-family:monospace;">{{ $reportId }}</span><br>
    <strong>🕐 Dikirim:</strong> {{ now()->translatedFormat('d F Y, H:i') }} WIB
</div>

<a href="{{ url('/admin/reports') }}" class="button">Lihat Laporan Lengkap di Dashboard</a>

<p style="color:#999; font-size:12px; margin-top:20px;">
    Laporan ini dikirim secara otomatis oleh sistem GreenLife. Untuk melihat detail lengkap, silakan login ke panel admin.
</p>
@endsection
