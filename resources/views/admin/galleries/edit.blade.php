@extends('layouts.admin')

@section('title', 'Edit Foto Galeri')
@section('page-title', 'Edit Foto Galeri')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.galleries.update', $gallery) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-xl shadow-lg p-8">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Foto --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Foto</label>
            @if($gallery->image_path)
                <div class="mb-3">
                    <p class="text-xs text-gray-500 mb-1">Foto saat ini:</p>
                    <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="{{ $gallery->title }}"
                         class="w-48 h-36 object-cover rounded-lg border shadow">
                </div>
            @endif
            <input type="file" name="image" id="imageInput" accept="image/*"
                   class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            <p class="text-xs text-gray-400 mt-1">Kosongkan jika tidak ingin mengganti foto</p>
            <div class="mt-3">
                <img id="preview" src="#" alt="Preview"
                     class="hidden w-48 h-36 object-cover rounded-lg border shadow">
            </div>
            @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Judul --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Judul <span class="text-red-500">*</span></label>
            <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            @error('title') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Deskripsi --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Deskripsi</label>
            <textarea name="description" rows="3"
                      class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ old('description', $gallery->description) }}</textarea>
        </div>

        {{-- Layanan --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Layanan Terkait</label>
            <select name="service_id"
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="">Pilih Layanan (Opsional)</option>
                @foreach($services as $service)
                    <option value="{{ $service->id }}"
                        {{ old('service_id', $gallery->service_id) == $service->id ? 'selected' : '' }}>
                        {{ $service->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Tipe --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Tipe <span class="text-red-500">*</span></label>
            <select name="type" required
                    class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                <option value="general"     {{ old('type', $gallery->type) == 'general'     ? 'selected' : '' }}>Umum</option>
                <option value="office"      {{ old('type', $gallery->type) == 'office'      ? 'selected' : '' }}>Kantor</option>
                <option value="residential" {{ old('type', $gallery->type) == 'residential' ? 'selected' : '' }}>Residensial</option>
            </select>
        </div>

        {{-- Urutan --}}
        <div class="mb-6">
            <label class="block font-semibold mb-2">Urutan Tampil</label>
            <input type="number" name="order" value="{{ old('order', $gallery->order) }}" min="0"
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
        </div>

        {{-- Unggulan --}}
        <div class="mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_featured" value="1"
                       {{ old('is_featured', $gallery->is_featured) ? 'checked' : '' }} class="w-4 h-4">
                <span class="font-semibold">Foto Unggulan</span>
            </label>
        </div>

        <div class="flex space-x-4">
            <button type="submit"
                    class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                <i class="fas fa-save mr-2"></i>Simpan Perubahan
            </button>
            <a href="{{ route('admin.galleries.index') }}"
               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
document.getElementById('imageInput').addEventListener('change', function () {
    const [file] = this.files;
    if (file) {
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>
@endsection
