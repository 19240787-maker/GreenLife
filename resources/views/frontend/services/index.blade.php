@extends('layouts.app')

@section('title', 'Layanan Instalasi - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Layanan Instalasi</h1>
        <p class="mt-2">Instalasi tanaman profesional untuk kantor dan rumah</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        @forelse($services as $service)
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
               <div class="h-64 overflow-hidden rounded-t-2xl">
                    @if($service->image)
                        <img src="{{ asset('storage/' . $service->image) }}"
                             class="w-full h-full object-cover"
                             alt="{{ $service->name }}">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-nature-green/20 to-dark-green/20 flex items-center justify-center">
                            <i class="fas fa-seedling text-6xl text-nature-green/40"></i>
                        </div>
                    @endif
                </div>
                <div class="p-8">
                    <span class="bg-nature-green/10 text-nature-green px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $service->type == 'office' ? 'Kantor' : 'Rumah' }}
                    </span>
                    <h3 class="text-2xl font-bold mt-4 mb-2">{{ $service->name }}</h3>
                    <p class="text-gray-600 mb-4">{{ $service->description }}</p>
                    
                    @if($service->price)
                        <p class="text-3xl font-bold text-dark-green mb-4">Mulai dari @rupiah($service->price)</p>
                    @endif
                    
                    <a href="{{ route('services.show', $service->slug) }}" class="bg-nature-green text-white px-6 py-3 rounded-full inline-block hover:bg-dark-green transition">
                        Pelajari Selengkapnya
                    </a>
                </div>
            </div>
        @empty
            <div class="col-span-2 text-center py-12">
                <p class="text-gray-500">Belum ada layanan yang tersedia saat ini.</p>
            </div>
        @endforelse
    </div>
    
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-dark-green mb-8 text-center">Hasil Kerja Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            @foreach($galleries as $gallery)
                <div class="relative group overflow-hidden rounded-xl shadow-lg">
                    @if($gallery->image_path)
                        <img src="{{ asset('storage/' . $gallery->image_path) }}"
                             alt="{{ $gallery->title }}"
                             class="w-full h-64 object-cover transform group-hover:scale-110 transition duration-500">
                    @else
                        <div class="w-full h-64 bg-nature-green/10 flex items-center justify-center">
                            <i class="fas fa-image text-4xl text-nature-green/30"></i>
                        </div>
                    @endif
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent opacity-0 group-hover:opacity-100 transition flex items-end">
                        <div class="p-4 text-white">
                            <h4 class="font-bold">{{ $gallery->title }}</h4>
                            <p class="text-sm">{{ $gallery->type == 'office' ? 'Kantor' : 'Residensial' }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    
    <div class="bg-nature-green/10 rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-dark-green mb-6 text-center">Ajukan Permintaan Layanan</h2>
        <form action="{{ route('service-requests.store') }}" method="POST" class="max-w-2xl mx-auto">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block font-semibold mb-2">Nama Anda *</label>
                    <input type="text" name="customer_name" required class="w-full border rounded-lg px-4 py-2">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Email *</label>
                    <input type="email" name="customer_email" required class="w-full border rounded-lg px-4 py-2">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Nomor Telepon *</label>
                    <input type="tel" name="customer_phone" required class="w-full border rounded-lg px-4 py-2">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Tipe Properti *</label>
                    <select name="property_type" required class="w-full border rounded-lg px-4 py-2">
                        <option value="">Pilih Tipe</option>
                        <option value="office">Kantor</option>
                        <option value="residential">Rumah / Apartemen</option>
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Alamat *</label>
                    <textarea name="address" required rows="2" class="w-full border rounded-lg px-4 py-2"></textarea>
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Rencana Tanggal</label>
                    <input type="date" name="preferred_date" class="w-full border rounded-lg px-4 py-2">
                </div>
                
                <div>
                    <label class="block font-semibold mb-2">Pilih Layanan</label>
                    <select name="service_id" class="w-full border rounded-lg px-4 py-2">
                        <option value="">Pilih Layanan</option>
                        @foreach($services as $service)
                            <option value="{{ $service->id }}">{{ $service->name }}</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="md:col-span-2">
                    <label class="block font-semibold mb-2">Pesan</label>
                    <textarea name="message" rows="4" class="w-full border rounded-lg px-4 py-2" placeholder="Ceritakan detail proyek Anda..."></textarea>
                </div>
            </div>
            
            <button type="submit" class="w-full bg-nature-green text-white py-3 rounded-full text-lg font-semibold hover:bg-dark-green transition mt-6">
                Kirim Permintaan
            </button>
        </form>
    </div>
</div>
@endsection