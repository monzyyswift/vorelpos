@extends('layouts.admin')
@section('title', 'Laporan Penjualan')
@section('page-title', 'Laporan Penjualan')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">📊 Laporan Penjualan</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Analisis statistik dan performa penjualan</p>
        </div>
        <a href="{{ route('admin.reports.export', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium flex items-center gap-2">
            📄 Export PDF
        </a>
    </div>

    {{-- Filter Tanggal --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-4 mb-6">
        <form method="GET" class="flex flex-wrap items-end gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Dari Tanggal</label>
                <input type="date" name="start_date" value="{{ $startDate }}" 
                       class="border border-slate-300 dark:border-slate-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 dark:text-slate-400 mb-1">Sampai Tanggal</label>
                <input type="date" name="end_date" value="{{ $endDate }}" 
                       class="border border-slate-300 dark:border-slate-600 rounded-lg px-3 py-2 text-sm bg-white dark:bg-slate-700 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-900 text-sm font-medium">
                🔍 Filter
            </button>
        </form>
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Penjualan</p>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <p class="text-sm text-slate-500 dark:text-slate-400">Total Transaksi</p>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">{{ $totalTransactions }}</p>
        </div>
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <p class="text-sm text-slate-500 dark:text-slate-400">Rata-rata per Transaksi</p>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100 mt-1">Rp {{ number_format($avgTransaction, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Grafik Penjualan --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 mb-8">
        <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4">📈 Tren Penjualan Harian</h3>
        <div class="relative h-64">
            <canvas id="reportChart"></canvas>
        </div>
    </div>

    {{-- Grid: Payment Methods & Top Products --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        {{-- Metode Pembayaran --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4">💳 Metode Pembayaran</h3>
            <div class="space-y-4">
                @foreach($paymentMethods as $method)
                <div class="flex items-center justify-between p-3 bg-slate-50 dark:bg-slate-700 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-indigo-100 dark:bg-indigo-900/30 flex items-center justify-center text-indigo-600 font-bold">
                            {{ strtoupper(substr($method->payment_method, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-900 dark:text-slate-100 uppercase">{{ $method->payment_method }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $method->count }} transaksi</p>
                        </div>
                    </div>
                    <p class="font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($method->total, 0, ',', '.') }}</p>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Top Produk --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4">🏆 Top 10 Produk Terlaris</h3>
            <div class="space-y-3 max-h-80 overflow-y-auto">
                @forelse($topProducts as $index => $product)
                <div class="flex items-center justify-between p-3 hover:bg-slate-50 dark:hover:bg-slate-700 rounded-lg transition-colors">
                    <div class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <p class="font-medium text-slate-900 dark:text-slate-100">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">SKU: {{ $product->sku }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-indigo-600 dark:text-indigo-400">{{ $product->sold }} terjual</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Rp {{ number_format($product->revenue, 0, ',', '.') }}</p>
                    </div>
                </div>
                @empty
                <p class="text-center text-slate-500 dark:text-slate-400 py-4">Belum ada data produk.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('reportChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($dailySales->pluck('date')->map(fn($d) => \Carbon\Carbon::parse($d)->format('d M'))),
            datasets: [{
                label: 'Penjualan (Rp)',
                data: @json($dailySales->pluck('total')),
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID') }
                }
            }
        }
    });
});
</script>
@endpush
@endsection