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
                            <a href="https://wa.me/6285755011608" target="_blank" class="hover:underline">+62 857-5501-1608</a>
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
            
            <!-- Google Maps -->
            <div class="bg-white rounded-2xl shadow-lg p-4">
                <h3 class="font-bold text-dark-green mb-3 px-1">Lokasi Kami</h3>
                <div class="rounded-xl overflow-hidden">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3953.0!2d110.3695!3d-7.7956!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zN8KwNDcnNDQuMiJTIDExMMKwMjInMTAuMiJF!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                        width="100%"
                        height="280"
                        style="border:0;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        class="w-full">
                    </iframe>
                </div>
            </div>

            <!-- Tombol WhatsApp -->
            <a href="https://wa.me/6285755011608?text=Halo%20GreenLife%2C%20saya%20ingin%20bertanya%20tentang%20produk%2Flayanan%20Anda."
               target="_blank"
               class="mt-4 flex items-center justify-center gap-3 bg-green-500 hover:bg-green-600 text-white py-4 rounded-2xl shadow-lg transition font-semibold text-lg">
                <i class="fab fa-whatsapp text-2xl"></i>
                Chat via WhatsApp
            </a>
        </div>
    </div>
</div>
@endsection