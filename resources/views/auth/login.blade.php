<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - GreenLife</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { 'nature-green': '#2ecc71', 'dark-green': '#145a32' } } }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-nature-green to-dark-green min-h-screen flex items-center justify-center">
    <div class="w-full max-w-md">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-white rounded-full mb-4">
                <i class="fas fa-leaf text-4xl text-nature-green"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">GreenLife Admin</h1>
            <p class="text-white/80 mt-1 text-sm">Khusus Admin & Pemilik</p>
        </div>

        <div class="bg-white rounded-2xl shadow-2xl p-8">
            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 px-4 py-3 rounded-lg mb-5 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            @if(session('info'))
                <div class="bg-blue-50 border border-blue-300 text-blue-700 px-4 py-3 rounded-lg mb-5 text-sm">
                    <i class="fas fa-info-circle mr-2"></i>{{ session('info') }}
                </div>
            @endif

            @if(session('otp_required'))
                {{-- Step 2: OTP --}}
                <div class="text-center mb-6">
                    <div class="w-14 h-14 bg-nature-green/10 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-shield-alt text-2xl text-nature-green"></i>
                    </div>
                    <h2 class="text-xl font-bold text-gray-800">Verifikasi OTP</h2>
                    <p class="text-sm text-gray-500 mt-1">Kode OTP telah dikirim ke email Anda</p>
                </div>
                <form method="POST" action="{{ route('admin.otp.verify') }}">
                    @csrf
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-key text-nature-green mr-2"></i>Kode OTP (6 digit)
                        </label>
                        <input type="text" name="otp" required maxlength="6" autofocus
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-nature-green text-center text-2xl tracking-widest font-mono"
                               placeholder="000000">
                    </div>
                    <button type="submit"
                            class="w-full bg-nature-green text-white py-3 rounded-lg font-semibold hover:bg-dark-green transition">
                        <i class="fas fa-check mr-2"></i>Verifikasi
                    </button>
                </form>
                <p class="text-center text-sm text-gray-500 mt-4">
                    OTP berlaku selama <strong>5 menit</strong>
                </p>
            @else
                {{-- Step 1: Email + Password --}}
                <h2 class="text-xl font-bold text-gray-800 mb-6">Masuk ke Panel Admin</h2>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-envelope text-nature-green mr-2"></i>Email
                        </label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-nature-green"
                               placeholder="email@greenlife.com">
                    </div>
                    <div class="mb-5">
                        <label class="block text-gray-700 font-semibold mb-2">
                            <i class="fas fa-lock text-nature-green mr-2"></i>Password
                        </label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-nature-green"
                               placeholder="Password">
                    </div>
                    <div class="mb-6 flex items-center gap-2">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 accent-nature-green">
                        <label for="remember" class="text-gray-700 text-sm">Ingat saya</label>
                    </div>
                    <button type="submit"
                            class="w-full bg-nature-green text-white py-3 rounded-lg font-semibold hover:bg-dark-green transition flex items-center justify-center gap-2">
                        <i class="fas fa-sign-in-alt"></i> Masuk
                    </button>
                </form>
            @endif

            <div class="mt-6 pt-5 border-t text-center">
                <p class="text-sm text-gray-500 mb-2">Bukan admin/pemilik?</p>
                <a href="{{ route('user.login') }}"
                   class="text-nature-green font-semibold hover:text-dark-green text-sm">
                    <i class="fas fa-user mr-1"></i>Login sebagai Pembeli
                </a>
            </div>
        </div>

        <div class="text-center mt-6">
            <a href="{{ route('home') }}" class="text-white/80 hover:text-white text-sm transition">
                <i class="fas fa-arrow-left mr-1"></i>Kembali ke Website
            </a>
        </div>
    </div>
</body>
</html>
