@php
    $tabs = [
        ['route' => 'dashboard',       'active' => 'dashboard',   'icon' => 'home',      'label' => 'Beranda'],
        ['route' => 'purchases.index', 'active' => 'purchases.*', 'icon' => 'cart',      'label' => 'Beli'],
        null, // slot for the center action button
        ['route' => 'stock.index',     'active' => 'stock.*',     'icon' => 'clipboard', 'label' => 'Stok'],
    ];
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 lg:hidden" style="padding-bottom: env(safe-area-inset-bottom);">
    <div class="border-t border-slate-200/80 bg-white/90 backdrop-blur-xl">
        <div class="mx-auto grid max-w-lg grid-cols-5">

            @foreach($tabs as $tab)
                @if($tab === null)
                    {{-- Center floating action: Jual --}}
                    <a href="{{ route('sales.create') }}" class="flex flex-col items-center justify-end pb-1.5">
                        <span class="-mt-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-brand-500 to-brand-700 text-white shadow-xl shadow-brand-700/40 ring-4 ring-white transition active:scale-90">
                            <x-icon name="plus" class="h-7 w-7" width="2.2" />
                        </span>
                        <span class="mt-1 text-[10px] font-bold text-brand-700">Jual</span>
                    </a>
                @else
                    @php $on = request()->routeIs($tab['active']); @endphp
                    <a href="{{ route($tab['route']) }}" class="group flex flex-col items-center gap-0.5 py-2.5">
                        <span class="flex h-8 w-12 items-center justify-center rounded-full transition-colors {{ $on ? 'bg-brand-50 text-brand-700' : 'text-slate-400 group-active:bg-slate-100' }}">
                            <x-icon :name="$tab['icon']" class="h-[22px] w-[22px]" :width="$on ? '2' : '1.6'" />
                        </span>
                        <span class="text-[10px] {{ $on ? 'font-bold text-brand-700' : 'font-medium text-slate-500' }}">{{ $tab['label'] }}</span>
                    </a>
                @endif
            @endforeach

            {{-- More menu --}}
            @php $moreOn = request()->routeIs('vendors.*', 'products.*', 'barcodes.*', 'repackings.*', 'reports.*', 'profile.*'); @endphp
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="group flex w-full flex-col items-center gap-0.5 py-2.5">
                    <span class="flex h-8 w-12 items-center justify-center rounded-full transition-colors"
                          :class="open ? 'bg-brand-50 text-brand-700' : '{{ $moreOn ? 'bg-brand-50 text-brand-700' : 'text-slate-400 group-active:bg-slate-100' }}'">
                        <x-icon name="layers" class="h-[22px] w-[22px]" />
                    </span>
                    <span class="text-[10px] {{ $moreOn ? 'font-bold text-brand-700' : 'font-medium text-slate-500' }}">Lainnya</span>
                </button>

                <div x-show="open" @click.away="open = false" x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-3 scale-95"
                     class="absolute bottom-full right-2 mb-3 w-56 origin-bottom-right overflow-hidden rounded-2xl bg-white p-1.5 shadow-2xl shadow-slate-900/20 ring-1 ring-slate-900/10">

                    @foreach([
                        ['route' => 'vendors.index',    'icon' => 'storefront', 'label' => 'Vendor',    'tone' => 'text-sky-600 bg-sky-50'],
                        ['route' => 'products.index',   'icon' => 'cube',       'label' => 'Barang',    'tone' => 'text-violet-600 bg-violet-50'],
                        ['route' => 'barcodes.index',   'icon' => 'barcode',    'label' => 'Label QR Code', 'tone' => 'text-brand-700 bg-brand-50'],
                        ['route' => 'repackings.index', 'icon' => 'layers',     'label' => 'Repacking', 'tone' => 'text-amber-600 bg-amber-50'],
                        ['route' => 'reports.index',    'icon' => 'chart-line', 'label' => 'Laporan',   'tone' => 'text-emerald-600 bg-emerald-50'],
                        ['route' => 'profile.edit',     'icon' => 'user',       'label' => 'Profil',    'tone' => 'text-slate-600 bg-slate-100'],
                    ] as $m)
                        <a href="{{ route($m['route']) }}" class="flex items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $m['tone'] }}">
                                <x-icon :name="$m['icon']" class="h-[18px] w-[18px]" />
                            </span>
                            {{ $m['label'] }}
                        </a>
                    @endforeach

                    <div class="my-1.5 h-px bg-slate-100"></div>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-2.5 py-2.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-rose-50">
                                <x-icon name="logout" class="h-[18px] w-[18px]" />
                            </span>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>

<style>[x-cloak] { display: none !important; }</style>
