@extends('layouts.admin')

@section('title', 'Tambah Item Galeri')
@section('page-title', 'Tambah Item Galeri Baru')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.galleries.store') }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Judul *</label>
            <input type="text" name="title" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green"></textarea>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Layanan</label>
            <select name="service_id" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="">Pilih Layanan (Opsional)</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}">{{ $service->name }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Tipe *</label>
            <select name="type" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="general">Umum</option>
                <option value="office">Kantor</option>
                <option value="residential">Residensial</option>
            </select>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Urutan Tampil</label>
            <input type="number" name="order" value="0" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" class="mr-2">
                <span class="font-semibold">Item Unggulan</span>
            </label>
        </div>
        
        <div class="flex space-x-4">
            <button type="submit" class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                Buat Item Galeri
            </button>
            <a href="{{ route('admin.galleries.index') }}" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection