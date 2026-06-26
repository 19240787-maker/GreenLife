@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan Baru')

@section('content')
<div class="max-w-2xl">
    <form action="{{ route('admin.services.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-xl shadow-lg p-8">
        @csrf

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <div class="mb-6">
            <label class="block font-semibold mb-2">Nama Layanan <span class="text-red-500">*</span></label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Deskripsi <span class="text-red-500">*</span></label>
            <textarea name="description" required rows="4"
                      class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">{{ old('description') }}</textarea>
            @error('description') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-2 gap-6 mb-6">
            <div>
                <label class="block font-semibold mb-2">Tipe <span class="text-red-500">*</span></label>
                <select name="type" required
                        class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
                    <option value="office"       {{ old('type') == 'office'       ? 'selected' : '' }}>Kantor</option>
                    <option value="residential"  {{ old('type') == 'residential'  ? 'selected' : '' }}>Residensial</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-2">Harga Mulai Dari (Rp)</label>
                <input type="number" name="price" value="{{ old('price') }}" step="1" min="0"
                       class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green"
                       placeholder="Contoh: 500000">
            </div>
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Foto Layanan</label>
            <input type="file" name="image" id="imageInput" accept="image/*"
                   class="w-full border rounded-lg p-2 focus:outline-none focus:ring-2 focus:ring-nature-green">
            <div class="mt-3">
                <img id="preview" src="#" alt="Preview"
                     class="hidden w-48 h-36 object-cover rounded-lg border shadow">
            </div>
            @error('image') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mb-6">
            <label class="block font-semibold mb-2">Fitur / Keunggulan <span class="text-gray-400 font-normal text-sm">(satu per baris)</span></label>
            <textarea name="features" rows="5"
                      class="w-full border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-nature-green"
                      placeholder="Konsultasi gratis&#10;Pemasangan profesional&#10;Instruksi perawatan&#10;Garansi 30 hari">{{ old('features') }}</textarea>
        </div>

        <div class="mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" checked class="w-4 h-4">
                <span class="font-semibold">Aktif</span>
            </label>
        </div>

        <div class="flex space-x-4">
            <button type="submit" class="bg-nature-green text-white px-8 py-3 rounded-lg hover:bg-dark-green transition">
                <i class="fas fa-save mr-2"></i>Buat Layanan
            </button>
            <a href="{{ route('admin.services.index') }}"
               class="bg-gray-300 text-gray-700 px-8 py-3 rounded-lg hover:bg-gray-400 transition">Batal</a>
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