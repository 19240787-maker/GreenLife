@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block font-semibold mb-2">Nama Produk *</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Kategori *</label>
                <select name="category_id" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                    <option value="">Pilih Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Harga *</label>
                <input type="number" name="price" value="{{ $product->price }}" step="0.01" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Stok *</label>
                <input type="number" name="stock" value="{{ $product->stock }}" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Ukuran</label>
                <input type="text" name="size" value="{{ $product->size }}" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="Contoh: Kecil, Sedang, Besar">
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Tipe Tanaman</label>
                <input type="text" name="plant_type" value="{{ $product->plant_type }}" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green" placeholder="Contoh: Indoor, Outdoor">
            </div>
            
            <div class="md:col-span-2">
                <label class="block font-semibold mb-2">Deskripsi *</label>
                <textarea name="description" required rows="4" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ $product->description }}</textarea>
            </div>
            
            <div class="md:col-span-2">
                <label class="block font-semibold mb-2">Instruksi Perawatan</label>
                <textarea name="care_instructions" rows="3" class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ $product->care_instructions }}</textarea>
            </div>
            
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_featured" value="1" {{ $product->is_featured ? 'checked' : '' }} class="mr-2">
                    <span class="font-semibold">Produk Unggulan</span>
                </label>
            </div>
            
            <div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $product->is_active ? 'checked' : '' }} class="mr-2">
                    <span class="font-semibold">Aktif</span>
                </label>
            </div>
        </div>
        
        <div class="flex space-x-4 mt-8">
            <button type="submit" class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                Simpan Perubahan
            </button>
            <a href="{{ route('admin.products.index') }}" class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection