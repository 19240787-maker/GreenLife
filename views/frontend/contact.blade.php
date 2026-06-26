@extends('layouts.app')

@section('title', 'Hubungi Kami - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Hubungi Kami</h1>
        <p class="mt-2">Hubungi tim kami untuk pertanyaan atau bantuan</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <div>
            <div class="bg-white rounded-2xl shadow-lg p-8">
                <h2 class="text-2xl font-bold text-dark-green mb-6">Kirim Pesan</h2>
                <form action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Nama Lengkap *</label>
                        <input type="text" name="name" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="Masukkan nama Anda">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Email *</label>
                        <input type="email" name="email" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="alamat@email.com">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Nomor Telepon/WA</label>
                        <input type="tel" name="phone" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="0812...">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block font-semibold mb-2">Subjek *</label>
                        <input type="text" name="subject" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="Apa yang ingin Anda tanyakan?">
                    </div>
                    
                    <div class="mb-6">
                        <label class="block font-semibold mb-2">Pesan *</label>
                        <textarea name="message" required rows="5" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="Tuliskan pesan Anda di sini..."></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-nature-green text-white py-3 rounded-full font-semibold hover:bg-dark-green transition">
                        Kirim Pesan Sekarang
                    </button>
                </form>
            </div>
        </div>
        
        <div>
            <div class="bg-gradient-to-br from-nature-green to-dark-green text-white rounded-2xl shadow-lg p-8 mb-6">
                <h2 class="text-2xl font-bold mb-6">Informasi Kontak</h2>
                
                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="bg-white/20 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold mb-1">Alamat</h4>
                            <p>Jl. Hijau Rindang No. 123<br>Kota Alam, Indonesia 12345</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-white/20 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-phone text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold mb-1">Telepon / WhatsApp</h4>
                            <p>+62 (21) 567-890</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-white/20 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold mb-1">Email</h4>
                            <p>halo@greenlife.com</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start">
                        <div class="bg-white/20 w-12 h-12 rounded-full flex items-center justify-center mr-4 flex-shrink-0">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold mb-1">Jam Operasional</h4>
                            <p>Senin - Jumat: 09:00 - 18:00 WIB<br>Sabtu: 10:00 - 16:00 WIB<br>Minggu: Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-2xl shadow-lg p-4">
                <div class="h-64 bg-gray-200 rounded-xl flex items-center justify-center">
                    <div class="text-center">
                        <i class="fas fa-map text-6xl text-gray-400 mb-2"></i>
                        <p class="text-gray-500 font-medium">Integrasi Google Maps</p>
                        <p class="text-xs text-gray-400 px-4">Aktifkan API Key di .env untuk menampilkan peta</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection