@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="mb-6 flex justify-between items-center">
    <p class="text-gray-600">Kelola akun pengguna dan hak akses</p>
    <a href="{{ route('admin.users.create') }}"
       class="bg-nature-green text-white px-5 py-2 rounded-lg hover:bg-dark-green transition flex items-center gap-2">
        <i class="fas fa-user-plus"></i> Tambah Pengguna
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Role</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Bergabung</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse($users as $index => $user)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-gray-400 text-sm">{{ $users->firstItem() + $index }}</td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 bg-nature-green/20 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-nature-green font-bold text-sm">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-gray-800">{{ $user->name }}</p>
                                @if($user->id === auth()->id())
                                    <span class="text-xs text-blue-500">(Anda)</span>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">{{ $user->email }}</td>
                    <td class="px-6 py-4">
                        @php $role = $user->roles->first(); @endphp
                        @if($role)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($role->name === 'pemilik') bg-purple-100 text-purple-800
                                @elseif($role->name === 'admin') bg-blue-100 text-blue-800
                                @else bg-gray-100 text-gray-700 @endif">
                                @if($role->name === 'pemilik') 👑 Pemilik
                                @elseif($role->name === 'admin') 🛠️ Admin
                                @else 👤 User @endif
                            </span>
                        @else
                            <span class="text-xs text-gray-400">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">
                        {{ $user->created_at->translatedFormat('d M Y') }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="text-blue-500 hover:text-blue-700 p-1.5 hover:bg-blue-50 rounded transition">
                                <i class="fas fa-edit"></i>
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST"
                                      onsubmit="return confirm('Hapus pengguna {{ addslashes($user->name) }}?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-500 hover:text-red-700 p-1.5 hover:bg-red-50 rounded transition">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                        <i class="fas fa-users text-4xl mb-3 block"></i>
                        Belum ada pengguna
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>

{{-- Role Info --}}
<div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-purple-400">
        <div class="flex items-center gap-3 mb-2">
            <span class="text-2xl">👑</span>
            <span class="font-bold text-gray-800">Pemilik</span>
        </div>
        <p class="text-xs text-gray-500">Akses penuh ke semua fitur termasuk manajemen pengguna dan role.</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-blue-400">
        <div class="flex items-center gap-3 mb-2">
            <span class="text-2xl">🛠️</span>
            <span class="font-bold text-gray-800">Admin</span>
        </div>
        <p class="text-xs text-gray-500">Bisa mengelola produk, layanan, transaksi, dan konten toko.</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm border-l-4 border-gray-400">
        <div class="flex items-center gap-3 mb-2">
            <span class="text-2xl">👤</span>
            <span class="font-bold text-gray-800">User</span>
        </div>
        <p class="text-xs text-gray-500">Pelanggan biasa, hanya akses ke halaman frontend toko.</p>
    </div>
</div>
@endsection
