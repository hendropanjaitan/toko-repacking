<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="theme-color" content="#0369a1">
    <title>@yield('title', 'Dashboard') &middot; Toko LYO</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', '-apple-system', 'Segoe UI', 'Roboto', 'sans-serif'],
                    },
                    colors: {
                        /* Palet brand = biru langit */
                        brand: {
                            50: '#f0f9ff', 100: '#e0f2fe', 200: '#bae6fd', 300: '#7dd3fc',
                            400: '#38bdf8', 500: '#0ea5e9', 600: '#0284c7', 700: '#0369a1',
                            800: '#075985', 900: '#0c4a6e', 950: '#082f49',
                        },
                    },
                    boxShadow: {
                        soft: '0 1px 2px 0 rgb(15 23 42 / 0.04), 0 4px 16px -4px rgb(15 23 42 / 0.08)',
                        lift: '0 2px 4px -1px rgb(15 23 42 / 0.06), 0 12px 28px -8px rgb(15 23 42 / 0.14)',
                    },
                    keyframes: {
                        'fade-up': { '0%': { opacity: 0, transform: 'translateY(8px)' }, '100%': { opacity: 1, transform: 'translateY(0)' } },
                    },
                    animation: { 'fade-up': 'fade-up .35s ease-out both' },
                },
            },
        }
    </script>

    <style type="text/tailwindcss">
        @layer components {
            /* ---------- Buttons ---------- */
            .btn        { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all duration-150 active:scale-[.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2; }
            .btn-primary{ @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all duration-150 active:scale-[.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 bg-brand-700 text-white shadow-lg shadow-brand-700/25 hover:bg-brand-800 focus-visible:ring-brand-600; }
            .btn-ghost  { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all duration-150 active:scale-[.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 bg-white text-slate-700 ring-1 ring-inset ring-slate-200 hover:bg-slate-50 hover:ring-slate-300 focus-visible:ring-slate-400; }
            .btn-danger { @apply inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all duration-150 active:scale-[.97] focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 bg-rose-600 text-white shadow-lg shadow-rose-600/25 hover:bg-rose-700 focus-visible:ring-rose-500; }
            .btn-sm     { @apply px-3 py-2 text-xs rounded-lg; }

            /* ---------- Icon buttons in tables/cards ---------- */
            .icon-btn       { @apply inline-flex h-9 w-9 items-center justify-center rounded-lg transition-colors; }
            .icon-btn-view  { @apply inline-flex h-9 w-9 items-center justify-center rounded-lg transition-colors text-slate-400 hover:bg-emerald-50 hover:text-emerald-600; }
            .icon-btn-edit  { @apply inline-flex h-9 w-9 items-center justify-center rounded-lg transition-colors text-slate-400 hover:bg-brand-50 hover:text-brand-700; }
            .icon-btn-del   { @apply inline-flex h-9 w-9 items-center justify-center rounded-lg transition-colors text-slate-400 hover:bg-rose-50 hover:text-rose-600; }

            /* ---------- Surfaces ---------- */
            .card       { @apply rounded-2xl bg-white shadow-soft ring-1 ring-slate-900/5; }
            .card-hover { @apply transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lift; }

            /* ---------- Forms ---------- */
            .label      { @apply mb-1.5 block text-sm font-semibold text-slate-700; }
            .input      { @apply w-full rounded-xl border-0 bg-slate-50 px-3.5 py-2.5 text-sm text-slate-900 ring-1 ring-inset ring-slate-200 transition placeholder:text-slate-400 focus:bg-white focus:ring-2 focus:ring-inset focus:ring-brand-500; }
            .input-sm   { @apply px-3 py-2 text-sm; }

            /* ---------- Tables ---------- */
            .th         { @apply px-4 py-3 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500; }
            .td         { @apply px-4 py-3.5 text-sm text-slate-700; }

            /* ---------- Badges ---------- */
            .badge      { @apply inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold; }

            /* ---------- Sidebar links (tema biru air) ---------- */
            .nav-link      { @apply flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-sky-50/85 transition-all duration-150 hover:bg-white/10 hover:text-white; }
            .nav-link-on   { @apply bg-white text-sky-800 shadow-lg shadow-sky-950/30 hover:bg-white hover:text-sky-800; }
            .nav-ico       { @apply flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-white/10 text-sky-100/80 transition-colors group-hover:text-white; }
            .nav-ico-on    { @apply bg-sky-100 text-sky-700; }
            .nav-group     { @apply px-3 pb-1.5 pt-5 text-[10px] font-bold uppercase tracking-[0.12em] text-sky-200/70; }
        }
    </style>

    <style>
        body { -webkit-tap-highlight-color: transparent; }
        .bottom-nav-spacing { padding-bottom: calc(84px + env(safe-area-inset-bottom)); }
        @media (min-width: 1024px) { .bottom-nav-spacing { padding-bottom: 2rem; } }
        .card-press { transition: transform .1s ease; }
        .card-press:active { transform: scale(.98); }
        .tab-active { color: #0369a1; border-bottom: 2px solid #0369a1; }
        /* thin scrollbar for sidebar */
        .thin-scroll::-webkit-scrollbar { width: 6px; }
        .thin-scroll::-webkit-scrollbar-thumb { background: rgb(255 255 255 / .12); border-radius: 9999px; }
    </style>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @stack('head')
</head>

<body class="min-h-screen bg-sky-100/70 font-sans text-slate-800 antialiased">

@php
    // Zona waktu aplikasi sudah Asia/Jakarta, jadi now() langsung memakai WIB.
    $jakartaNow = now();
    $hour = (int) $jakartaNow->format('G');
    $greeting = match (true) {
        $hour < 11 => 'Selamat pagi',
        $hour < 15 => 'Selamat siang',
        $hour < 18 => 'Selamat sore',
        default    => 'Selamat malam',
    };

    $navSections = [
        ['label' => null, 'items' => [
            ['route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'home', 'label' => 'Dashboard'],
        ]],
        ['label' => 'Master Data', 'items' => [
            ['route' => 'vendors.index',  'active' => 'vendors.*',  'icon' => 'storefront', 'label' => 'Vendor'],
            ['route' => 'products.index', 'active' => 'products.*', 'icon' => 'cube',       'label' => 'Barang'],
            ['route' => 'barcodes.index', 'active' => 'barcodes.*', 'icon' => 'barcode',    'label' => 'Label QR Code'],
        ]],
        ['label' => 'Transaksi', 'items' => [
            ['route' => 'purchases.index',  'active' => 'purchases.*',  'icon' => 'cart',      'label' => 'Pembelian'],
            ['route' => 'repackings.index', 'active' => 'repackings.*', 'icon' => 'layers',    'label' => 'Repacking'],
            ['route' => 'sales.index',      'active' => 'sales.*',      'icon' => 'banknotes', 'label' => 'Penjualan'],
        ]],
        ['label' => 'Analisa', 'items' => [
            ['route' => 'stock.index',   'active' => 'stock.*',   'icon' => 'clipboard',  'label' => 'Stok'],
            ['route' => 'reports.index', 'active' => 'reports.*', 'icon' => 'chart-line', 'label' => 'Laporan'],
        ]],
    ];
@endphp

<!-- ============ MOBILE TOP BAR ============ -->
<header class="fixed inset-x-0 top-0 z-40 overflow-hidden bg-gradient-to-r from-sky-800 via-sky-700 to-cyan-700 shadow-lg shadow-sky-900/20 lg:hidden">
    <span class="pointer-events-none absolute -right-10 -top-16 h-40 w-40 rounded-full bg-cyan-300/20 blur-2xl"></span>
    <div class="relative flex h-14 items-center justify-between px-4">
        <div class="flex items-center gap-3">
            <button id="sidebarToggle" class="-ml-1 rounded-lg p-1.5 text-white/90 transition hover:bg-white/15 hover:text-white" aria-label="Buka menu">
                <x-icon name="menu" class="h-6 w-6" />
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-white text-[10px] font-extrabold text-sky-700 shadow-md shadow-sky-950/30">LYO</span>
                <span class="text-[15px] font-extrabold tracking-tight text-white">Toko LYO</span>
            </a>
        </div>
        @auth
            <a href="{{ route('profile.edit') }}" class="flex h-9 w-9 items-center justify-center rounded-full bg-white/20 text-xs font-bold text-white ring-1 ring-white/30 transition active:scale-95">
                {{ Str::upper(Str::substr(Auth::user()->name, 0, 2)) }}
            </a>
        @endauth
    </div>
</header>

<!-- ============ SIDEBAR ============ -->
<div id="sidebarOverlay" class="fixed inset-0 z-40 hidden bg-slate-900/60 backdrop-blur-sm lg:hidden" onclick="closeSidebar()"></div>

<aside id="sidebar"
       class="thin-scroll fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col overflow-y-auto bg-sky-700 bg-gradient-to-b from-cyan-700 via-sky-700 to-sky-900 transition-transform duration-300 ease-out lg:w-64 lg:translate-x-0">

    <!-- Brand -->
    <div class="flex items-center justify-between px-5 pb-5 pt-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-white text-xs font-extrabold text-sky-700 shadow-lg shadow-sky-950/40">LYO</span>
            <span class="leading-tight">
                <span class="block text-base font-extrabold tracking-tight text-white">Toko LYO</span>
                <span class="block text-[11px] font-medium text-sky-200/80">Penjualan &amp; Repacking</span>
            </span>
        </a>
        <button onclick="closeSidebar()" class="rounded-lg p-1.5 text-sky-100/80 hover:bg-white/10 hover:text-white lg:hidden" aria-label="Tutup menu">
            <x-icon name="close" class="h-5 w-5" />
        </button>
    </div>

    <!-- Nav -->
    <nav class="flex-1 px-3 pb-4">
        @foreach($navSections as $section)
            @if($section['label'])
                <p class="nav-group">{{ $section['label'] }}</p>
            @endif
            @foreach($section['items'] as $item)
                @php $on = request()->routeIs($item['active']); @endphp
                <a href="{{ route($item['route']) }}" class="group nav-link mb-1 {{ $on ? 'nav-link-on' : '' }}">
                    <span class="nav-ico {{ $on ? 'nav-ico-on' : '' }}">
                        <x-icon :name="$item['icon']" class="h-[18px] w-[18px]" />
                    </span>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if($on)<span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>@endif
                </a>
            @endforeach
        @endforeach
    </nav>

    <!-- User card -->
    @auth
    <div class="mx-3 mb-4 rounded-2xl bg-white/10 p-3 ring-1 ring-white/20">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/25 text-[11px] font-bold text-white">
                {{ Str::upper(Str::substr(Auth::user()->name, 0, 2)) }}
            </span>
            <div class="min-w-0 flex-1">
                <p class="truncate text-sm font-semibold text-white">{{ Auth::user()->name }}</p>
                <p class="truncate text-[11px] text-sky-200/80">{{ Auth::user()->email }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-lg p-2 text-sky-100/80 transition hover:bg-rose-500/25 hover:text-rose-200" title="Logout">
                    <x-icon name="logout" class="h-[18px] w-[18px]" />
                </button>
            </form>
        </div>
    </div>
    @endauth
</aside>

<!-- ============ MAIN ============ -->
<div class="min-h-screen bottom-nav-spacing pt-14 lg:ml-64 lg:pt-0">

    <!-- Desktop top bar -->
    <header class="sticky top-0 z-30 hidden overflow-hidden bg-gradient-to-r from-sky-800 via-sky-700 to-cyan-700 shadow-lg shadow-sky-900/20 lg:block">
        <span class="pointer-events-none absolute -right-16 -top-24 h-56 w-56 rounded-full bg-cyan-300/20 blur-3xl"></span>
        <span class="pointer-events-none absolute -bottom-20 left-1/3 h-40 w-40 rounded-full bg-sky-400/15 blur-3xl"></span>

        <div class="relative flex h-[72px] items-center justify-between px-8">
            <!-- Breadcrumb -->
            <div class="flex items-center gap-2.5 text-sm">
                <a href="{{ route('dashboard') }}"
                   class="flex h-9 w-9 items-center justify-center rounded-xl bg-white/15 text-white ring-1 ring-white/20 transition hover:bg-white/25">
                    <x-icon name="home" class="h-[18px] w-[18px]" />
                </a>
                <span class="font-medium text-sky-200/80">Toko LYO</span>
                <x-icon name="chevron-right" class="h-3 w-3 text-sky-300/60" width="3" />
                <span class="font-bold text-white">@yield('title', 'Dashboard')</span>
            </div>

            <!-- Tanggal + user -->
            <div class="flex items-center gap-2.5">
                <span class="inline-flex items-center gap-2 rounded-xl bg-white/15 px-3.5 py-2 text-xs font-semibold text-white ring-1 ring-white/20">
                    <x-icon name="calendar" class="h-4 w-4 text-sky-200" />
                    {{ $jakartaNow->translatedFormat('d M Y') }}
                </span>

                @auth
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-2.5 rounded-xl bg-white/15 py-1.5 pl-1.5 pr-4 ring-1 ring-white/20 transition hover:bg-white/25">
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-[11px] font-extrabold text-sky-700">
                            {{ Str::upper(Str::substr(Auth::user()->name, 0, 2)) }}
                        </span>
                        <span class="leading-tight">
                            <span class="block text-[11px] font-medium text-sky-200/90">{{ $greeting }},</span>
                            <span class="block text-sm font-bold text-white">{{ Str::before(Auth::user()->name, ' ') }}</span>
                        </span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto w-full max-w-7xl px-4 py-5 sm:px-6 lg:px-8 lg:py-8">

        <!-- Page header -->
        <div class="mb-5 flex flex-wrap items-end justify-between gap-3 sm:mb-6">
            <div>
                <h1 class="text-[22px] font-extrabold tracking-tight text-slate-900 sm:text-3xl">@yield('title', 'Dashboard')</h1>
                @hasSection('subtitle')
                    <p class="mt-1 text-sm text-slate-500">@yield('subtitle')</p>
                @endif
            </div>
            <div class="flex items-center gap-2">@yield('actions')</div>
        </div>

        <!-- Flash / errors -->
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 flex items-start gap-3 rounded-2xl bg-emerald-50 p-4 ring-1 ring-emerald-200">
                <x-icon name="check" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                <p class="flex-1 text-sm font-medium text-emerald-800">{{ session('success') }}</p>
                <button @click="show = false" class="text-emerald-500 transition hover:text-emerald-700">
                    <x-icon name="close" class="h-4 w-4" width="2.5" />
                </button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 flex items-start gap-3 rounded-2xl bg-rose-50 p-4 ring-1 ring-rose-200">
                <x-icon name="x-circle" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                <p class="flex-1 text-sm font-medium text-rose-800">{{ session('error') }}</p>
                <button @click="show = false" class="text-rose-500 transition hover:text-rose-700">
                    <x-icon name="close" class="h-4 w-4" width="2.5" />
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 flex items-start gap-3 rounded-2xl bg-rose-50 p-4 ring-1 ring-rose-200">
                <x-icon name="warning" class="mt-0.5 h-5 w-5 shrink-0 text-rose-600" />
                <div class="flex-1">
                    <p class="text-sm font-bold text-rose-800">Periksa kembali isian berikut</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-sm text-rose-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <div class="animate-fade-up">
            @yield('content')
        </div>
    </main>
</div>

@include('components.bottom-nav')

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const toggle  = document.getElementById('sidebarToggle');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
        document.body.style.overflow = '';
    }

    toggle?.addEventListener('click', openSidebar);

    document.querySelectorAll('#sidebar nav a').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth < 1024) closeSidebar();
        });
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && window.innerWidth < 1024) closeSidebar();
    });
</script>

@stack('scripts')
</body>
</html>
