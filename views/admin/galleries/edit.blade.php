@extends('layouts.admin')

@section('title', 'Edit Item Galeri')
@section('page-title', 'Edit Item Galeri')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        @method('PUT')
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Judul *</label>
            <input type="text" name="title" value="{{ $gallery->title }}" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="3" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ $gallery->description }}</textarea>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Layanan</label>
            <select name="service_id" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="">Pilih Layanan (Opsional)</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}" {{ $gallery->service_id == $service->id ? 'selected' : '' }}>
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Tipe *</label>
            <select name="type" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="general" {{ $gallery->type == 'general' ? 'selected' : '' }}>Umum</option>
                <option value="office" {{ $gallery->type == 'office' ? 'selected' : '' }}>Kantor</option>
                <option value="residential" {{ $gallery->type == 'residential' ? 'selected' : '' }}>Residensial</option>
            </select>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Urutan Tampil</label>
            <input type="number" name="order" value="{{ $gallery->order }}" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_featured" value="1" {{ $gallery->is_featured ? 'checked' : '' }} class="mr-2">
                <span class="font-semibold">Item Unggulan</span>
            </label>
        </div>
        
        <div class="flex space-x-4">
            <button type="submit" class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                Perbarui Item Galeri
            </button>
            <a href="{{ route('admin.galleries.index') }}" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection