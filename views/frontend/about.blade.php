@extends('layouts.app')

@section('title', 'Tentang Kami - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Tentang GreenLife</h1>
        <p class="mt-2">Misi kami untuk menghadirkan alam ke dalam setiap ruangan</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="max-w-4xl mx-auto mb-16">
        <div class="bg-white rounded-2xl shadow-lg p-8">
            <h2 class="text-3xl font-bold text-dark-green mb-6">Siapa Kami</h2>
            <p class="text-gray-700 leading-relaxed mb-4">
                GreenLife adalah toko tanaman dan layanan instalasi terkemuka yang berdedikasi untuk menghadirkan keindahan serta manfaat alam ke dalam kantor dan hunian. Didirikan atas dasar kecintaan terhadap tanaman dan gaya hidup berkelanjutan, kami telah berpengalaman mengubah berbagai ruang selama lebih dari 10 tahun.
            </p>
            <p class="text-gray-700 leading-relaxed mb-4">
                Kami percaya bahwa tanaman lebih dari sekadar dekorasi—mereka memperbaiki kualitas udara, meningkatkan produktivitas, mengurangi stres, dan menciptakan lingkungan yang lebih sehat. Tim ahli hortikultura kami memilih setiap tanaman dengan sangat teliti untuk memastikan kualitas dan daya tahan jangka panjang.
            </p>
            <p class="text-gray-700 leading-relaxed">
                Apakah Anda ingin menambahkan satu tanaman di meja kerja atau mengubah seluruh kantor dengan instalasi hijau yang menyeluruh, GreenLife siap membantu Anda di setiap langkah.
            </p>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">
        <div class="bg-gradient-to-br from-nature-green to-dark-green text-white rounded-2xl shadow-lg p-8">
            <div class="bg-white/20 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-eye text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Visi Kami</h3>
            <p class="leading-relaxed">
                Menciptakan dunia yang lebih hijau dan sehat dengan mempermudah akses tanaman bagi semua orang, serta mengubah ruang perkotaan menjadi suaka alam yang mendukung kesejahteraan dan keberlanjutan.
            </p>
        </div>
        
        <div class="bg-gradient-to-br from-dark-green to-earth-brown text-white rounded-2xl shadow-lg p-8">
            <div class="bg-white/20 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-bullseye text-3xl"></i>
            </div>
            <h3 class="text-2xl font-bold mb-4">Misi Kami</h3>
            <p class="leading-relaxed">
                Menyediakan tanaman dengan kualitas terbaik dan layanan instalasi profesional, sekaligus mengedukasi pelanggan mengenai perawatan tanaman dan manfaat lingkungan dari gaya hidup hijau.
            </p>
        </div>
    </div>
    
    <div class="mb-16">
        <h2 class="text-3xl font-bold text-dark-green mb-8 text-center">Mengapa Memilih GreenLife?</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="bg-nature-green/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-award text-4xl text-nature-green"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">10+ Tahun Pengalaman</h3>
                <p class="text-gray-600">Dipercaya oleh ratusan pelaku bisnis dan pemilik rumah</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="bg-nature-green/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-4xl text-nature-green"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Tim Ahli</h3>
                <p class="text-gray-600">Terdiri dari praktisi hortikultura bersertifikat dan spesialis instalasi</p>
            </div>
            
            <div class="bg-white rounded-xl shadow-lg p-6 text-center">
                <div class="bg-nature-green/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-leaf text-4xl text-nature-green"></i>
                </div>
                <h3 class="text-xl font-bold mb-2">Ramah Lingkungan</h3>
                <p class="text-gray-600">Menerapkan praktik berkelanjutan dan metode perawatan organik</p>
            </div>
        </div>
    </div>
    
    <div class="bg-gray-50 rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-dark-green mb-8 text-center">Kenali Tim Kami</h2>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            @for($i = 1; $i <= 4; $i++)
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="h-48 bg-gradient-to-br from-nature-green to-dark-green flex items-center justify-center">
                        <i class="fas fa-user text-6xl text-white opacity-50"></i>
                    </div>
                    <div class="p-4 text-center">
                        <h4 class="font-bold">Anggota Tim {{ $i }}</h4>
                        <p class="text-sm text-gray-600">Spesialis Tanaman</p>
                    </div>
                </div>
            @endfor
        </div>
    </div>
</div>
@endsection