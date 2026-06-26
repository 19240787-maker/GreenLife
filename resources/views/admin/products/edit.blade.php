@extends('layouts.admin')

@section('title', 'Edit Produk')
@section('page-title', 'Edit Produk')

@section('content')
<div class="max-w-4xl">
    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="md:col-span-2">
                <label class="block font-semibold mb-2">Nama Produk *</label>
                <input type="text" name="name" value="{{ $product->name }}" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            </div>
            
            <div>
                <label class="block font-semibold mb-2">Tipe Tanaman *</label>
                <select name="category_id" required class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                    <option value="">Pilih Tipe Tanaman</option>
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

        <div class="mb-4">
                <label class="block font-semibold mb-2">Foto Produk</label>
                @if($product->primaryImage)
                    <div class="mb-3">
                        <p class="text-xs text-gray-500 mb-1">Foto saat ini:</p>
                        <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                             alt="{{ $product->name }}"
                             class="w-32 h-32 object-cover rounded-lg border shadow">
                    </div>
                @endif
                <input type="file" name="image" id="imageInput" class="w-full border rounded-lg p-2">
                <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti foto</p>
            <div class="mt-3">
                 <img id="preview" src="#" alt="Preview" class="hidden w-32 h-32 object-cover rounded-lg border">
            </div>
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
<script>
    imageInput.onchange = evt => {
        const [file] = imageInput.files
        if (file) {
            preview.src = URL.createObjectURL(file)
            preview.classList.remove('hidden')
        }
    }
</script>
@endsection