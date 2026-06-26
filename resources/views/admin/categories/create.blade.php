@extends('layouts.admin')

@section('title', 'Tambah Tipe Tanaman')
@section('page-title', 'Tambah Tipe Tanaman Baru')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.categories.store') }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Nama Tipe Tanaman *</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green"
                   placeholder="Contoh: Indoor, Outdoor, Sukulen, Kaktus">
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="4" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ old('description') }}</textarea>
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                <span class="font-semibold">Aktif</span>
            </label>
        </div>
        
        <div class="flex space-x-4">
            <button type="submit" class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                Buat Tipe Tanaman
            </button>
            <a href="{{ route('admin.categories.index') }}" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection