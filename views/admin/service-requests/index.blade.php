@extends('layouts.admin')

@section('title', 'Permintaan Layanan')
@section('page-title', 'Permintaan Layanan')

@section('content')
<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left">No. Permintaan</th>
                <th class="px-6 py-3 text-left">Pelanggan</th>
                <th class="px-6 py-3 text-left">Layanan</th>
                <th class="px-6 py-3 text-left">Tipe Properti</th>
                <th class="px-6 py-3 text-left">Status</th>
                <th class="px-6 py-3 text-left">Tanggal</th>
                <th class="px-6 py-3 text-left">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $request)
                <tr class="border-b hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold">{{ $request->request_number }}</td>
                    <td class="px-6 py-4">
                        <div class="font-medium">{{ $request->customer_name }}</div>
                        <div class="text-sm text-gray-500">{{ $request->customer_email }}</div>
                    </td>
                    <td class="px-6 py-4">{{ $request->service->name ?? 'Pertanyaan Umum' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $request->property_type == 'office' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }}">
                            {{ $request->property_type == 'office' ? 'Kantor' : 'Residensial' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold
                            @if($request->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($request->status == 'contacted') bg-blue-100 text-blue-800
                            @elseif($request->status == 'scheduled') bg-purple-100 text-purple-800
                            @elseif($request->status == 'completed') bg-green-100 text-green-800
                            @else bg-red-100 text-red-800
                            @endif">
                            @switch($request->status)
                                @case('pending') Menunggu @break
                                @case('contacted') Dihubungi @break
                                @case('scheduled') Dijadwalkan @break
                                @case('completed') Selesai @break
                                @case('cancelled') Dibatalkan @break
                                @default {{ ucfirst($request->status) }}
                            @endswitch
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $request->created_at->format('d M Y') }}</td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.service-requests.show', $request) }}" class="text-blue-600 hover:text-blue-800 font-medium">
                            <i class="fas fa-eye mr-1"></i> Detail
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">Tidak ada permintaan layanan ditemukan</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $requests->links() }}
</div>
@endsection