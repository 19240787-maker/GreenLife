@extends('emails.layout')

@section('title', 'Tanda Terima Pesanan - ' . $order->order_number)

@section('content')
<h2>Tanda Terima Pesanan</h2>

<div class="receipt-number">{{ $order->order_number }}</div>

<p>Halo {{ $order->customer_name }},</p>

<p>Terima kasih atas pesanan Anda! Kami telah menerima pesanan tanaman Anda dan sedang menyiapkannya. Berikut adalah rinciannya:</p>

<div class="info-box">
    <strong>Tanggal Pesanan:</strong> {{ $order->created_at->translatedFormat('d F Y') }}<br>
    <strong>Status:</strong> <span class="status-badge status-{{ $order->status }}">
        @if($order->status == 'pending') Menunggu @elseif($order->status == 'processing') Diproses @elseif($order->status == 'shipped') Dikirim @elseif($order->status == 'delivered') Sampai @else {{ ucfirst($order->status) }} @endif
    </span>
</div>

<h3>Informasi Pelanggan</h3>
<table class="table">
    <tr>
        <td><strong>Nama:</strong></td>
        <td>{{ $order->customer_name }}</td>
    </tr>
    <tr>
        <td><strong>Email:</strong></td>
        <td>{{ $order->customer_email }}</td>
    </tr>
    <tr>
        <td><strong>Telepon:</strong></td>
        <td>{{ $order->customer_phone }}</td>
    </tr>
    <tr>
        <td><strong>Alamat Pengiriman:</strong></td>
        <td>{{ $order->shipping_address }}</td>
    </tr>
</table>

<h3>Item Pesanan</h3>
<table class="table">
    <thead>
        <tr>
            <th>Tanaman</th>
            <th>Jumlah</th>
            <th>Harga</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td>
                <strong>{{ $item->product->name }}</strong><br>
                <small style="color: #666;">{{ $item->product->category->name }}</small>
            </td>
            <td>{{ $item->quantity }}</td>
            <td>@rupiah($item->price)</td>
            <td>@rupiah($item->subtotal)</td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="3"><strong>Subtotal:</strong></td>
            <td><strong>@rupiah($order->subtotal)</strong></td>
        </tr>
        <tr>
            <td colspan="3"><strong>Pajak:</strong></td>
            <td><strong>@rupiah($order->tax)</strong></td>
        </tr>
        <tr class="total-row">
            <td colspan="3"><strong>Total:</strong></td>
            <td><strong>@rupiah($order->total)</strong></td>
        </tr>
    </tfoot>
</table>

@if($order->notes)
<div class="info-box">
    <strong>Catatan Pesanan:</strong><br>
    {{ $order->notes }}
</div>
@endif

<h3>Apa Langkah Selanjutnya?</h3>
<ul>
    <li>✅ <strong>Pesanan Diterima:</strong> Pesanan Anda telah masuk ke sistem kami!</li>
    <li>🔄 <strong>Proses:</strong> Kami sedang menyiapkan tanaman Anda dengan hati-hati.</li>
    <li>📦 <strong>Pengiriman:</strong> Tanaman Anda akan dikemas dengan aman.</li>
    <li>🚚 <strong>Pengantaran:</strong> Teman hijau Anda dalam perjalanan menuju rumah baru!</li>
</ul>

<div class="info-box">
    <strong>🌱 Tips Perawatan:</strong> Setelah tanaman sampai, berikan waktu beberapa hari untuk menyesuaikan diri dengan lingkungan barunya sebelum memindahkannya ke pot lain atau lokasi tetap.
</div>

<p>Kami akan mengirimkan pembaruan saat pesanan Anda diproses. Jika ada pertanyaan, jangan ragu untuk menghubungi kami!</p>

<a href="{{ url('/receipts/order/' . $order->order_number) }}" class="button">Lihat Invoice Online</a>
<a href="{{ url('/products') }}" class="button" style="background-color:#145a32;margin-left:8px;">Belanja Tanaman Lagi</a>
@endsection