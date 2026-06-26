@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan Baru')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.services.store') }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Nama Layanan *</label>
            <input type="text" name="name" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Deskripsi *</label>
            <textarea name="description" required rows="4" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green"></textarea>
        </div>
        
        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block font-semibold mb-2">Tipe *</label>
                <select name="type" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                    <option value="office">Kantor</option>
                    <option value="residential">Residensial</option>
                </select>
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Harga Mulai Dari</label>
                <input type="number" name="price" step="0.01" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            </div>
        </div>
        
        <div class="mb-6">
            <label class="block font-semibold mb-2">Fitur / Keunggulan (satu per baris)</label>
            <textarea name="features" rows="5" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="Contoh: Konsultasi gratis&#10;Pemasangan profesional&#10;Instruksi perawatan"></textarea>
        </div>
        
        <div class="mb-6">
            <label class="flex items-center">
                <input type="checkbox" name="is_active" value="1" checked class="mr-2">
                <span class="font-semibold">Aktif</span>
            </label>
        </div>
        
        <div class="flex space-x-4">
            <button type="submit" class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                Buat Layanan
            </button>
            <a href="{{ route('admin.services.index') }}" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection