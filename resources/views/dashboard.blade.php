@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div x-data="stockMonitor()" x-init="checkStock(); setInterval(checkStock, 30000)">
    <!-- Toast Notifications -->
    <div class="fixed top-20 right-4 z-50 space-y-3" style="max-width: 380px;">
        <template x-for="toast in toasts" :key="toast.id">
            <div x-show="toast.show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-x-8"
                x-transition:enter-end="opacity-100 translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 translate-x-0"
                x-transition:leave-end="opacity-0 translate-x-8"
                :class="toast.type === 'danger' ? 'bg-red-50 border-red-400 text-red-700' : 'bg-yellow-50 border-yellow-400 text-yellow-700'"
                class="border rounded-lg shadow-lg p-4 flex items-start gap-3">
                <div class="flex-shrink-0 mt-0.5">
                    <svg x-show="toast.type === 'danger'" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <svg x-show="toast.type === 'warning'" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-sm" x-text="toast.title"></p>
                    <p class="text-sm mt-1" x-text="toast.message"></p>
                </div>
                <button @click="dismissToast(toast.id)" class="flex-shrink-0 ml-2 opacity-50 hover:opacity-100">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </button>
            </div>
        </template>
    </div>

    <div class="py-12" x-data="dashboard()" x-init="loadData()">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <!-- Filter Bulan -->
            <div>
                <label class="text-sm font-medium text-gray-500 block mb-1">Filter Bulan</label>
                <select x-model="selectedMonth" @change="loadData()" class="w-full md:w-auto border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200 focus:border-blue-400 px-4 py-2">
                    @foreach($availableMonths as $month)
                        <option value="{{ $month }}">{{ \Carbon\Carbon::parse($month . '-01')->format('F Y') }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Pie Chart with Tabs (Mobile) / 3 Charts side-by-side (Desktop) -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Mobile: Tab Navigation -->
                <div class="md:hidden flex border-b">
                    <button @click="activePieTab = 'ball'" :class="activePieTab === 'ball' ? 'tab-active' : 'text-gray-500'" class="flex-1 py-3 text-sm font-medium text-center transition">Ball</button>
                    <button @click="activePieTab = 'sedang'" :class="activePieTab === 'sedang' ? 'tab-active' : 'text-gray-500'" class="flex-1 py-3 text-sm font-medium text-center transition">Sedang</button>
                    <button @click="activePieTab = 'kecil'" :class="activePieTab === 'kecil' ? 'tab-active' : 'text-gray-500'" class="flex-1 py-3 text-sm font-medium text-center transition">Kecil</button>
                </div>
                <div class="p-4">
                    <!-- Mobile: Single chart with tabs -->
                    <div class="md:hidden">
                        <div x-show="activePieTab === 'ball'" class="flex justify-center" style="height: 220px;">
                            <canvas id="pieBallMobile"></canvas>
                        </div>
                        <div x-show="activePieTab === 'sedang'" class="flex justify-center" style="height: 220px;">
                            <canvas id="pieSedangMobile"></canvas>
                        </div>
                        <div x-show="activePieTab === 'kecil'" class="flex justify-center" style="height: 220px;">
                            <canvas id="pieKecilMobile"></canvas>
                        </div>
                    </div>
                    <!-- Desktop: 3 charts side by side -->
                    <div class="hidden md:grid md:grid-cols-3 gap-6">
                        <div class="text-center">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Ball</h3>
                            <div style="height: 200px;" class="flex items-center justify-center">
                                <canvas id="pieBall"></canvas>
                            </div>
                        </div>
                        <div class="text-center">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Repack Sedang (7000)</h3>
                            <div style="height: 200px;" class="flex items-center justify-center">
                                <canvas id="pieSedang"></canvas>
                            </div>
                        </div>
                        <div class="text-center">
                            <h3 class="text-sm font-semibold text-gray-700 mb-3">Repack Kecil (2000)</h3>
                            <div style="height: 200px;" class="flex items-center justify-center">
                                <canvas id="pieKecil"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bar Chart -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-4 sm:p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Penjualan Harian</h3>
                    <div style="height: 250px;">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    let pieBallChart, pieSedangChart, pieKecilChart;
    let pieBallMobileChart, pieSedangMobileChart, pieKecilMobileChart;
    let barChart;

    // Plugin untuk menampilkan angka stok di tengah doughnut
    const centerTextPlugin = {
        id: 'centerText',
        afterDraw(chart) {
            if (chart.config.type !== 'doughnut') return;
            const { ctx, chartArea } = chart;
            const stockValue = chart.config.options.plugins.centerText?.stockValue ?? '';
            const stockLabel = chart.config.options.plugins.centerText?.stockLabel ?? '';
            if (!stockValue && stockValue !== 0) return;

            const centerX = (chartArea.left + chartArea.right) / 2;
            const centerY = (chartArea.top + chartArea.bottom) / 2;

            ctx.save();
            // Angka stok (besar)
            ctx.font = 'bold 28px -apple-system, sans-serif';
            ctx.fillStyle = '#1f2937';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(stockValue, centerX, centerY - 8);
            // Label "Sisa"
            ctx.font = '11px -apple-system, sans-serif';
            ctx.fillStyle = '#6b7280';
            ctx.fillText(stockLabel, centerX, centerY + 14);
            ctx.restore();
        }
    };

    Chart.register(centerTextPlugin);

    function createPieChart(canvasId, data, colors, stockValue, stockLabel) {
        const ctx = document.getElementById(canvasId);
        if (!ctx) return null;
        return new Chart(ctx.getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: ['Tersisa', 'Terjual'],
                datasets: [{
                    data: [data.tersisa, data.terjual],
                    backgroundColor: colors,
                    borderWidth: 0,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '55%',
                plugins: {
                    centerText: { stockValue: stockValue, stockLabel: stockLabel },
                    legend: {
                        position: 'bottom',
                        labels: { boxWidth: 12, padding: 8, font: { size: 11 } }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const pct = total > 0 ? Math.round((context.raw / total) * 100) : 0;
                                return context.label + ': ' + context.raw + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

    function createBarChart(labels, ball, repack7000, repack2000) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        return new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    { label: 'Ball', data: ball, backgroundColor: 'rgba(59,130,246,0.7)', borderRadius: 4 },
                    { label: 'Repack Sedang', data: repack7000, backgroundColor: 'rgba(34,197,94,0.7)', borderRadius: 4 },
                    { label: 'Repack Kecil', data: repack2000, backgroundColor: 'rgba(234,179,8,0.7)', borderRadius: 4 },
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'top' } },
                scales: {
                    x: { grid: { display: false }, ticks: { maxRotation: 45, minRotation: 45 } },
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, title: { display: true, text: 'Jumlah' } }
                }
            }
        });
    }

    function dashboard() {
        return {
            selectedMonth: '{{ now()->format("Y-m") }}',
            activePieTab: 'ball',
            toasts: [],
            toastId: 0,
            lastAlertState: {},

            async loadData() {
                try {
                    const res = await fetch('{{ url("dashboard-data") }}/' + this.selectedMonth, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const data = await res.json();

                    // Destroy old charts
                    if (pieBallChart) pieBallChart.destroy();
                    if (pieSedangChart) pieSedangChart.destroy();
                    if (pieKecilChart) pieKecilChart.destroy();
                    if (pieBallMobileChart) pieBallMobileChart.destroy();
                    if (pieSedangMobileChart) pieSedangMobileChart.destroy();
                    if (pieKecilMobileChart) pieKecilMobileChart.destroy();
                    if (barChart) barChart.destroy();

                    // Desktop charts
                    pieBallChart = createPieChart('pieBall', data.pie.ball, ['#3b82f6', '#93c5fd'], data.ball_stock, 'Stok Sisa');
                    pieSedangChart = createPieChart('pieSedang', data.pie.repack_7000, ['#22c55e', '#86efac'], data.sedang_stock, 'Stok Sisa');
                    pieKecilChart = createPieChart('pieKecil', data.pie.repack_2000, ['#eab308', '#fde047'], data.kecil_stock, 'Stok Sisa');

                    // Mobile charts
                    pieBallMobileChart = createPieChart('pieBallMobile', data.pie.ball, ['#3b82f6', '#93c5fd'], data.ball_stock, 'Stok Sisa');
                    pieSedangMobileChart = createPieChart('pieSedangMobile', data.pie.repack_7000, ['#22c55e', '#86efac'], data.sedang_stock, 'Stok Sisa');
                    pieKecilMobileChart = createPieChart('pieKecilMobile', data.pie.repack_2000, ['#eab308', '#fde047'], data.kecil_stock, 'Stok Sisa');

                    barChart = createBarChart(data.bar.labels, data.bar.ball, data.bar.repack_7000, data.bar.repack_2000);
                } catch (e) {
                    console.error('Gagal load data dashboard:', e);
                }
            },

            async checkStock() {
                try {
                    const response = await fetch('{{ route("stock-status") }}', {
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    });
                    const data = await response.json();
                    if (data.repack_7000.alert && !this.lastAlertState['repack_7000']) {
                        this.showToast('danger', 'Stok Rendah!', 'Repack Sedang (7000) tinggal ' + data.repack_7000.stock + ' (min. 5)');
                    }
                    if (data.repack_2000.alert && !this.lastAlertState['repack_2000']) {
                        this.showToast('warning', 'Stok Rendah!', 'Repack Kecil (2000) tinggal ' + data.repack_2000.stock + ' (min. 10)');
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
                const toast = this.toasts.find(t => t.id === id);
                if (toast) toast.show = false;
                setTimeout(() => { this.toasts = this.toasts.filter(t => t.id !== id); }, 300);
            }
        }
    }
</script>
@endsection
