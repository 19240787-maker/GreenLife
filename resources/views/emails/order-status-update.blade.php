@extends('emails.layout')

@section('title', 'Pembaruan Pesanan - ' . $order->order_number)

@section('content')
<h2>Pembaruan Status Pesanan</h2>

<div class="receipt-number">{{ $order->order_number }}</div>

<p>Halo {{ $order->customer_name }},</p>

@if($order->status === 'cancelled')
<p>Kami ingin memberitahu Anda bahwa ada pembaruan terkait pesanan Anda.</p>
@else
<p>Kabar baik! Status pesanan Anda telah diperbarui.</p>
@endif

<div class="info-box">
    <strong>Status Baru:</strong> <span class="status-badge status-{{ $order->status }}">
        @if($order->status == 'processing') Diproses @elseif($order->status == 'shipped') Dikirim @elseif($order->status == 'delivered') Sampai @elseif($order->status == 'cancelled') Dibatalkan @else {{ ucfirst($order->status) }} @endif
    </span>
    @if($previousStatus)
        <br><strong>Status Sebelumnya:</strong> <span class="status-badge status-{{ $previousStatus }}">
            @if($previousStatus == 'pending') Menunggu @elseif($previousStatus == 'processing') Diproses @elseif($previousStatus == 'shipped') Dikirim @else {{ ucfirst($previousStatus) }} @endif
        </span>
    @endif
    <br><strong>Diperbarui pada:</strong> {{ now()->translatedFormat('d F Y \p\u\k\u\l H:i') }}
</div>

@if($order->status === 'processing')
    <h3>🔄 Pesanan Anda Sedang Diproses</h3>
    <p>Tim kami sedang menyiapkan tanaman Anda dengan hati-hati untuk pengiriman. Kami memastikan setiap tanaman sehat dan dikemas dengan benar agar aman sampai tujuan.</p>
    
    <div class="info-box">
        <strong>Apa yang kami lakukan:</strong>
        <ul>
            <li>Memeriksa kualitas setiap tanaman</li>
            <li>Menyiapkan pengemasan yang aman</li>
            <li>Menyertakan panduan perawatan</li>
        </ul>
    </div>

@elseif($order->status === 'shipped')
    <h3>📦 Pesanan Anda Telah Dikirim!</h3>
    <p>Tanaman Anda sedang dalam perjalanan! Kami telah mengemasnya dengan sangat hati-hati untuk memastikan mereka tiba dalam kondisi sempurna.</p>
    
    <div class="info-box">
        <strong>Informasi Pengiriman:</strong><br>
        Tanaman Anda dikirim ke alamat:<br>
        {{ $order->shipping_address }}
    </div>
    
    <div class="info-box">
        <strong>🌱 Tips Perawatan Saat Tiba:</strong>
        <ul>
            <li>Buka kemasan tanaman segera setelah tiba</li>
            <li>Berikan air jika tanah terasa kering</li>
            <li>Letakkan di tempat dengan cahaya tidak langsung untuk beberapa hari pertama</li>
            <li>Biarkan tanaman menyesuaikan diri sebelum dipindahkan ke pot baru</li>
        </ul>
    </div>

@elseif($order->status === 'delivered')
    <h3>🎉 Pesanan Anda Telah Sampai!</h3>
    <p>Tanaman cantik Anda telah tiba! Kami harap Anda menyukai teman hijau baru Anda.</p>
    
    <div class="info-box">
        <strong>🌿 Sambut Tanaman Baru Anda:</strong>
        <ul>
            <li>Buka kemasan dengan hati-hati dan periksa setiap tanaman</li>
            <li>Siram sedikit jika tanah terasa kering</li>
            <li>Cari tempat yang sempurna dengan cahaya yang sesuai</li>
            <li>Baca instruksi perawatan yang disertakan</li>
        </ul>
    </div>
    
    <p>Jika Anda memiliki pertanyaan tentang perawatan tanaman atau menemukan masalah, silakan hubungi kami dalam waktu 48 jam.</p>
    
    <a href="{{ url('/products') }}" class="button">Belanja Tanaman Lagi</a>

@elseif($order->status === 'cancelled')
    <h3>❌ Pesanan Dibatalkan</h3>
    <p>Pesanan Anda telah dibatalkan. Jika pembatalan ini tidak diharapkan, silakan segera hubungi kami.</p>
    
    <div class="info-box">
        <strong>Butuh Bantuan?</strong><br>
        Jika Anda memiliki pertanyaan mengenai pembatalan ini atau butuh bantuan dengan pesanan baru, tim kami siap membantu.
    </div>

@endif

<h3>Ringkasan Pesanan</h3>
<table class="table">
    <tr>
        <td><strong>Nomor Pesanan:</strong></td>
        <td>{{ $order->order_number }}</td>
    </tr>
    <tr>
        <td><strong>Tanggal Pesanan:</strong></td>
        <td>{{ $order->created_at->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <td><strong>Total Pembayaran:</strong></td>
        <td><strong>@rupiah($order->total)</strong></td>
    </tr>
    <tr>
        <td><strong>Jumlah Item:</strong></td>
        <td>{{ $order->items->count() }} tanaman</td>
    </tr>
</table>

<p>Terima kasih telah memilih GreenLife untuk kebutuhan tanaman Anda!</p>
@endsection