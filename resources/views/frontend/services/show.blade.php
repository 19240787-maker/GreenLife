@extends('layouts.app')

@section('title', $service->name . ' - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">{{ $service->name }}</h1>
        <p class="mt-2 opacity-80">Detail layanan instalasi profesional</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="flex flex-col lg:flex-row gap-8">

        <div class="lg:w-2/3">
            <div class="rounded-2xl overflow-hidden shadow-lg mb-8">
                @if($service->image)
                    <img src="{{ asset('storage/' . $service->image) }}" class="w-full h-96 object-cover" alt="{{ $service->name }}">
                @else
                    <div class="w-full h-96 bg-gradient-to-br from-nature-green/20 to-dark-green/20 flex items-center justify-center">
                        <i class="fas fa-seedling text-8xl text-nature-green/40"></i>
                    </div>
                @endif
            </div>

            <div class="prose max-w-none mb-12">
                <h2 class="text-3xl font-bold text-dark-green mb-4">Deskripsi Layanan</h2>
                <p class="text-gray-600 leading-relaxed">{!! nl2br(e($service->description)) !!}</p>
            </div>

            <div class="mb-12">
                <h3 class="text-2xl font-bold text-dark-green mb-6">Keunggulan</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @php $features = json_decode($service->features) ?? []; @endphp
                    @foreach($features as $feature)
                        <div class="flex items-center p-4 bg-nature-green/10 rounded-xl">
                            <i class="fas fa-check-circle text-nature-green mr-3"></i>
                            <span class="font-medium">{{ $feature }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <h3 class="text-2xl font-bold text-dark-green mb-6">Hasil Kerja Kami</h3>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @forelse($galleries as $item)
                        <div class="rounded-xl overflow-hidden shadow-md group">
                            <img src="{{ asset('storage/' . $item->image_path) }}" class="w-full h-48 object-cover group-hover:scale-110 transition duration-300">
                        </div>
                    @empty
                        <p class="text-gray-500">Belum ada galeri untuk layanan ini.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:w-1/3">
            <div class="bg-white rounded-2xl shadow-xl p-6 border border-gray-100 sticky top-8">
                <h2 class="text-2xl font-bold text-dark-green mb-6 text-center">Ajukan Permintaan</h2>
                
                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('service-requests.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="service_id" value="{{ $service->id }}">

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-semibold mb-1">Nama Anda *</label>
                            <input type="text" name="customer_name" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-1">Email *</label>
                            <input type="email" name="customer_email" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-1">Nomor Telepon *</label>
                            <input type="tel" name="customer_phone" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-1">Tipe Properti *</label>
                            <select name="property_type" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm">
                                <option value="office" {{ $service->type == 'office' ? 'selected' : '' }}>Kantor</option>
                                <option value="residential" {{ $service->type == 'residential' ? 'selected' : '' }}>Rumah / Apartemen</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-1">Alamat Lokasi *</label>
                            <textarea name="address" required rows="2" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm"></textarea>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-1">Rencana Tanggal</label>
                            <input type="date" name="preferred_date" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold mb-1">Pesan Tambahan</label>
                            <textarea name="message" rows="3" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-nature-green outline-none text-sm" placeholder="Detail proyek..."></textarea>
                        </div>

                        <button type="submit" class="w-full bg-nature-green text-white py-3 rounded-full font-bold hover:bg-dark-green transition shadow-lg">
                            Kirim Permintaan
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection