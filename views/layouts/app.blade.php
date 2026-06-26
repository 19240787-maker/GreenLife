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
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-nature-green transition">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                        <span id="cart-count" class="absolute -top-2 -right-2 bg-nature-green text-white text-xs rounded-full w-5 h-5 flex items-center justify-center" 
                              style="display: none;">0</span>
                    </a>
                    
                </div>
            </div>
        </div>
    </nav>

    <main>
        @if(session('success'))
            <div class="container mx-auto px-4 mt-4">
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl">
                    {{ session('success') }}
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
                
                <div>
                    <h4 class="font-bold mb-4">{{ __('messages.follow_us') }}</h4>
                    <div class="flex space-x-4">
                        <a href="#" class="text-2xl hover:text-nature-green"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-2xl hover:text-nature-green"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-2xl hover:text-nature-green"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-300">
                <p>&copy; 2024 GreenLife. {{ __('messages.all_rights_reserved') }}.</p>
            </div>
        </div>
    </footer>

    <script>
        // Perbarui jumlah keranjang saat halaman dimuat
        document.addEventListener('DOMContentLoaded', function() {
            updateCartCount();
        });

        function updateCartCount() {
            fetch('{{ route("cart.count") }}')
                .then(response => response.json())
                .then(count => {
                    const cartCountElement = document.getElementById('cart-count');
                    if (count > 0) {
                        cartCountElement.textContent = count;
                        cartCountElement.style.display = 'flex';
                    } else {
                        cartCountElement.style.display = 'none';
                    }
                })
                .catch(error => {
                    console.error('Error updating cart count:', error);
                });
        }

        // Perbarui jumlah keranjang setelah menambah item (jika berada di halaman produk)
        document.addEventListener('cartUpdated', function() {
            updateCartCount();
        });
    </script>
</body>
</html>