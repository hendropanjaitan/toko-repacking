@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan stok, repacking, dan penjualan')

@section('content')
@php
    $months = collect($availableMonths)->filter()->values();
    if ($months->isEmpty()) {
        $months = collect([now()->format('Y-m')]);
    }

    $stats = [
        [
            'label' => 'Stok Ball',
            'value' => $totalStokBall,
            'unit'  => 'ball',
            'icon'  => 'archive',
            'ring'  => 'ring-violet-200',
            'chip'  => 'bg-violet-100 text-violet-600',
            'bar'   => 'bg-violet-500',
            'low'   => false,
        ],
        [
            'label' => 'Repack Sedang',
            'value' => $totalRepackSedang,
            'unit'  => 'pcs · Rp 7.000',
            'icon'  => 'cube',
            'ring'  => 'ring-emerald-200',
            'chip'  => 'bg-emerald-100 text-emerald-600',
            'bar'   => 'bg-emerald-500',
            'low'   => $totalRepackSedang < 5,
        ],
        [
            'label' => 'Repack Kecil',
            'value' => $totalRepackKecil,
            'unit'  => 'pcs · Rp 2.000',
            'icon'  => 'layers',
            'ring'  => 'ring-amber-200',
            'chip'  => 'bg-amber-100 text-amber-600',
            'bar'   => 'bg-amber-500',
            'low'   => $totalRepackKecil < 10,
        ],
    ];

    $quickActions = [
        ['route' => 'purchases.create',  'icon' => 'cart',      'label' => 'Beli Barang', 'desc' => 'Dari vendor',    'tone' => 'bg-sky-50 text-sky-600'],
        ['route' => 'repackings.create', 'icon' => 'layers',    'label' => 'Repacking',   'desc' => 'Pecah ball',     'tone' => 'bg-amber-50 text-amber-600'],
        ['route' => 'sales.create',      'icon' => 'banknotes', 'label' => 'Jual',        'desc' => 'Catat penjualan','tone' => 'bg-emerald-50 text-emerald-600'],
        ['route' => 'reports.index',     'icon' => 'chart-line','label' => 'Laporan',     'desc' => 'Laba & rekap',   'tone' => 'bg-indigo-50 text-indigo-600'],
    ];
@endphp

<div x-data="dashboard()" x-init="loadData(); checkStock(); setInterval(() => checkStock(), 30000)">

    <!-- ============ Toasts ============ -->
    <div class="fixed right-4 top-20 z-50 w-[calc(100%-2rem)] max-w-sm space-y-3 lg:top-24">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.show"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-8"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 translate-x-8"
                 :class="toast.type === 'danger' ? 'ring-rose-200' : 'ring-amber-200'"
                 class="flex items-start gap-3 rounded-2xl bg-white p-4 shadow-lift ring-1">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl"
                      :class="toast.type === 'danger' ? 'bg-rose-50 text-rose-600' : 'bg-amber-50 text-amber-600'">
                    <x-icon name="warning" class="h-5 w-5" />
                </span>
                <div class="flex-1">
                    <p class="text-sm font-bold text-slate-900" x-text="toast.title"></p>
                    <p class="mt-0.5 text-sm text-slate-600" x-text="toast.message"></p>
                </div>
                <button @click="dismissToast(toast.id)" class="text-slate-300 transition hover:text-slate-500">
                    <x-icon name="close" class="h-4 w-4" width="2.5" />
                </button>
            </div>
        </template>
    </div>

    <!-- ============ Stat cards ============ -->
    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4">
        @foreach($stats as $i => $s)
            <div class="card card-hover relative overflow-hidden p-4 sm:p-5 {{ $i === 2 ? 'col-span-2 sm:col-span-1' : '' }}">
                <span class="absolute inset-x-0 top-0 h-1 {{ $s['bar'] }}"></span>
                <div class="flex items-start justify-between gap-2">
                    <div class="min-w-0">
                        <p class="truncate text-[11px] font-bold uppercase tracking-wide text-slate-500 sm:text-xs">{{ $s['label'] }}</p>
                        <p class="mt-1.5 text-3xl font-extrabold tracking-tight text-slate-900 sm:mt-2 sm:text-4xl">{{ number_format($s['value'], 0, ',', '.') }}</p>
                        <p class="mt-1 truncate text-[11px] font-medium text-slate-400 sm:text-xs">{{ $s['unit'] }}</p>
                    </div>
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl sm:h-11 sm:w-11 sm:rounded-2xl {{ $s['chip'] }}">
                        <x-icon :name="$s['icon']" class="h-[18px] w-[18px] sm:h-5 sm:w-5" />
                    </span>
                </div>
                @if($s['low'])
                    <p class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-1 text-[11px] font-bold text-rose-600">
                        <x-icon name="warning" class="h-3.5 w-3.5" width="2" />
                        Stok menipis
                    </p>
                @endif
            </div>
        @endforeach
    </div>

    <!-- ============ Quick actions ============ -->
    <div class="mt-4 grid grid-cols-2 gap-3 lg:grid-cols-4">
        @foreach($quickActions as $a)
            <a href="{{ route($a['route']) }}" class="card card-hover card-press flex items-center gap-3 p-4">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $a['tone'] }}">
                    <x-icon :name="$a['icon']" class="h-5 w-5" />
                </span>
                <span class="min-w-0">
                    <span class="block truncate text-sm font-bold text-slate-800">{{ $a['label'] }}</span>
                    <span class="block truncate text-xs text-slate-400">{{ $a['desc'] }}</span>
                </span>
            </a>
        @endforeach
    </div>

    <!-- ============ Charts ============ -->
    <div class="mt-6 card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 p-5">
            <div>
                <h2 class="text-base font-bold text-slate-900">Perputaran Barang</h2>
                <p class="mt-0.5 text-xs text-slate-500">Perbandingan stok tersisa dan yang sudah terjual</p>
            </div>
            <div class="relative">
                <span class="pointer-events-none absolute inset-y-0 left-0 flex w-10 items-center justify-center text-slate-400">
                    <x-icon name="calendar" class="h-4 w-4" />
                </span>
                <select x-model="selectedMonth" @change="loadData()"
                        class="appearance-none rounded-xl border-0 bg-slate-50 py-2.5 pl-10 pr-9 text-sm font-semibold text-slate-700 ring-1 ring-inset ring-slate-200 transition focus:bg-white focus:outline-none focus:ring-2 focus:ring-inset focus:ring-brand-500">
                    @foreach($months as $month)
                        <option value="{{ $month }}">{{ \Carbon\Carbon::parse($month . '-01')->translatedFormat('F Y') }}</option>
                    @endforeach
                </select>
                <span class="pointer-events-none absolute inset-y-0 right-0 flex w-9 items-center justify-center text-slate-400">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                    </svg>
                </span>
            </div>
        </div>

        <!-- Mobile tabs -->
        <div class="flex gap-1 border-b border-slate-100 px-3 md:hidden">
            @foreach([['ball','Ball'],['sedang','Sedang'],['kecil','Kecil']] as [$key, $label])
                <button @click="activePieTab = '{{ $key }}'"
                        :class="activePieTab === '{{ $key }}' ? 'border-brand-700 text-brand-700' : 'border-transparent text-slate-400'"
                        class="flex-1 border-b-2 py-3 text-sm font-bold transition">{{ $label }}</button>
            @endforeach
        </div>

        <div class="p-5">
            <!-- Mobile: one chart at a time -->
            <div class="md:hidden">
                @foreach([['ball','pieBallMobile'],['sedang','pieSedangMobile'],['kecil','pieKecilMobile']] as [$key, $canvas])
                    <div x-show="activePieTab === '{{ $key }}'" class="flex justify-center" style="height: 240px;">
                        <canvas id="{{ $canvas }}"></canvas>
                    </div>
                @endforeach
            </div>

            <!-- Desktop: three up -->
            <div class="hidden gap-6 md:grid md:grid-cols-3">
                @foreach([
                    ['Ball', 'pieBall', 'bg-violet-500'],
                    ['Repack Sedang', 'pieSedang', 'bg-emerald-500'],
                    ['Repack Kecil', 'pieKecil', 'bg-amber-500'],
                ] as [$title, $canvas, $dot])
                    <div class="rounded-2xl bg-slate-50/70 p-4 text-center ring-1 ring-slate-100">
                        <h3 class="mb-3 inline-flex items-center gap-2 text-sm font-bold text-slate-700">
                            <span class="h-2 w-2 rounded-full {{ $dot }}"></span>{{ $title }}
                        </h3>
                        <div style="height: 210px;" class="flex items-center justify-center">
                            <canvas id="{{ $canvas }}"></canvas>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- ============ Bar chart ============ -->
    <div class="mt-4 card p-5">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Penjualan Harian</h2>
                <p class="mt-0.5 text-xs text-slate-500">Jumlah item terjual per hari</p>
            </div>
            <span class="hidden h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700 sm:flex">
                <x-icon name="chart-bar" class="h-5 w-5" />
            </span>
        </div>
        <div style="height: 260px;">
            <canvas id="salesChart"></canvas>
        </div>
        <p x-show="barEmpty" x-cloak class="py-6 text-center text-sm text-slate-400">Belum ada penjualan pada bulan ini.</p>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    let pieBallChart, pieSedangChart, pieKecilChart;
    let pieBallMobileChart, pieSedangMobileChart, pieKecilMobileChart;
    let barChart;

    const FONT = '"Plus Jakarta Sans", -apple-system, sans-serif';

    // Angka stok besar di tengah doughnut
    const centerTextPlugin = {
        id: 'centerText',
        afterDraw(chart) {
            if (chart.config.type !== 'doughnut') return;
            const { ctx, chartArea } = chart;
            const opts = chart.config.options.plugins.centerText || {};
            if (opts.stockValue === undefined || opts.stockValue === null) return;

            const cx = (chartArea.left + chartArea.right) / 2;
            const cy = (chartArea.top + chartArea.bottom) / 2;

            ctx.save();
            ctx.font = '800 30px ' + FONT;
            ctx.fillStyle = '#0f172a';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(opts.stockValue, cx, cy - 9);
            ctx.font = '600 11px ' + FONT;
            ctx.fillStyle = '#94a3b8';
            ctx.fillText(opts.stockLabel || '', cx, cy + 14);
            ctx.restore();
        }
    };
    Chart.register(centerTextPlugin);

    function createPieChart(canvasId, data, colors, stockValue, stockLabel) {
        const el = document.getElementById(canvasId);
        if (!el) return null;
        return new Chart(el.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Tersisa', 'Terjual'],
                datasets: [{
                    data: [data.tersisa, data.terjual],
                    backgroundColor: colors,
                    borderWidth: 0,
                    hoverOffset: 6,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: {
                    centerText: { stockValue: stockValue, stockLabel: stockLabel },
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 8, boxHeight: 8, usePointStyle: true, pointStyle: 'circle', padding: 14, font: { size: 11, family: FONT, weight: '600' }, color: '#64748b' }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a', padding: 10, cornerRadius: 10, displayColors: false,
                        titleFont: { family: FONT }, bodyFont: { family: FONT, weight: '600' },
                        callbacks: {
                            label: function (ctx) {
                                const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? Math.round((ctx.raw / total) * 100) : 0;
                                return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    function createBarChart(labels, ball, repack7000, repack2000) {
        const el = document.getElementById('salesChart');
        if (!el) return null;
        return new Chart(el.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Ball',          data: ball,        backgroundColor: '#8b5cf6', borderRadius: 6, maxBarThickness: 28 },
                    { label: 'Repack Sedang', data: repack7000,  backgroundColor: '#10b981', borderRadius: 6, maxBarThickness: 28 },
                    { label: 'Repack Kecil',  data: repack2000,  backgroundColor: '#f59e0b', borderRadius: 6, maxBarThickness: 28 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top', align: 'end',
                        labels: { boxWidth: 8, boxHeight: 8, usePointStyle: true, pointStyle: 'circle', padding: 16, font: { size: 11, family: FONT, weight: '600' }, color: '#64748b' }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a', padding: 10, cornerRadius: 10,
                        titleFont: { family: FONT }, bodyFont: { family: FONT }
                    }
                },
                scales: {
                    x: { grid: { display: false }, border: { display: false }, ticks: { font: { size: 11, family: FONT, weight: '600' }, color: '#94a3b8' } },
                    y: { beginAtZero: true, border: { display: false }, grid: { color: '#f1f5f9' }, ticks: { stepSize: 1, precision: 0, font: { size: 11, family: FONT }, color: '#94a3b8' } }
                }
            }
        });
    }

    function dashboard() {
        return {
            selectedMonth: '{{ $months->first() }}',
            activePieTab: 'ball',
            barEmpty: false,
            toasts: [],
            toastId: 0,
            lastAlertState: {},

            async loadData() {
                try {
                    const res = await fetch('{{ url("dashboard-data") }}/' + this.selectedMonth, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    [pieBallChart, pieSedangChart, pieKecilChart,
                     pieBallMobileChart, pieSedangMobileChart, pieKecilMobileChart,
                     barChart].forEach(c => c && c.destroy());

                    const violet  = ['#8b5cf6', '#ddd6fe'];
                    const emerald = ['#10b981', '#a7f3d0'];
                    const amber   = ['#f59e0b', '#fde68a'];

                    pieBallChart   = createPieChart('pieBall',   data.pie.ball,        violet,  data.ball_stock,   'Sisa');
                    pieSedangChart = createPieChart('pieSedang', data.pie.repack_7000, emerald, data.sedang_stock, 'Sisa');
                    pieKecilChart  = createPieChart('pieKecil',  data.pie.repack_2000, amber,   data.kecil_stock,  'Sisa');

                    pieBallMobileChart   = createPieChart('pieBallMobile',   data.pie.ball,        violet,  data.ball_stock,   'Sisa');
                    pieSedangMobileChart = createPieChart('pieSedangMobile', data.pie.repack_7000, emerald, data.sedang_stock, 'Sisa');
                    pieKecilMobileChart  = createPieChart('pieKecilMobile',  data.pie.repack_2000, amber,   data.kecil_stock,  'Sisa');

                    this.barEmpty = !data.bar.labels || data.bar.labels.length === 0;
                    barChart = createBarChart(data.bar.labels, data.bar.ball, data.bar.repack_7000, data.bar.repack_2000);
                } catch (e) {
                    console.error('Gagal load data dashboard:', e);
                }
            },

            async checkStock() {
                try {
                    const res = await fetch('{{ route("stock-status") }}', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    if (data.repack_7000.alert && !this.lastAlertState['repack_7000']) {
                        this.showToast('danger', 'Stok Repack Sedang menipis', 'Tersisa ' + data.repack_7000.stock + ' pcs (minimal ' + data.repack_7000.threshold + ').');
                    }
                    if (data.repack_2000.alert && !this.lastAlertState['repack_2000']) {
                        this.showToast('warning', 'Stok Repack Kecil menipis', 'Tersisa ' + data.repack_2000.stock + ' pcs (minimal ' + data.repack_2000.threshold + ').');
                    }
                    this.lastAlertState['repack_7000'] = data.repack_7000.alert;
                    this.lastAlertState['repack_2000'] = data.repack_2000.alert;
                } catch (e) {
                    console.error('Gagal cek stok:', e);
                }
            },

            showToast(type, title, message) {
                const id = ++this.toastId;
                this.toasts.push({ id, type, title, message, show: true });
                setTimeout(() => this.dismissToast(id), 8000);
            },

            dismissToast(id) {
                const t = this.toasts.find(t => t.id === id);
                if (t) t.show = false;
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
            }
        }
    }
</script>
@endpush
