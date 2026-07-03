<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <title>{{ $title ?? 'Toko LYO' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .bottom-nav-spacing { padding-bottom: 80px; }
        @media (min-width: 1024px) { .bottom-nav-spacing { padding-bottom: 0; } }
        .card-press { transition: transform 0.1s ease; }
        .card-press:active { transform: scale(0.97); }
        .tab-active { color: #2563eb; border-bottom: 2px solid #2563eb; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Mobile Header -->
    <div class="lg:hidden bg-blue-600 text-white fixed top-0 left-0 right-0 z-40 shadow-lg">
        <div class="flex justify-between items-center px-4 py-3">
            <div class="flex items-center gap-3">
                <button id="sidebarToggle" class="text-2xl">&#9776;</button>
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                        <span class="text-blue-600 font-bold text-xs">LYO</span>
                    </div>
                    <span class="text-lg font-bold">{{ $title ?? 'Toko LYO' }}</span>
                </a>
            </div>
            <div class="flex items-center gap-2">
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded text-sm">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-white text-blue-600 px-3 py-1 rounded text-sm">Login</a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Sidebar Overlay (Mobile) -->
    <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="fixed top-0 left-0 h-full w-64 bg-sky-400 text-white z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-200 overflow-y-auto">
        <div class="p-4">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 pb-4 border-b border-sky-500">
                <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center">
                    <span class="text-sky-600 font-bold text-sm">LYO</span>
                </div>
                <span class="text-xl font-bold text-gray-800">Toko LYO</span>
            </a>
        </div>
        <nav class="px-2">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('dashboard') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>🏠</span> Dashboard
            </a>
            <div class="text-xs text-gray-700 uppercase px-3 mt-4 mb-1">Master Data</div>
            <a href="{{ route('vendors.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('vendors.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>🏪</span> Vendor
            </a>
            <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('products.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>📦</span> Barang
            </a>
            <div class="text-xs text-gray-700 uppercase px-3 mt-4 mb-1">Transaksi</div>
            <a href="{{ route('purchases.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('purchases.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>🛒</span> Pembelian
            </a>
            <a href="{{ route('repackings.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('repackings.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>🔧</span> Repacking
            </a>
            <a href="{{ route('sales.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('sales.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>💰</span> Penjualan
            </a>
            <div class="text-xs text-gray-700 uppercase px-3 mt-4 mb-1">Lainnya</div>
            <a href="{{ route('stock.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('stock.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>📊</span> Stok
            </a>
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded mb-1 text-gray-800 {{ request()->routeIs('reports.*') ? 'bg-white/40' : 'hover:bg-white/30' }}">
                <span>📈</span> Laporan
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="lg:ml-64 pt-14 lg:pt-0 min-h-screen bottom-nav-spacing">
        <!-- Desktop Header -->
        <div class="hidden lg:block bg-white shadow-sm border-b">
            <div class="px-6 py-4 flex justify-between items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-sky-400 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-sm">LYO</span>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-800">{{ $title ?? 'Toko LYO' }}</h1>
                        <p class="text-xs text-gray-500">Sistem Penjualan & Repacking</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-sm text-gray-500">{{ now()->format('d/m/Y H:i') }}</span>
                    @auth
                        <span class="text-sm text-gray-600">{{ Auth::user()->name }}</span>
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 text-sm">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 text-sm">Login Admin</a>
                    @endauth
                </div>
            </div>
        </div>

        <main class="p-4 md:p-6">
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bottom Navigation (Mobile Only) -->
    @include('components.bottom-nav')

    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const toggle = document.getElementById('sidebarToggle');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            overlay.classList.remove('hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
        }

        if (toggle) {
            toggle.addEventListener('click', openSidebar);
        }

        // Close sidebar when clicking nav links on mobile
        document.querySelectorAll('#sidebar nav a').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            });
        });
    </script>
</body>
</html>
