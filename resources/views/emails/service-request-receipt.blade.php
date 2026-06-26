@extends('emails.layout')

@section('title', 'Konfirmasi Permintaan Layanan - ' . $serviceRequest->request_number)

@section('content')
<h2>Konfirmasi Permintaan Layanan</h2>

<div class="receipt-number">{{ $serviceRequest->request_number }}</div>

<p>Halo {{ $serviceRequest->customer_name }},</p>

<p>Terima kasih atas minat Anda pada layanan instalasi tanaman kami! Kami telah menerima permintaan layanan Anda dan tim kami akan segera menghubungi Anda untuk mendiskusikan rincian lebih lanjut.</p>

<div class="info-box">
    <strong>Tanggal Permintaan:</strong> {{ $serviceRequest->created_at->translatedFormat('d F Y') }}<br>
    <strong>Status:</strong> <span class="status-badge status-{{ $serviceRequest->status }}">
        @if($serviceRequest->status == 'pending') Menunggu @elseif($serviceRequest->status == 'contacted') Dihubungi @elseif($serviceRequest->status == 'scheduled') Dijadwalkan @else {{ ucfirst($serviceRequest->status) }} @endif
    </span>
</div>

<h3>Informasi Kontak</h3>
<table class="table">
    <tr>
        <td><strong>Nama:</strong></td>
        <td>{{ $serviceRequest->customer_name }}</td>
    </tr>
    <tr>
        <td><strong>Email:</strong></td>
        <td>{{ $serviceRequest->customer_email }}</td>
    </tr>
    <tr>
        <td><strong>Telepon:</strong></td>
        <td>{{ $serviceRequest->customer_phone }}</td>
    </tr>
    <tr>
        <td><strong>Alamat Lokasi:</strong></td>
        <td>{{ $serviceRequest->address }}</td>
    </tr>
</table>

<h3>Rincian Layanan</h3>
<table class="table">
    <tr>
        <td><strong>Layanan:</strong></td>
        <td>{{ $serviceRequest->service->name ?? 'Konsultasi Umum' }}</td>
    </tr>
    <tr>
        <td><strong>Tipe Properti:</strong></td>
        <td>{{ $serviceRequest->property_type == 'office' ? 'Kantor' : 'Residensial/Rumah' }}</td>
    </tr>
    @if($serviceRequest->preferred_date)
    <tr>
        <td><strong>Tanggal yang Diinginkan:</strong></td>
        <td>{{ $serviceRequest->preferred_date->translatedFormat('d F Y') }}</td>
    </tr>
    @endif
</table>

@if($serviceRequest->message)
<h3>Pesan Anda</h3>
<div class="info-box">
    {{ $serviceRequest->message }}
</div>
@endif

<h3>Apa Langkah Selanjutnya?</h3>
<ul>
    <li>✅ <strong>Permintaan Diterima:</strong> Kami telah menerima detail layanan Anda!</li>
    <li>📞 <strong>Kontak:</strong> Tim kami akan menghubungi Anda dalam waktu 24 jam.</li>
    <li>📅 <strong>Penjadwalan:</strong> Kami akan mengatur waktu yang tepat untuk konsultasi.</li>
    <li>🌿 <strong>Instalasi:</strong> Penataan profesional untuk ruang hijau Anda.</li>
</ul>

@if($serviceRequest->service)
<div class="info-box">
    <strong>Tentang {{ $serviceRequest->service->name }}:</strong><br>
    {{ $serviceRequest->service->description }}
    
    @if($serviceRequest->service->price)
        <br><br><strong>Harga Mulai:</strong> @rupiah($serviceRequest->service->price)
    @endif
</div>
@endif

<div class="info-box">
    <strong>🌱 Tahukah Anda?</strong> Tanaman dapat meningkatkan kualitas udara hingga 25% dan meningkatkan produktivitas hingga 15% di lingkungan kantor!
</div>

<p>Tim ahli kami sangat bersemangat untuk membantu mengubah ruangan Anda dengan tanaman yang indah dan sehat. Kami akan segera menghubungi Anda!</p>

<a href="http://127.0.0.1:8000/services" class="button">Lihat Layanan Kami</a>
@endsection