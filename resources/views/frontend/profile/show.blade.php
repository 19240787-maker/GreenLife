@extends('layouts.app')

@section('title', 'Profil Saya - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-10">
    <div class="container mx-auto px-4">
        <h1 class="text-3xl font-bold">Profil Saya</h1>
        <p class="mt-1 text-gray-300">Kelola informasi akun Anda</p>
    </div>
</div>

<div class="container mx-auto px-4 py-10 max-w-3xl">

    {{-- Alert sukses info --}}
    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl flex items-center justify-between">
            <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif

    {{-- Alert sukses password --}}
    @if(session('success_password'))
        <div class="mb-6 bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-xl flex items-center justify-between">
            <span><i class="fas fa-lock mr-2"></i>{{ session('success_password') }}</span>
            <button onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
        </div>
    @endif

    {{-- ── Informasi Profil ── --}}
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8">
        <div class="flex items-center gap-4 mb-6">
            <div class="w-16 h-16 bg-nature-green rounded-full flex items-center justify-center text-white text-2xl font-bold">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        <h3 class="text-lg font-semibold text-dark-green mb-4 border-b pb-2">
            <i class="fas fa-user-edit mr-2"></i>Ubah Informasi Akun
        </h3>

        <form action="{{ route('profile.update-info') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" name="name"
                       value="{{ old('name', $user->name) }}"
                       class="w-full border @error('name') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-nature-green"
                       placeholder="Nama lengkap Anda">
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email"
                       value="{{ old('email', $user->email) }}"
                       class="w-full border @error('email') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-nature-green"
                       placeholder="email@contoh.com">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="3"
                          class="w-full border @error('address') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-nature-green resize-none"
                          placeholder="Masukkan alamat lengkap Anda">{{ old('address', $user->address) }}</textarea>
                @error('address')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="bg-nature-green hover:bg-dark-green text-white font-semibold px-6 py-2.5 rounded-xl transition">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
        </form>
    </div>

    {{-- ── Ganti Password ── --}}
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h3 class="text-lg font-semibold text-dark-green mb-4 border-b pb-2">
            <i class="fas fa-lock mr-2"></i>Ganti Password
        </h3>

        <form action="{{ route('profile.update-password') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                <div class="relative">
                    <input type="password" name="current_password" id="current_password"
                           class="w-full border @error('current_password') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-nature-green"
                           placeholder="••••••••">
                    <button type="button" onclick="togglePassword('current_password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('current_password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                <div class="relative">
                    <input type="password" name="password" id="new_password"
                           class="w-full border @error('password') border-red-400 @else border-gray-300 @enderror rounded-xl px-4 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-nature-green"
                           placeholder="Minimal 8 karakter">
                    <button type="button" onclick="togglePassword('new_password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                <div class="relative">
                    <input type="password" name="password_confirmation" id="confirm_password"
                           class="w-full border border-gray-300 rounded-xl px-4 py-2.5 pr-10 focus:outline-none focus:ring-2 focus:ring-nature-green"
                           placeholder="Ulangi password baru">
                    <button type="button" onclick="togglePassword('confirm_password', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit"
                    class="bg-dark-green hover:bg-nature-green text-white font-semibold px-6 py-2.5 rounded-xl transition">
                <i class="fas fa-key mr-2"></i>Perbarui Password
            </button>
        </form>
    </div>

</div>

<script>
    function togglePassword(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
@endsection
