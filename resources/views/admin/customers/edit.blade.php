@extends('layouts.admin')

@section('title', 'Edit Customer - ' . $user->name)
@section('page-title', 'Edit Customer')

@section('content')
<div class="max-w-lg">
    <a href="{{ route('admin.customers.index') }}" class="text-nature-green hover:text-dark-green text-sm flex items-center gap-2 mb-6">
        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Customer
    </a>

    <div class="bg-white rounded-xl shadow-lg p-8">
        {{-- Info customer --}}
        <div class="flex items-center gap-3 mb-6 pb-6 border-b">
            <div class="w-12 h-12 bg-nature-green/20 rounded-full flex items-center justify-center flex-shrink-0">
                <span class="text-nature-green font-bold text-lg">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
            </div>
            <div>
                <p class="font-bold text-gray-800">{{ $user->name }}</p>
                <p class="text-sm text-gray-500">Bergabung {{ $user->created_at->translatedFormat('d F Y') }}</p>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
                <ul class="space-y-1 list-disc list-inside">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.customers.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full border @error('name') border-red-400 @else border-gray-300 @enderror rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full border @error('email') border-red-400 @else border-gray-300 @enderror rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Alamat</label>
                <textarea name="address" rows="2"
                          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green resize-none"
                          placeholder="Alamat lengkap (opsional)">{{ old('address', $user->address) }}</textarea>
            </div>

            <div class="border-t pt-5">
                <p class="text-sm font-semibold text-gray-700 mb-3">Ganti Password <span class="text-xs font-normal text-gray-400">(kosongkan jika tidak ingin diubah)</span></p>
                <div class="space-y-4">
                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder="Password baru (min. 8 karakter)"
                               class="w-full border @error('password') border-red-400 @else border-gray-300 @enderror rounded-lg px-4 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                        <button type="button" onclick="toggle('password','eye1')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye1" class="fas fa-eye"></i>
                        </button>
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div class="relative">
                        <input type="password" name="password_confirmation" id="confirm" placeholder="Konfirmasi password baru"
                               class="w-full border border-gray-300 rounded-lg px-4 py-2.5 pr-10 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                        <button type="button" onclick="toggle('confirm','eye2')"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600">
                            <i id="eye2" class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="bg-nature-green text-white px-6 py-2.5 rounded-lg hover:bg-dark-green transition text-sm font-semibold">
                    <i class="fas fa-save mr-2"></i>Simpan Perubahan
                </button>
                <a href="{{ route('admin.customers.index') }}"
                   class="border border-gray-300 text-gray-600 px-6 py-2.5 rounded-lg hover:bg-gray-50 transition text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
<script>
function toggle(id, iconId) {
    const f = document.getElementById(id), i = document.getElementById(iconId);
    f.type = f.type === 'password' ? 'text' : 'password';
    i.classList.toggle('fa-eye'); i.classList.toggle('fa-eye-slash');
}
</script>
@endsection
