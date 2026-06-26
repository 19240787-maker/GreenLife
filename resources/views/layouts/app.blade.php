<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GreenLife - Toko Tanaman & Layanan Instalasi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nature-green': '#2ecc71',
                        'dark-green': '#145a32',
                        'earth-brown': '#7a5f36',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="{{ route('home') }}" class="text-2xl font-bold text-dark-green flex items-center">
                    <i class="fas fa-leaf text-nature-green mr-2"></i>
                    GreenLife
                </a>
                
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-nature-green transition">{{ __('messages.home') }}</a>
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-nature-green transition">{{ __('messages.plants') }}</a>
                    <a href="{{ route('services.index') }}" class="text-gray-700 hover:text-nature-green transition">{{ __('messages.services') }}</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-nature-green transition">{{ __('messages.about') }}</a>
                    <a href="{{ route('contact.index') }}" class="text-gray-700 hover:text-nature-green transition">{{ __('messages.contact') }}</a>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-nature-green transition">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-nature-green text-white text-xs rounded-full w-5 h-5 flex items-center justify-center" 
                              style="display: none;">0</span>
                    </a>
                    @endauth

                    @auth
                        {{-- User sudah login --}}
                        <div class="relative" x-data="{ open: false }">
                            <button onclick="this.nextElementSibling.classList.toggle('hidden')"
                                    class="flex items-center gap-2 text-sm font-semibold text-gray-700 hover:text-nature-green transition">
                                <div class="w-8 h-8 bg-nature-green rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline">{{ Str::limit(auth()->user()->name, 15) }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                            <div class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border py-2 z-50">
                                <div class="px-4 py-2 border-b">
                                    <p class="font-semibold text-gray-800 text-sm">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-400">{{ auth()->user()->email }}</p>
                                </div>
                                <a href="{{ route('profile.show') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <i class="fas fa-user-circle w-4"></i> Profil Saya
                                </a>
                                @if(auth()->user()->hasRole('user'))
                                <a href="{{ route('orders.tracking') }}"
                                   class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition">
                                    <i class="fas fa-box w-4"></i> Pesanan Saya
                                </a>
                                @endif
                                <form action="{{ route('user.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition flex items-center gap-2">
                                        <i class="fas fa-sign-out-alt w-4"></i> Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        {{-- Belum login --}}
                        <a href="{{ route('user.login') }}"
                           class="text-sm font-semibold text-gray-700 hover:text-nature-green transition">
                            Masuk
                        </a>
                        <a href="{{ route('user.register') }}"
                           class="bg-nature-green text-white px-4 py-2 rounded-full text-sm font-semibold hover:bg-dark-green transition">
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl flex items-center justify-between">
                    <span><i class="fas fa-check-circle mr-2"></i>{{ session('success') }}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-green-500 hover:text-green-700 ml-4">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl flex items-center justify-between">
                    <span><i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700 ml-4">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-dark-green text-white mt-16">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4 flex items-center">
                        <i class="fas fa-leaf text-nature-green mr-2"></i>
                        GreenLife
                    </h3>
                    <p class="text-gray-300">Membawa alam ke ruang Anda dengan tanaman berkualitas dan layanan instalasi profesional.</p>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">{{ __('messages.quick_links') }}</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('products.index') }}" class="text-gray-300 hover:text-nature-green">{{ __('messages.shop_plants') }}</a></li>
                        <li><a href="{{ route('services.index') }}" class="text-gray-300 hover:text-nature-green">{{ __('messages.our_services') }}</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-300 hover:text-nature-green">{{ __('messages.about_us') }}</a></li>
                    </ul>
                </div>
                
                <div>
                    <h4 class="font-bold mb-4">{{ __('messages.contact') }}</h4>
                    <ul class="space-y-2 text-gray-300">
                        <li><i class="fas fa-phone mr-2"></i> +62 21 1234 5678</li>
                        <li><i class="fas fa-envelope mr-2"></i> rayan050205@gmail.com</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i> Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2024 GreenLife. {{ __('messages.all_rights_reserved') }}.</p>
            </div>
        </div>
    </footer>

    <!-- Floating WhatsApp Button -->
    <a href="https://wa.me/6285755011608?text=Halo%20GreenLife%2C%20saya%20ingin%20bertanya%20tentang%20produk%2Flayanan%20Anda."
       target="_blank"
       title="Chat WhatsApp"
       class="fixed bottom-6 right-6 z-50 bg-green-500 hover:bg-green-600 text-white w-14 h-14 rounded-full shadow-lg flex items-center justify-center transition-transform hover:scale-110">
        <i class="fab fa-whatsapp text-3xl"></i>
    </a>

    <script>
        // Perbarui jumlah keranjang saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
        });

        function updateCartCount() {
            @auth
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(count => {
                    const cartCountElement = document.getElementById('cart-count');
                    if (cartCountElement) {
                        if (count > 0) {
                            cartCountElement.textContent = count;
                            cartCountElement.style.display = 'flex';
                        } else {
                            cartCountElement.style.display = 'none';
                        }
                    }
                })
                .catch(error => console.error('Error updating cart count:', error));
            @endauth
        }

        // Perbarui jumlah keranjang setelah menambah item (jika berada di halaman produk)
        document.addEventListener('cartUpdated', function() {
            updateCartCount();
        });
    </script>
</body>
</html>