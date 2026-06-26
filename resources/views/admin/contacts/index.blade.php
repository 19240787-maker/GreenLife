@extends('layouts.admin')

@section('title', 'Pesan Kontak')
@section('page-title', 'Pesan Masuk')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
    <a href="{{ route('admin.contacts.index') }}"
       class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-gray-400 hover:shadow-md transition {{ !request('status') ? 'ring-2 ring-nature-green ring-offset-1' : '' }}">
        <p class="text-xs text-gray-500">Semua</p>
        <p class="text-2xl font-bold text-gray-800">{{ $counts['all'] }}</p>
    </a>
    <a href="{{ route('admin.contacts.index', ['status' => 'new']) }}"
       class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-red-400 hover:shadow-md transition {{ request('status') == 'new' ? 'ring-2 ring-nature-green ring-offset-1' : '' }}">
        <p class="text-xs text-gray-500">Baru</p>
        <p class="text-2xl font-bold text-red-600">{{ $counts['new'] }}</p>
    </a>
    <a href="{{ route('admin.contacts.index', ['status' => 'read']) }}"
       class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-blue-400 hover:shadow-md transition {{ request('status') == 'read' ? 'ring-2 ring-nature-green ring-offset-1' : '' }}">
        <p class="text-xs text-gray-500">Dibaca</p>
        <p class="text-2xl font-bold text-blue-600">{{ $counts['read'] }}</p>
    </a>
    <a href="{{ route('admin.contacts.index', ['status' => 'replied']) }}"
       class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-green-400 hover:shadow-md transition {{ request('status') == 'replied' ? 'ring-2 ring-nature-green ring-offset-1' : '' }}">
        <p class="text-xs text-gray-500">Dibalas</p>
        <p class="text-2xl font-bold text-green-600">{{ $counts['replied'] }}</p>
    </a>
</div>

{{-- Search --}}
<div class="bg-white rounded-xl shadow-sm p-4 mb-6">
    <form method="GET" action="{{ route('admin.contacts.index') }}" class="flex gap-3 items-end flex-wrap">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div class="flex-1 min-w-48">
            <label class="block text-xs text-gray-500 mb-1 font-semibold uppercase tracking-wide">Cari</label>
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Nama, email, atau isi pesan..."
                   class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        <button type="submit" class="bg-nature-green text-white px-4 py-2 rounded-lg text-sm hover:bg-dark-green transition">
            <i class="fas fa-search mr-1"></i> Cari
        </button>
        @if(request()->hasAny(['search','status']))
            <a href="{{ route('admin.contacts.index') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm hover:bg-gray-300 transition">
                <i class="fas fa-times mr-1"></i> Reset
            </a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="px-6 py-4 border-b flex justify-between items-center">
        <p class="text-sm text-gray-500">
            Menampilkan <strong>{{ $contacts->count() }}</strong> dari <strong>{{ $contacts->total() }}</strong> pesan
        </p>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID Kontak</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pengirim</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pesan</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($contacts as $contact)
                    <tr class="hover:bg-gray-50 transition {{ $contact->status === 'new' ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4">
                            <span class="font-mono text-xs font-semibold text-dark-green bg-green-50 px-2 py-1 rounded">
                                {{ $contact->contact_number ?? '-' }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if($contact->status === 'new')
                                    <span class="w-2 h-2 bg-red-500 rounded-full flex-shrink-0"></span>
                                @else
                                    <span class="w-2 h-2 bg-gray-300 rounded-full flex-shrink-0"></span>
                                @endif
                                <div>
                                    <p class="font-semibold text-gray-800 {{ $contact->status === 'new' ? 'font-bold' : '' }}">
                                        {{ $contact->name }}
                                    </p>
                                    <p class="text-xs text-gray-500">{{ $contact->email }}</p>
                                    @if($contact->phone)
                                        <p class="text-xs text-gray-400">{{ $contact->phone }}</p>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm text-gray-700 max-w-xs truncate">{{ $contact->message }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($contact->status === 'new') bg-red-100 text-red-800
                                @elseif($contact->status === 'read') bg-blue-100 text-blue-800
                                @else bg-green-100 text-green-800 @endif">
                                @switch($contact->status)
                                    @case('new') Baru @break
                                    @case('read') Dibaca @break
                                    @case('replied') Dibalas @break
                                @endswitch
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">
                            {{ $contact->created_at->translatedFormat('d M Y, H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.contacts.show', $contact) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    <i class="fas fa-eye mr-1"></i>Lihat
                                </a>
                                <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
                                      onsubmit="return confirm('Hapus pesan ini?')" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center text-gray-400">
                            <i class="fas fa-inbox text-4xl mb-3 block"></i>
                            Tidak ada pesan masuk
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $contacts->appends(request()->query())->links() }}
</div>
@endsection
