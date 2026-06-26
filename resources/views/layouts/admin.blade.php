<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - GreenLife</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'nature-green': '#2ecc71',
                        'dark-green': '#145a32',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-dark-green text-white flex-shrink-0">
            <div class="p-6">
                <h1 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-leaf text-nature-green mr-2"></i>
                    GreenLife Admin
                </h1>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.dashboard') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-chart-line mr-3"></i>
                    Beranda
                </a>
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.products.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-leaf mr-3"></i>
                    Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.categories.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-tags mr-3"></i>
                    Tipe Tanaman
                </a>
                <a href="{{ route('admin.services.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.services.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-tools mr-3"></i>
                    Layanan
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.galleries.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-images mr-3"></i>
                    Foto
                </a>
                <a href="{{ route('admin.orders.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.orders.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-shopping-cart mr-3"></i>
                    Transaksi
                </a>
                <a href="{{ route('admin.service-requests.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.service-requests.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-clipboard-list mr-3"></i>
                    Permintaan Layanan
                </a>
                <a href="{{ route('admin.contacts.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.contacts.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-envelope mr-3"></i>
                    Pesan Kontak
                    @php $newContacts = \App\Models\Contact::where('status','new')->count(); @endphp
                    @if($newContacts > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">
                            {{ $newContacts > 9 ? '9+' : $newContacts }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('admin.reports.index') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition {{ request()->routeIs('admin.reports.*') ? 'bg-nature-green' : '' }}">
                    <i class="fas fa-chart-bar mr-3"></i>
                    Laporan & ID
                </a>
                <a href="{{ route('home') }}" class="flex items-center px-6 py-3 hover:bg-nature-green transition">
                    <i class="fas fa-globe mr-3"></i>
                    Lihat Website
                </a>
            </nav>
        </aside>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center px-6 py-4">
                    <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">{{ auth()->user()->name ?? 'Admin' }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-800" title="Logout">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </header>
            
            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-4">
                        {{ session('success') }}
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-4">
                        {{ session('error') }}
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @stack('scripts')
</body>
</html>
