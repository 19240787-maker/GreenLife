@extends('layouts.app')

@section('title', 'Reset Password - GreenLife')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center py-12 px-4">
    <div class="w-full max-w-md">

        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-2xl font-bold text-dark-green">
                <i class="fas fa-leaf text-nature-green"></i> GreenLife
            </a>
            <h1 class="text-2xl font-bold text-gray-800 mt-4">Reset Password</h1>
            <p class="text-gray-500 mt-1 text-sm">Masukkan kode OTP dan password baru Anda</p>
        </div>

        <div class="bg-white rounded-2xl shadow-lg p-8">

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    <ul class="space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-200 text-blue-700 px-4 py-3 rounded-lg mb-6 text-sm">
                    <i class="fas fa-info-circle mr-1"></i> {{ session('info') }}
                </div>
            @endif

            <form action="{{ route('user.reset-password.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Kode OTP</label>
                    <input type="text" name="otp" maxlength="6" inputmode="numeric" required autofocus
                           class="w-full border @error('otp') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-3 text-center text-2xl tracking-widest font-mono focus:outline-none focus:ring-2 focus:ring-nature-green"
                           placeholder="000000">
                    @error('otp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter"
                               class="w-full border @error('password') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                        <button type="button" onclick="togglePass('password','eye1')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye1" class="fas fa-eye"></i>
                        </button>
                    </div>
                    @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation" required
                               placeholder="Ulangi password baru"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                        <button type="button" onclick="togglePass('password_confirmation','eye2')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye2" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-nature-green text-white py-3 rounded-xl font-semibold hover:bg-dark-green transition text-sm">
                    <i class="fas fa-key mr-2"></i>Reset Password
                </button>
            </form>
        </div>
    </div>
</div>
<script>
function togglePass(id, iconId) {
    const f = document.getElementById(id), i = document.getElementById(iconId);
    f.type = f.type === 'password' ? 'text' : 'password';
    i.classList.toggle('fa-eye'); i.classList.toggle('fa-eye-slash');
}
</script>
@endsection
