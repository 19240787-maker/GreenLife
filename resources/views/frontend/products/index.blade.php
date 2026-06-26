@extends('layouts.app')

@section('title', 'Katalog Tanaman - GreenLife')

@section('content')
<div class="bg-dark-green text-white py-12">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold">Katalog Tanaman</h1>
        <p class="mt-2">Temukan tanaman terbaik untuk menghidupkan ruangan Anda</p>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">

        {{-- Sidebar Filter --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl shadow-lg p-6 sticky top-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-xl font-bold">Filter</h3>
                    @if(request()->hasAny(['category','size','min_price','max_price']))
                        <a href="{{ route('products.index') }}"
                           class="text-xs text-red-500 hover:text-red-700 font-medium flex items-center gap-1">
                            <i class="fas fa-times"></i> Reset
                        </a>
                    @endif
                </div>

                <form method="GET" action="{{ route('products.index') }}" id="filterForm">

                    {{-- Tipe Tanaman --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-2 text-gray-700">Tipe Tanaman</label>
                        <select name="category"
                                class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green"
                                onchange="document.getElementById('filterForm').submit()">
                            <option value="">Semua Tipe</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->slug }}"
                                    {{ request('category') == $category->slug ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Rentang Harga --}}
                    <div class="mb-5">
                        <label class="block font-semibold text-sm mb-1 text-gray-700">Rentang Harga</label>

                        {{-- Range info --}}
                        <p class="text-xs text-gray-400 mb-3">
                            Tersedia: @rupiah($minPrice) – @rupiah($maxPrice)
                        </p>

                        {{-- Slider --}}
                        <div class="relative mb-4 px-1">
                            <div class="relative h-1 bg-gray-200 rounded">
                                <div id="rangeTrack"
                                     class="absolute h-1 bg-nature-green rounded"
                                     style="left: 0%; right: 0%"></div>
                            </div>
                            <input type="range" id="sliderMin"
                                   min="{{ $minPrice }}" max="{{ $maxPrice }}"
                                   value="{{ request('min_price', $minPrice) }}"
                                   step="1000"
                                   class="absolute w-full h-1 top-0 appearance-none bg-transparent pointer-events-none range-thumb">
                            <input type="range" id="sliderMax"
                                   min="{{ $minPrice }}" max="{{ $maxPrice }}"
                                   value="{{ request('max_price', $maxPrice) }}"
                                   step="1000"
                                   class="absolute w-full h-1 top-0 appearance-none bg-transparent pointer-events-none range-thumb">
                        </div>

                        {{-- Min / Max inputs --}}
                        <div class="flex gap-2 mt-2">
                            <div class="flex-1">
                                <label class="text-xs text-gray-500 mb-1 block">Min</label>
                                <div class="relative">
                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-medium">Rp</span>
                                    <input type="text" id="inputMinDisplay"
                                           value="{{ number_format(request('min_price', $minPrice), 0, ',', '.') }}"
                                           class="w-full border rounded-lg pl-7 pr-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green"
                                           placeholder="0">
                                    <input type="hidden" name="min_price" id="inputMin"
                                           value="{{ request('min_price', $minPrice) }}">
                                </div>
                            </div>
                            <div class="flex items-end pb-2 text-gray-400 text-sm">–</div>
                            <div class="flex-1">
                                <label class="text-xs text-gray-500 mb-1 block">Max</label>
                                <div class="relative">
                                    <span class="absolute left-2 top-1/2 -translate-y-1/2 text-gray-400 text-xs font-medium">Rp</span>
                                    <input type="text" id="inputMaxDisplay"
                                           value="{{ number_format(request('max_price', $maxPrice), 0, ',', '.') }}"
                                           class="w-full border rounded-lg pl-7 pr-2 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-nature-green"
                                           placeholder="0">
                                    <input type="hidden" name="max_price" id="inputMax"
                                           value="{{ request('max_price', $maxPrice) }}">
                                </div>
                            </div>
                        </div>

                        {{-- Live label --}}
                        <p class="text-xs text-center text-nature-green font-semibold mt-2" id="priceLabel">
                            Rp <span id="labelMin">{{ number_format(request('min_price', $minPrice), 0, ',', '.') }}</span>
                            &ndash;
                            Rp <span id="labelMax">{{ number_format(request('max_price', $maxPrice), 0, ',', '.') }}</span>
                        </p>
                    </div>

                    <button type="submit"
                            class="w-full bg-nature-green text-white py-2 rounded-lg hover:bg-dark-green transition text-sm font-semibold">
                        <i class="fas fa-search mr-1"></i> Terapkan Filter
                    </button>

                </form>

                {{-- Active filter badges --}}
                @if(request()->hasAny(['category','min_price','max_price']))
                <div class="mt-4 pt-4 border-t">
                    <p class="text-xs text-gray-500 mb-2 font-semibold uppercase tracking-wide">Filter Aktif</p>
                    <div class="flex flex-wrap gap-2">
                        @if(request('category'))
                            @php $cat = $categories->firstWhere('slug', request('category')); @endphp
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full flex items-center gap-1">
                                <i class="fas fa-tag text-xs"></i>
                                {{ $cat->name ?? request('category') }}
                                <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" class="ml-1 hover:text-red-600">×</a>
                            </span>
                        @endif
                        @if(request('min_price') || request('max_price'))
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full flex items-center gap-1">
                                <i class="fas fa-tag text-xs"></i>
                                Rp {{ number_format(request('min_price', $minPrice), 0, ',', '.') }} – Rp {{ number_format(request('max_price', $maxPrice), 0, ',', '.') }}
                                <a href="{{ request()->fullUrlWithQuery(['min_price' => null, 'max_price' => null]) }}" class="ml-1 hover:text-red-600">×</a>
                            </span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- Product Grid --}}
        <div class="lg:col-span-3">

            {{-- Result count --}}
            <div class="flex items-center justify-between mb-4">
                <p class="text-sm text-gray-500">
                    Menampilkan <strong>{{ $products->total() }}</strong> tanaman
                    @if(request()->hasAny(['category','min_price','max_price']))
                        <span class="text-nature-green">(difilter)</span>
                    @endif
                </p>
                {{ $products->appends(request()->query())->links() }}
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @guest
                    <div class="col-span-3 bg-amber-50 border border-amber-200 rounded-xl p-4 mb-2 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-lock text-amber-500 text-xl"></i>
                            <p class="text-sm text-amber-800">
                                <strong>Masuk atau daftar</strong> untuk menambahkan produk ke keranjang dan melakukan pembelian.
                            </p>
                        </div>
                        <div class="flex gap-2 flex-shrink-0">
                            <a href="{{ route('user.login') }}"
                               class="text-sm bg-nature-green text-white px-4 py-2 rounded-full hover:bg-dark-green transition font-semibold">
                                Masuk
                            </a>
                            <a href="{{ route('user.register') }}"
                               class="text-sm border border-nature-green text-nature-green px-4 py-2 rounded-full hover:bg-nature-green hover:text-white transition font-semibold">
                                Daftar
                            </a>
                        </div>
                    </div>
                @endguest
                @forelse($products as $product)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden hover:shadow-xl transition">
                        <div class="h-48 bg-gray-200 flex items-center justify-center">
                            @if($product->primaryImage)
                                <img src="{{ asset('storage/' . $product->primaryImage->image_path) }}"
                                     alt="{{ $product->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="text-center">
                                    <i class="fas fa-leaf text-5xl text-nature-green"></i>
                                    <p class="text-xs text-gray-400 mt-2">Gambar Tidak Tersedia</p>
                                </div>
                            @endif
                        </div>
                        <div class="p-4">
                            <span class="text-xs text-nature-green font-semibold">{{ $product->category->name }}</span>
                            <h3 class="text-lg font-bold mt-1">{{ $product->name }}</h3>
                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($product->description, 60) }}</p>
                            <div class="flex justify-between items-center mt-4">
                                <span class="text-xl font-bold text-dark-green">@rupiah($product->price)</span>
                                <a href="{{ route('products.show', $product->slug) }}"
                                   class="bg-nature-green text-white px-4 py-2 rounded-full text-sm hover:bg-dark-green transition">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-16">
                        <i class="fas fa-search text-6xl text-gray-300 mb-4 block"></i>
                        <p class="text-gray-500 text-lg">Tanaman tidak ditemukan sesuai filter Anda.</p>
                        <a href="{{ route('products.index') }}" class="mt-4 inline-block text-nature-green hover:underline text-sm">
                            Hapus semua filter
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $products->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
</div>

<style>
/* Range slider thumb styling */
.range-thumb::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #2ecc71;
    border: 2px solid white;
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
    cursor: pointer;
    pointer-events: all;
}
.range-thumb::-moz-range-thumb {
    width: 18px;
    height: 18px;
    border-radius: 50%;
    background: #2ecc71;
    border: 2px solid white;
    box-shadow: 0 1px 4px rgba(0,0,0,0.3);
    cursor: pointer;
    pointer-events: all;
}
</style>

<script>
(function () {
    const sliderMin      = document.getElementById('sliderMin');
    const sliderMax      = document.getElementById('sliderMax');
    const inputMin       = document.getElementById('inputMin');        // hidden, nilai angka murni
    const inputMax       = document.getElementById('inputMax');        // hidden, nilai angka murni
    const inputMinDisplay = document.getElementById('inputMinDisplay'); // tampilan dengan titik ribuan
    const inputMaxDisplay = document.getElementById('inputMaxDisplay');
    const track          = document.getElementById('rangeTrack');
    const labelMin       = document.getElementById('labelMin');
    const labelMax       = document.getElementById('labelMax');

    const absMin = parseFloat(sliderMin.min);
    const absMax = parseFloat(sliderMin.max);

    // Format angka dengan titik ribuan (1000000 → "1.000.000")
    function fmt(n) {
        return Math.round(n).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }

    // Parse string berformat titik ribuan kembali ke angka
    function parse(str) {
        return parseFloat(str.replace(/\./g, '')) || 0;
    }

    function updateTrack() {
        const lo = parseFloat(sliderMin.value);
        const hi = parseFloat(sliderMax.value);
        const leftPct  = ((lo - absMin) / (absMax - absMin)) * 100;
        const rightPct = ((absMax - hi) / (absMax - absMin)) * 100;
        track.style.left  = leftPct  + '%';
        track.style.right = rightPct + '%';
    }

    function syncFromSlider() {
        const lo = parseFloat(sliderMin.value);
        const hi = parseFloat(sliderMax.value);
        inputMin.value        = lo;
        inputMax.value        = hi;
        inputMinDisplay.value = fmt(lo);
        inputMaxDisplay.value = fmt(hi);
        labelMin.textContent  = fmt(lo);
        labelMax.textContent  = fmt(hi);
        updateTrack();
    }

    // Slider → semua
    sliderMin.addEventListener('input', function () {
        let val = parseFloat(this.value);
        if (val >= parseFloat(sliderMax.value)) {
            val = parseFloat(sliderMax.value) - 1000;
            this.value = val;
        }
        syncFromSlider();
    });

    sliderMax.addEventListener('input', function () {
        let val = parseFloat(this.value);
        if (val <= parseFloat(sliderMin.value)) {
            val = parseFloat(sliderMin.value) + 1000;
            this.value = val;
        }
        syncFromSlider();
    });

    // Input display → slider + hidden
    inputMinDisplay.addEventListener('input', function () {
        // Saat mengetik: hanya hapus karakter non-angka, JANGAN format ulang
        let raw = this.value.replace(/[^\d]/g, '');
        let val = parseFloat(raw) || absMin;
        val = Math.min(Math.max(val, absMin), absMax);
        inputMin.value   = val;
        sliderMin.value  = val;
        labelMin.textContent = fmt(val);
        updateTrack();
    });

    inputMaxDisplay.addEventListener('input', function () {
        let raw = this.value.replace(/[^\d]/g, '');
        let val = parseFloat(raw) || absMax;
        val = Math.min(Math.max(val, absMin), absMax);
        inputMax.value   = val;
        sliderMax.value  = val;
        labelMax.textContent = fmt(val);
        updateTrack();
    });

    // Format ulang saat blur (rapikan titik ribuan)
    inputMinDisplay.addEventListener('blur', function () {
        let val = parse(this.value) || absMin;
        val = Math.min(Math.max(val, absMin), absMax);
        this.value = fmt(val);
        inputMin.value  = val;
        sliderMin.value = val;
        labelMin.textContent = fmt(val);
        updateTrack();
    });

    inputMaxDisplay.addEventListener('blur', function () {
        let val = parse(this.value) || absMax;
        val = Math.min(Math.max(val, absMin), absMax);
        this.value = fmt(val);
        inputMax.value  = val;
        sliderMax.value = val;
        labelMax.textContent = fmt(val);
        updateTrack();
    });

    // Init
    updateTrack();
})();
</script>
@endsection