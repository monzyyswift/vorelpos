@extends('layouts.admin')
@section('title', 'Dashboard')

@push('styles')
<style>
    @keyframes dashboardFadeInUp {
        0% {
            opacity: 0;
            transform: translateY(20px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .dashboard-entry-animation {
        animation: dashboardFadeInUp 450ms ease-out both;
    }

    .premium-banner-title {
        text-shadow: 0 2px 18px rgba(15, 23, 42, 0.35);
    }
</style>
@endpush

@section('content')
@php
    $bannerUser = auth()->user();
    $bannerRoleLabel = match ($bannerUser->role ?? '') {
        'admin' => 'Administrator',
        'kasir' => 'Kasir',
        'pembeli' => 'Pembeli',
        default => ucfirst((string) ($bannerUser->role ?? 'Pengguna')),
    };
@endphp
<div class="px-4 sm:px-6 lg:px-8 py-8 dashboard-entry-animation">
    
    {{-- Welcome Banner --}}
    <div class="mb-8">
        <div class="relative overflow-hidden rounded-3xl border border-blue-300/30 dark:border-blue-700/40 bg-gradient-to-br from-indigo-600 via-blue-600 to-cyan-500 dark:from-indigo-900 dark:via-blue-800 dark:to-cyan-700 shadow-2xl">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_20%,rgba(255,255,255,0.25),transparent_35%),radial-gradient(circle_at_85%_25%,rgba(56,189,248,0.35),transparent_30%),radial-gradient(circle_at_60%_80%,rgba(99,102,241,0.3),transparent_35%)]"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: linear-gradient(rgba(255,255,255,0.18) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.18) 1px, transparent 1px); background-size: 26px 26px;"></div>
            <div class="absolute top-0 right-0 w-96 h-96 bg-white/10 rounded-full -mr-40 -mt-44 blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-72 h-72 bg-cyan-300/20 rounded-full -ml-28 -mb-32 blur-2xl"></div>

            <div class="relative px-6 md:px-8 py-7 md:py-8 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                <div class="text-white min-w-0 flex-1">
                    <p class="text-xs uppercase tracking-[0.2em] text-blue-100/90 font-semibold">Admin Dashboard</p>
                    <h1 class="mt-2 text-2xl md:text-3xl font-extrabold premium-banner-title">Selamat Datang Kembali, Admin!</h1>
                    <p class="mt-2 text-sm md:text-base text-blue-100">Pantau performa operasional dan penjualan toko Anda dari satu layar.</p>
                    <div class="mt-4 inline-flex items-center gap-2 rounded-xl border border-white/30 bg-slate-900/20 px-3 py-2 backdrop-blur-sm">
                        <svg class="w-4 h-4 text-blue-100/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span id="admin-realtime-clock" class="text-sm font-medium text-white tracking-wide"></span>
                    </div>
                </div>
                <div class="self-stretch md:self-center flex md:justify-end w-full md:w-auto">
                    <div class="flex w-full md:w-auto items-center gap-4 rounded-2xl border border-white/25 bg-white/10 px-4 py-4 md:px-5 md:py-4 backdrop-blur-md shadow-lg min-w-0 max-w-md">
                        @if($bannerUser->avatar)
                            <div class="h-16 w-16 md:h-[72px] md:w-[72px] shrink-0 rounded-full overflow-hidden ring-2 ring-white/40 shadow-lg bg-white/20">
                                <img src="{{ asset('storage/' . $bannerUser->avatar) }}" alt="{{ $bannerUser->name }}" class="h-full w-full object-cover">
                            </div>
                        @else
                            <div class="h-16 w-16 md:h-[72px] md:w-[72px] shrink-0 rounded-full bg-gradient-to-br from-white/30 to-cyan-200/30 flex items-center justify-center text-xl md:text-2xl font-bold text-white ring-2 ring-white/40 shadow-lg">
                                {{ strtoupper(mb_substr($bannerUser->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="min-w-0 flex-1 text-left">
                            <p class="text-xs font-semibold uppercase tracking-wider text-blue-100/90">Profil aktif</p>
                            <p class="mt-1 text-lg md:text-xl font-bold text-white truncate">{{ $bannerUser->name }}</p>
                            <p class="mt-1 inline-flex items-center rounded-full border border-white/35 bg-slate-900/25 px-2.5 py-0.5 text-xs font-semibold text-blue-50">{{ $bannerRoleLabel }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Grid — termasuk Total Kasir & Pembeli --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {{-- Penjualan Hari Ini --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Penjualan Hari Ini</span>
                <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($todaySales ?? 0, 0, ',', '.') }}</p>
            
            {{-- Persentase Perubahan Dinamis --}}
            @php
                $isPositive = ($percentageChange ?? 0) >= 0;
                $percentageClass = $isPositive ? 'text-emerald-600 dark:text-emerald-400' : 'text-red-600 dark:text-red-400';
                $percentageIcon = $isPositive ? '↑' : '↓';
                $percentageText = number_format(abs($percentageChange ?? 0), 1);
            @endphp
            <p class="text-xs {{ $percentageClass }} mt-1 font-medium">
                {{ $percentageIcon }} {{ $percentageText }}% vs kemarin
                @if(isset($yesterdaySales) && $yesterdaySales > 0)
                    <span class="text-slate-400 dark:text-slate-500 font-normal">(Rp {{ number_format($yesterdaySales, 0, ',', '.') }})</span>
                @endif
            </p>
        </div>

        {{-- Total Transaksi --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Transaksi</span>
                <div class="p-2 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg text-emerald-600 dark:text-emerald-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $totalTransactions ?? 0 }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Semua waktu</p>
        </div>

        {{-- Total Produk Terjual --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Produk Terjual</span>
                <div class="p-2 bg-blue-50 dark:bg-blue-900/30 rounded-lg text-blue-600 dark:text-blue-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $totalProductsSoldToday ?? 0 }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Unit hari ini</p>
        </div>

        {{-- Jumlah Produk --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Jumlah Produk</span>
                <div class="p-2 bg-purple-50 dark:bg-purple-900/30 rounded-lg text-purple-600 dark:text-purple-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $totalProducts ?? 0 }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Total di katalog</p>
        </div>

        {{-- Stok Menipis --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Stok Menipis</span>
                <div class="p-2 bg-amber-50 dark:bg-amber-900/30 rounded-lg text-amber-600 dark:text-amber-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $lowStockCount ?? 0 }} item</p>
            <p class="text-xs text-amber-600 dark:text-amber-400/90 mt-1">Perlu restock</p>
        </div>

        {{-- Total Kasir --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Kasir</span>
                <div class="p-2 bg-cyan-50 dark:bg-cyan-900/30 rounded-lg text-cyan-600 dark:text-cyan-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $totalKasir ?? 0 }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Akun role kasir</p>
        </div>

        {{-- Total Pembeli --}}
        <div class="bg-white dark:bg-slate-800 p-5 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Pembeli</span>
                <div class="p-2 bg-violet-50 dark:bg-violet-900/30 rounded-lg text-violet-600 dark:text-violet-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
            </div>
            <p class="text-2xl font-bold text-slate-900 dark:text-slate-100">{{ $totalPembeli ?? 0 }}</p>
            <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">Akun role pembeli</p>
        </div>
    </div>

    {{-- 🆕 GRID GRAFIK: Omzet & Performa --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        
        {{-- Grafik Omzet (Line Chart) --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">💰 Omset Penjualan</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Total pendapatan per periode</p>
                </div>
                <select id="periodSelect" class="text-sm border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-700 dark:text-slate-200 rounded-lg px-3 py-1.5 outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="day">Harian</option>
                    <option value="month">Bulanan</option>
                    <option value="year">Tahunan</option>
                </select>
            </div>
            <div class="relative h-64">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        {{-- Grafik Performa (Bar Chart) --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">📈 Performa Transaksi</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Jumlah transaksi yang terjadi</p>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="performanceChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Grid Bawah: Best Seller & Low Stock --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {{-- Produk Terlaris --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-700">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">🏆 Produk Terlaris</h3>
                <span class="text-xs font-medium text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800 px-2 py-1 rounded border border-slate-200 dark:border-slate-600">Top 5</span>
            </div>
            <div class="divide-y divide-slate-200 dark:divide-slate-700">
                @forelse($bestSellingProducts as $product)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    <div class="flex items-center gap-3">
                        <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/40' }}" 
                             class="w-10 h-10 rounded-lg object-cover bg-slate-200 dark:bg-slate-600" alt="{{ $product->name }}">
                        <div>
                            <p class="font-medium text-slate-900 dark:text-slate-100">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">SKU: {{ $product->sku ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-indigo-600 dark:text-indigo-400">{{ $product->sold_count }} terjual</p>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">Belum ada data penjualan.</div>
                @endforelse
            </div>
        </div>

        {{-- Stok Terkecil --}}
        <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700 flex justify-between items-center bg-slate-50 dark:bg-slate-700">
                <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">⚠️ Stok Terkecil</h3>
                <span class="text-xs font-medium text-amber-600 dark:text-amber-400 bg-amber-50 dark:bg-amber-900/30 px-2 py-1 rounded border border-amber-200 dark:border-amber-700">Kritis</span>
            </div>
            <div class="divide-y divide-slate-200 dark:divide-slate-700">
                @forelse($lowestStockProducts as $product)
                <div class="px-6 py-4 flex items-center justify-between hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-amber-100 dark:bg-amber-900/40 flex items-center justify-center text-amber-700 dark:text-amber-400 font-bold text-sm">
                            {{ $product->stock }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-900 dark:text-slate-100">{{ $product->name }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">Kategori: {{ $product->category->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $product->stock <= 3 ? 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400' : 'bg-amber-100 dark:bg-amber-900/30 text-amber-700 dark:text-amber-400' }}">
                            {{ $product->stock <= 3 ? 'Kritis' : 'Menipis' }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">Semua stok aman.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-200 dark:border-slate-700">
            <h3 class="text-lg font-semibold text-slate-900 dark:text-slate-100">Transaksi Terbaru</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 dark:bg-slate-700 text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Invoice</th>
                        <th class="px-6 py-3 font-semibold">Waktu</th>
                        <th class="px-6 py-3 font-semibold">Total</th>
                        <th class="px-6 py-3 font-semibold">Metode</th>
                        <th class="px-6 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach($recentTransactions as $trx)
                    <tr class="hover:bg-slate-50 dark:hover:bg-slate-700">
                        <td class="px-6 py-4 font-mono text-slate-700 dark:text-slate-300">{{ $trx->invoice }}</td>
                        <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ $trx->created_at->timezone('Asia/Jakarta')->format('d M Y | H:i') }}</td>
                        <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 uppercase text-slate-600 dark:text-slate-400">{{ $trx->payment_method }}</td>
                        <td class="px-6 py-4"><span class="px-2 py-1 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 rounded-full text-xs font-medium">{{ $trx->status }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Scripts: Clock + Charts --}}
@push('scripts')
<script>
// 1. Realtime clock banner admin (update tiap detik)
function updateAdminRealtimeClock() {
    const now = new Date();
    const clockEl = document.getElementById('admin-realtime-clock');
    
    if (clockEl) {
        const dateOptions = {
            weekday: 'long',
            day: '2-digit',
            month: 'long',
            year: 'numeric',
        };
        const datePart = new Intl.DateTimeFormat('id-ID', dateOptions).format(now);
        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        clockEl.innerHTML = `${datePart} | ${hours}<span class="animate-pulse">:</span>${minutes}<span class="animate-pulse">:</span>${seconds}`;
    }
}

// Update time immediately and every 1 second
updateAdminRealtimeClock();
setInterval(updateAdminRealtimeClock, 1000);

// 2. Chart Variables
let revenueChart, performanceChart;

// 3. Init Revenue Chart (Line)
function initRevenueChart() {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: [],
            datasets: [{
                label: 'Omzet (Rp)',
                data: [],
                borderColor: '#4f46e5',
                backgroundColor: 'rgba(79, 70, 229, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true,
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: (val) => 'Rp ' + Number(val).toLocaleString('id-ID') }
                }
            }
        }
    });
}

// 4. Init Performance Chart (Bar)
function initPerformanceChart() {
    const ctx = document.getElementById('performanceChart').getContext('2d');
    performanceChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: [],
            datasets: [{
                label: 'Jumlah Transaksi',
                data: [],
                backgroundColor: '#10b981',
                borderRadius: 4,
                barThickness: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } }
            }
        }
    });
}

// 5. Fetch & Update Both Charts
async function fetchAndUpdateCharts() {
    const period = document.getElementById('periodSelect').value;
    
    try {
        const response = await fetch('{{ route('admin.api.sales-data') }}?period=' + period);
        const data = await response.json();

        // Update Revenue Chart
        revenueChart.data.labels = data.labels;
        revenueChart.data.datasets[0].data = data.totals;
        revenueChart.update();

        // Update Performance Chart
        performanceChart.data.labels = data.labels;
        performanceChart.data.datasets[0].data = data.counts;
        performanceChart.update();

    } catch (error) {
        console.error('Error fetching data:', error);
    }
}

// 6. Initialize Everything
document.addEventListener('DOMContentLoaded', function() {
    initRevenueChart();
    initPerformanceChart();
    fetchAndUpdateCharts();
    
    // Event listener for period change
    document.getElementById('periodSelect').addEventListener('change', fetchAndUpdateCharts);
});
</script>
@endpush
@endsection