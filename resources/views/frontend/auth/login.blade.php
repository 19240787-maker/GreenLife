@extends('layouts.app')

@section('title', 'Masuk - GreenLife')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">

        {{-- Header --}}
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-bold text-dark-green">
                <i class="fas fa-leaf text-nature-green"></i> GreenLife
            </a>
            <h1 class="text-3xl font-bold text-gray-800 mt-4">Selamat Datang</h1>
            <p class="text-gray-500 mt-1">Masuk untuk melanjutkan belanja tanaman</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    <i class="fas fa-info-circle mr-1"></i> {{ session('info') }}
                </div>
            @endif

            @if(session('otp_required'))
                {{-- Step 2: Verifikasi OTP --}}
                <div class="text-center mb-6">
                    <div class="w-14 h-14 bg-nature-green/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shield-alt text-2xl text-nature-green"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Verifikasi OTP</h2>
                    <p class="text-sm text-gray-500 mt-1">Masukkan kode yang dikirim ke email Anda</p>
                </div>
                <form method="POST" action="{{ route('user.verify-otp') }}">
                    @csrf
                    <div class="mb-5">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Kode OTP (6 digit)</label>
                        <input type="text" name="otp" maxlength="6" autofocus inputmode="numeric" required
                               class="w-full border @error('otp') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-3 text-center text-2xl tracking-widest font-mono focus:outline-none focus:ring-2 focus:ring-nature-green"
                               placeholder="000000">
                        @error('otp')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                            class="w-full bg-nature-green text-white py-3 rounded-xl font-semibold hover:bg-dark-green transition text-sm">
                        <i class="fas fa-check mr-2"></i>Verifikasi & Masuk
                    </button>
                </form>
                <p class="text-center text-xs text-gray-400 mt-4">
                    OTP berlaku <strong>10 menit</strong>. Belum menerima?
                    <a href="{{ route('user.login') }}" class="text-nature-green hover:underline">Coba lagi</a>
                </p>
            @else
                {{-- Step 1: Email + Password --}}
                <form action="{{ route('user.login') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <i class="fas fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   placeholder="email@contoh.com"
                                   class="w-full border rounded-xl pl-10 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green @error('email') border-red-400 @enderror">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" name="password" id="password" required
                                   placeholder="Masukkan password"
                                   class="w-full border rounded-xl pl-10 pr-10 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                            <button type="button" onclick="togglePassword()"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                                <i id="eyeIcon" class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 accent-nature-green">
                            Ingat saya
                        </label>
                        <a href="{{ route('user.forgot-password') }}" class="text-sm text-nature-green hover:underline">
                            Lupa password?
                        </a>
                    </div>

                    <button type="submit"
                            class="w-full bg-nature-green text-white py-3 rounded-xl font-semibold hover:bg-dark-green transition text-sm">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk
                    </button>
                </form>

                <div class="relative my-6">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-xs text-gray-400 bg-white px-3">atau</div>
                </div>

                <p class="text-center text-sm text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('user.register') }}" class="text-nature-green font-semibold hover:underline">
                        Daftar sekarang
                    </a>
                </p>
            @endif
        </div>
    </div>
</div>

<script>
function togglePassword() {
    const field = document.getElementById('password');
    const icon  = document.getElementById('eyeIcon');
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endsection
