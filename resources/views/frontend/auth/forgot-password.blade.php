@extends('layouts.app')

@section('title', 'Lupa Password - GreenLife')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-bold text-dark-green">
                <i class="fas fa-leaf text-nature-green"></i> GreenLife
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-4">Lupa Password</h1>
            <p class="text-gray-500 mt-1 text-sm">Masukkan email Anda untuk menerima kode OTP reset password</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('user.send-reset-otp') }}" method="POST" class="space-y-5">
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

                <button type="submit"
                        class="w-full bg-nature-green text-white py-3 rounded-xl font-semibold hover:bg-dark-green transition text-sm">
                    <i class="fas fa-paper-plane mr-2"></i>Kirim Kode OTP
                </button>
            </form>

            <p class="text-center text-sm text-gray-500 mt-6">
                Ingat password?
                <a href="{{ route('user.login') }}" class="text-nature-green font-semibold hover:underline">Masuk</a>
            </p>
        </div>
    </div>
</div>
@endsection
