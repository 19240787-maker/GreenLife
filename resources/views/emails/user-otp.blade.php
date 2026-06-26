@extends('emails.layout')

@section('title', $type === 'reset' ? 'Reset Password' : 'Verifikasi Login')

@section('content')
<h2>{{ $type === 'reset' ? 'Reset Password' : 'Verifikasi Login' }}</h2>

<p>Halo <strong>{{ $userName }}</strong>,</p>

@if($type === 'reset')
    <p>Kami menerima permintaan untuk mereset password akun GreenLife Anda. Gunakan kode OTP berikut:</p>
@else
    <p>Anda baru saja mencoba masuk ke akun GreenLife. Gunakan kode OTP berikut untuk menyelesaikan proses login:</p>
@endif

<div style="text-align: center; margin: 30px 0;">
    <div style="display: inline-block; background: #145a32; color: white; font-size: 36px; font-weight: bold; letter-spacing: 12px; padding: 20px 40px; border-radius: 12px; font-family: monospace;">
        {{ $otp }}
    </div>
</div>

<div class="info-box">
    <strong>⚠️ Penting:</strong>
    <ul style="margin: 8px 0 0 0; padding-left: 20px;">
        <li>Kode ini hanya berlaku selama <strong>10 menit</strong></li>
        <li>Jangan bagikan kode ini kepada siapapun</li>
        @if($type === 'reset')
            <li>Jika Anda tidak meminta reset password, abaikan email ini</li>
        @else
            <li>Jika Anda tidak melakukan login, abaikan email ini</li>
        @endif
    </ul>
</div>
@endsection
