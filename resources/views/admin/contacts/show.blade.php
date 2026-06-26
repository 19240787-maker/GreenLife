@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')

@section('content')
<div class="max-w-3xl">

    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('admin.contacts.index') }}" class="text-nature-green hover:text-dark-green flex items-center gap-2 text-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Pesan
        </a>
        <form action="{{ route('admin.contacts.destroy', $contact) }}" method="POST"
              onsubmit="return confirm('Hapus pesan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-red-500 hover:text-red-700 text-sm">
                <i class="fas fa-trash mr-1"></i> Hapus Pesan
            </button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
        {{-- Header --}}
        <div class="bg-dark-green text-white px-8 py-5">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-green-300 text-xs uppercase tracking-widest mb-1">Pesan dari</p>
                    <h2 class="text-xl font-bold">{{ $contact->name }}</h2>
                    <p class="text-green-200 text-sm mt-1">{{ $contact->email }}</p>
                    @if($contact->phone)
                        <p class="text-green-300 text-sm">{{ $contact->phone }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-green-300 text-xs mb-1">{{ $contact->created_at->translatedFormat('d F Y, H:i') }}</p>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($contact->status === 'new') bg-red-400 text-red-900
                        @elseif($contact->status === 'read') bg-blue-400 text-blue-900
                        @else bg-green-400 text-green-900 @endif">
                        @switch($contact->status)
                            @case('new') Baru @break
                            @case('read') Dibaca @break
                            @case('replied') Dibalas @break
                        @endswitch
                    </span>
                </div>
            </div>
        </div>

        <div class="px-8 py-6">
            {{-- Isi Pesan --}}
            <div class="mb-6">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-3 font-semibold">Isi Pesan</p>
                <div class="bg-gray-50 rounded-xl p-5 text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $contact->message }}</div>
            </div>

            {{-- Balas via Email / WA --}}
            <div class="flex flex-wrap gap-3 mb-6 pb-6 border-b">
                <a href="mailto:{{ $contact->email }}?subject=Re: Pesan dari GreenLife"
                   class="bg-dark-green text-white px-5 py-2 rounded-lg text-sm hover:bg-nature-green transition">
                    <i class="fas fa-reply mr-2"></i>Balas via Email
                </a>
                @if($contact->phone)
                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $contact->phone) }}?text=Halo%20{{ urlencode($contact->name) }}%2C%20terima%20kasih%20telah%20menghubungi%20GreenLife."
                       target="_blank"
                       class="bg-green-500 text-white px-5 py-2 rounded-lg text-sm hover:bg-green-600 transition">
                        <i class="fab fa-whatsapp mr-2"></i>Balas via WhatsApp
                    </a>
                @endif
            </div>

            {{-- Update Status --}}
            <div>
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-3 font-semibold">Perbarui Status</p>
                <form action="{{ route('admin.contacts.update-status', $contact) }}" method="POST"
                      class="flex flex-wrap items-center gap-3">
                    @csrf
                    @method('PATCH')
                    <select name="status"
                            class="border rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green">
                        <option value="new"     {{ $contact->status === 'new'     ? 'selected' : '' }}>🔴 Baru</option>
                        <option value="read"    {{ $contact->status === 'read'    ? 'selected' : '' }}>🔵 Dibaca</option>
                        <option value="replied" {{ $contact->status === 'replied' ? 'selected' : '' }}>🟢 Dibalas</option>
                    </select>
                    <button type="submit"
                            class="bg-nature-green text-white px-5 py-2 rounded-lg text-sm hover:bg-dark-green transition">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
