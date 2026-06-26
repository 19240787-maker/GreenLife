@extends('emails.layout')

@section('title', 'Kode OTP Login')

@section('content')
<h2>Verifikasi Login Admin</h2>

<p>Halo <strong>{{ $userName }}</strong>,</p>

<p>Anda baru saja mencoba masuk ke panel admin GreenLife. Gunakan kode OTP berikut untuk menyelesaikan proses login:</p>

<div style="text-align: center; margin: 30px 0;">
    <div style="display: inline-block; background: #145a32; color: white; font-size: 36px; font-weight: bold; letter-spacing: 12px; padding: 20px 40px; border-radius: 12px; font-family: monospace;">
        {{ $otp }}
    </div>
</div>

<div class="info-box">
    <strong>⚠️ Penting:</strong>
    <ul style="margin: 8px 0 0 0; padding-left: 20px;">
        <li>Kode ini hanya berlaku selama <strong>5 menit</strong></li>
        <li>Jangan bagikan kode ini kepada siapapun</li>
        <li>Jika Anda tidak melakukan login, abaikan email ini</li>
    </ul>
</div>

<p>Jika Anda tidak merasa melakukan login, segera hubungi administrator.</p>
@endsection
