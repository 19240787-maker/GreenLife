@extends('layouts.admin')

@section('title', 'Permintaan Layanan')
@section('page-title', 'Permintaan Layanan')

@section('content')

{{-- Stats bar --}}
<div class="grid grid-cols-2 md:grid-cols-5 gap-3 mb-6">
    @php
        $statuses = [
            'all'       => ['label' => 'Semua',      'color' => 'gray'],
            'pending'   => ['label' => 'Menunggu',   'color' => 'yellow'],
            'contacted' => ['label' => 'Dihubungi',  'color' => 'blue'],
            'scheduled' => ['label' => 'Dijadwalkan','color' => 'purple'],
            'completed' => ['label' => 'Selesai',    'color' => 'green'],
            'cancelled' => ['label' => 'Dibatalkan', 'color' => 'red'],
        ];
    @endphp
    @foreach($statuses as $key => $stat)
        <a href="{{ route('admin.service-requests.index', $key !== 'all' ? ['status' => $key] : []) }}"
           class="bg-white rounded-xl p-4 shadow-sm border-l-4 border-{{ $stat['color'] }}-400 hover:shadow-md transition
                  {{ request('status') == $key || ($key == 'all' && !request('status')) ? 'ring-2 ring-nature-green ring-offset-1' : '' }}">
            <p class="text-xs text-gray-500">{{ $stat['label'] }}</p>
            <p class="text-2xl font-bold text-gray-800">
                {{ $key === 'all' ? $allCount : \App\Models\ServiceRequest::where('status',$key)->count() }}
            </p>
        </a>
    @endforeach
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">ID Permintaan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Layanan</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tipe Properti</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($requests as $request)
                    <tr class="hover:bg-gray-50 transition">
                        {{-- No. Permintaan --}}
                        <td class="px-5 py-4">
                            <span class="font-mono text-sm font-semibold text-gray-700">
                                {{ $request->request_number }}
                            </span>
                        </td>

                        {{-- Pelanggan --}}
                        <td class="px-5 py-4">
                            <p class="font-semibold text-gray-800">{{ $request->customer_name }}</p>
                            <p class="text-xs text-gray-400">{{ $request->customer_email }}</p>
                        </td>

                        {{-- Layanan --}}
                        <td class="px-5 py-4 text-sm text-gray-700">
                            {{ $request->service->name ?? 'Pertanyaan Umum' }}
                        </td>

                        {{-- Tipe Properti --}}
                        <td class="px-5 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                {{ $request->property_type == 'office' ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $request->property_type == 'office' ? 'Kantor' : 'Residensial' }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td class="px-5 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @switch($request->status)
                                    @case('pending')   bg-yellow-100 text-yellow-800 @break
                                    @case('contacted') bg-blue-100 text-blue-800 @break
                                    @case('scheduled') bg-purple-100 text-purple-800 @break
                                    @case('completed') bg-green-100 text-green-800 @break
                                    @default           bg-red-100 text-red-800
                                @endswitch">
                                @switch($request->status)
                                    @case('pending')   Menunggu @break
                                    @case('contacted') Dihubungi @break
                                    @case('scheduled') Dijadwalkan @break
                                    @case('completed') Selesai @break
                                    @case('cancelled') Dibatalkan @break
                                    @default {{ ucfirst($request->status) }}
                                @endswitch
                            </span>
                        </td>

                        {{-- Tanggal --}}
                        <td class="px-5 py-4 text-sm text-gray-500">
                            {{ $request->created_at->translatedFormat('d M Y') }}
                        </td>

                        {{-- Aksi --}}
                        <td class="px-5 py-4">
                            <a href="{{ route('admin.service-requests.show', $request) }}"
                               class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-sm font-semibold">
                                <i class="fas fa-eye text-xs"></i> Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center text-gray-400">
                            <i class="fas fa-clipboard-list text-4xl mb-3 block"></i>
                            Tidak ada permintaan layanan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $requests->appends(request()->query())->links() }}
</div>
@endsection
