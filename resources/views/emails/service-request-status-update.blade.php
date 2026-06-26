@extends('emails.layout')

@section('title', 'Pembaruan Permintaan Layanan - ' . $serviceRequest->request_number)

@section('content')
<h2>Pembaruan Permintaan Layanan</h2>

<div class="receipt-number">{{ $serviceRequest->request_number }}</div>

<p>Halo {{ $serviceRequest->customer_name }},</p>

<p>Kami memiliki pembaruan mengenai permintaan layanan Anda!</p>

<div class="info-box">
    <strong>Status Baru:</strong> <span class="status-badge status-{{ $serviceRequest->status }}">
        @if($serviceRequest->status == 'contacted') Dihubungi @elseif($serviceRequest->status == 'scheduled') Dijadwalkan @elseif($serviceRequest->status == 'completed') Selesai @elseif($serviceRequest->status == 'cancelled') Dibatalkan @else {{ ucfirst($serviceRequest->status) }} @endif
    </span>
    @if($previousStatus)
        <br><strong>Status Sebelumnya:</strong> <span class="status-badge status-{{ $previousStatus }}">
            @if($previousStatus == 'pending') Menunggu @elseif($previousStatus == 'contacted') Dihubungi @elseif($previousStatus == 'scheduled') Dijadwalkan @else {{ ucfirst($previousStatus) }} @endif
        </span>
    @endif
    <br><strong>Diperbarui pada:</strong> {{ now()->translatedFormat('d F Y \p\u\k\u\l H:i') }}
</div>

@if($serviceRequest->status === 'contacted')
    <h3>📞 Kami Telah Menghubungi Anda!</h3>
    <p>Tim kami telah mencoba menghubungi Anda terkait permintaan layanan Anda. Jika Anda tidak sempat mengangkat telepon, kami akan mencoba menghubungi Anda kembali segera.</p>
    
    <div class="info-box">
        <strong>Langkah Selanjutnya:</strong>
        <ul>
            <li>Kami akan menelepon Anda di nomor {{ $serviceRequest->customer_phone }}</li>
            <li>Kami akan mendiskusikan kebutuhan spesifik Anda</li>
            <li>Kami akan menjadwalkan waktu konsultasi yang sesuai</li>
        </ul>
    </div>
    
    <p>Jika Anda ingin menghubungi kami secara langsung, silakan hubungi di +1 234 567 890.</p>

@elseif($serviceRequest->status === 'scheduled')
    <h3>📅 Layanan Dijadwalkan!</h3>
    <p>Kabar baik! Kami telah menjadwalkan layanan instalasi tanaman Anda.</p>
    
    <div class="info-box">
        <strong>Rincian Layanan:</strong><br>
        <strong>Layanan:</strong> {{ $serviceRequest->service->name ?? 'Instalasi Tanaman' }}<br>
        <strong>Lokasi:</strong> {{ $serviceRequest->address }}<br>
        @if($serviceRequest->preferred_date)
            <strong>Tanggal Terjadwal:</strong> {{ $serviceRequest->preferred_date->translatedFormat('d F Y') }}
        @endif
    </div>
    
    <div class="info-box">
        <strong>🌿 Tips Persiapan:</strong>
        <ul>
            <li>Bersihkan area yang akan diinstalasi</li>
            <li>Pastikan akses masuk mudah bagi tim kami</li>
            <li>Pertimbangkan akses cahaya dan air di lokasi</li>
            <li>Pikirkan preferensi tanaman yang Anda inginkan</li>
        </ul>
    </div>
    
    <p>Tim profesional kami akan datang dengan semua peralatan yang diperlukan serta tanaman sehat yang dipilih khusus untuk ruangan Anda.</p>

@elseif($serviceRequest->status === 'completed')
    <h3>🎉 Layanan Selesai!</h3>
    <p>Instalasi tanaman Anda telah selesai dilakukan! Kami harap Anda menyukai ruang hijau baru Anda.</p>
    
    <div class="info-box">
        <strong>✅ Apa yang Telah Kami Kerjakan:</strong>
        <ul>
            <li>Instalasi tanaman profesional</li>
            <li>Penempatan optimal untuk kesehatan tanaman</li>
            <li>Penyusunan sistem yang diperlukan (jika ada)</li>
            <li>Pemberian instruksi perawatan</li>
        </ul>
    </div>
    
    <div class="info-box">
        <strong>🌱 Perawatan Berkelanjutan:</strong>
        <ul>
            <li>Ikuti instruksi perawatan yang telah diberikan</li>
            <li>Pantau tanaman selama beberapa minggu pertama</li>
            <li>Hubungi kami jika Anda menemui masalah</li>
            <li>Nikmati ruang hijau baru Anda yang asri!</li>
        </ul>
    </div>
    
    <p>Terima kasih telah memilih GreenLife! Kami sangat senang mendengar pengalaman Anda dan melihat foto-foto tanaman baru Anda.</p>
    
    <a href="http://127.0.0.1:8000/contact" class="button">Bagikan Ulasan Anda</a>

@elseif($serviceRequest->status === 'cancelled')
    <h3>❌ Permintaan Layanan Dibatalkan</h3>
    <p>Permintaan layanan Anda telah dibatalkan. Jika pembatalan ini tidak diharapkan, silakan segera hubungi kami.</p>
    
    <div class="info-box">
        <strong>Ingin Menjadwalkan Ulang?</strong><br>
        Jika Anda ingin menjadwalkan ulang atau memiliki pertanyaan tentang pembatalan ini, tim kami siap membantu Anda.
    </div>
    
    <a href="http://127.0.0.1:8000/services" class="button">Ajukan Layanan Baru</a>

@endif

<h3>Ringkasan Permintaan</h3>
<table class="table">
    <tr>
        <td><strong>Nomor Permintaan:</strong></td>
        <td>{{ $serviceRequest->request_number }}</td>
    </tr>
    <tr>
        <td><strong>Tanggal Permintaan:</strong></td>
        <td>{{ $serviceRequest->created_at->translatedFormat('d F Y') }}</td>
    </tr>
    <tr>
        <td><strong>Jenis Layanan:</strong></td>
        <td>{{ $serviceRequest->service->name ?? 'Konsultasi Umum' }}</td>
    </tr>
    <tr>
        <td><strong>Tipe Properti:</strong></td>
        <td>{{ $serviceRequest->property_type == 'office' ? 'Kantor' : 'Residensial/Rumah' }}</td>
    </tr>
</table>

<p>Terima kasih telah memilih GreenLife untuk kebutuhan instalasi tanaman Anda!</p>
@endsection