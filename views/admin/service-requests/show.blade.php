@extends('layouts.admin')

@section('title', 'Detail Permintaan Layanan')
@section('page-title', 'Detail Permintaan Layanan')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-xl shadow-lg p-8 mb-6">
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-dark-green">{{ $serviceRequest->request_number }}</h2>
                <p class="text-gray-500">Dikirim pada {{ $serviceRequest->created_at->format('d M Y') }}</p>
            </div>
            <span class="px-4 py-2 rounded-full text-sm font-semibold
                @if($serviceRequest->status == 'pending') bg-yellow-100 text-yellow-800
                @elseif($serviceRequest->status == 'contacted') bg-blue-100 text-blue-800
                @elseif($serviceRequest->status == 'scheduled') bg-purple-100 text-purple-800
                @elseif($serviceRequest->status == 'completed') bg-green-100 text-green-800
                @else bg-red-100 text-red-800
                @endif">
                @switch($serviceRequest->status)
                    @case('pending') Menunggu @break
                    @case('contacted') Dihubungi @break
                    @case('scheduled') Dijadwalkan @break
                    @case('completed') Selesai @break
                    @case('cancelled') Dibatalkan @break
                    @default {{ ucfirst($serviceRequest->status) }}
                @endswitch
            </span>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div>
                <h3 class="font-bold text-lg mb-4">Informasi Pelanggan</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-gray-600 text-sm">Nama</label>
                        <p class="font-semibold">{{ $serviceRequest->customer_name }}</p>
                    </div>
                    <div>
                        <label class="text-gray-600 text-sm">Email</label>
                        <p class="font-semibold">{{ $serviceRequest->customer_email }}</p>
                    </div>
                    <div>
                        <label class="text-gray-600 text-sm">Nomor Telepon</label>
                        <p class="font-semibold">{{ $serviceRequest->customer_phone }}</p>
                    </div>
                </div>
            </div>
            
            <div>
                <h3 class="font-bold text-lg mb-4">Detail Permintaan</h3>
                <div class="space-y-3">
                    <div>
                        <label class="text-gray-600 text-sm">Layanan</label>
                        <p class="font-semibold">{{ $serviceRequest->service->name ?? 'Pertanyaan Umum' }}</p>
                    </div>
                    <div>
                        <label class="text-gray-600 text-sm">Tipe Properti</label>
                        <p class="font-semibold">{{ $serviceRequest->property_type == 'office' ? 'Kantor' : 'Residensial' }}</p>
                    </div>
                    @if($serviceRequest->preferred_date)
                        <div>
                            <label class="text-gray-600 text-sm">Tanggal yang Diinginkan</label>
                            <p class="font-semibold">{{ $serviceRequest->preferred_date->format('d M Y') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="mb-6">
            <h3 class="font-bold text-lg mb-2">Alamat</h3>
            <p class="text-gray-700">{{ $serviceRequest->address }}</p>
        </div>
        
        @if($serviceRequest->message)
            <div class="mb-6">
                <h3 class="font-bold text-lg mb-2">Pesan</h3>
                <p class="text-gray-700 bg-gray-50 p-4 rounded-lg italic">"{{ $serviceRequest->message }}"</p>
            </div>
        @endif
        
        <div class="border-t pt-6">
            <h3 class="font-bold text-lg mb-4">Perbarui Status</h3>
            <form action="{{ route('admin.service-requests.update-status', $serviceRequest) }}" method="POST" class="flex items-center space-x-4">
                @csrf
                @method('PATCH')
                
                <select name="status" class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                    <option value="pending" {{ $serviceRequest->status == 'pending' ? 'selected' : '' }}>Menunggu (Pending)</option>
                    <option value="contacted" {{ $serviceRequest->status == 'contacted' ? 'selected' : '' }}>Sudah Dihubungi</option>
                    <option value="scheduled" {{ $serviceRequest->status == 'scheduled' ? 'selected' : '' }}>Dijadwalkan</option>
                    <option value="completed" {{ $serviceRequest->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ $serviceRequest->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                
                <button type="submit" class="bg-nature-green text-white px-6 py-2 rounded-lg hover:bg-dark-green transition">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>
    
    <a href="{{ route('admin.service-requests.index') }}" class="text-nature-green hover:text-dark-green inline-flex items-center">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Permintaan
    </a>
</div>
@endsection