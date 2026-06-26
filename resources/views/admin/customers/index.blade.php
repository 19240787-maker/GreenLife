@extends('layouts.admin')

@section('title', 'Manajemen Customer')
@section('page-title', 'Manajemen Customer')

@section('content')
<div class="mb-6 flex flex-wrap justify-between items-center gap-4">
    <form method="GET" action="{{ route('admin.customers.index') }}" class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
               class="border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green w-64">
        <button type="submit" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">
            <i class="fas fa-search"></i>
        </button>
        @if(request('search'))
            <a href="{{ route('admin.customers.index') }}" class="bg-gray-100 text-gray-600 px-3 py-2 rounded-lg text-sm hover:bg-gray-200 transition">
                <i class="fas fa-times"></i>
            </a>
        @endif
    </form>
    <a href="{{ route('admin.customers.create') }}"
       class="bg-nature-green text-white px-5 py-2 rounded-lg hover:bg-dark-green transition flex items-center gap-2 text-sm">
        <i class="fas fa-user-plus"></i> Tambah Customer
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b">
        <p class="text-sm text-gray-500">Total <strong>{{ $customers->total() }}</strong> customer</p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Nama / ID</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Email</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Alamat</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Bergabung</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($customers as $index => $customer)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-400 text-sm">{{ $customers->firstItem() + $index }}</td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 bg-nature-green/20 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-nature-green font-bold text-sm">{{ strtoupper(substr($customer->name, 0, 1)) }}</span>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $customer->name }}</p>
                                    <p class="font-mono text-xs text-gray-400">{{ $customer->customer_code ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-600">{{ $customer->email }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs truncate">
                            {{ $customer->address ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $customer->created_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.customers.edit', $customer) }}"
                                   class="text-blue-500 hover:text-blue-700 p-1.5 hover:bg-blue-50 rounded transition" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.customers.destroy', $customer) }}" method="POST"
                                      onsubmit="return confirm('Hapus customer {{ addslashes($customer->name) }}? Tindakan ini tidak dapat dibatalkan.')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="text-red-500 hover:text-red-700 p-1.5 hover:bg-red-50 rounded transition" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center text-gray-400">
                            <i class="fas fa-users text-4xl mb-3 block"></i>
                            Belum ada customer
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">{{ $customers->appends(request()->query())->links() }}</div>
@endsection
