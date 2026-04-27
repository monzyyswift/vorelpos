@extends('layouts.kasir')
@section('title', 'Dashboard Kasir')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        {{-- Welcome Banner --}}
        <div class="mb-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-600 via-blue-500 to-cyan-500 dark:from-blue-800 dark:via-blue-700 dark:to-cyan-700 shadow-2xl">
                {{-- Decorative Background Elements --}}
                <div class="absolute top-0 right-0 w-96 h-96 bg-white opacity-5 rounded-full -mr-48 -mt-48"></div>
                <div class="absolute bottom-0 left-0 w-72 h-72 bg-white opacity-5 rounded-full -ml-36 -mb-36"></div>
                
                {{-- Banner Content --}}
                <div class="relative px-6 md:px-8 py-8 md:py-10">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-6">
                        {{-- Left: Profile Info --}}
                        <div class="flex items-center gap-5 md:gap-6">
                            {{-- Avatar --}}
                            <div class="relative flex-shrink-0">
                                @if(auth()->user()->avatar && Storage::disk('public')->exists(auth()->user()->avatar))
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" class="w-20 h-20 md:w-24 md:h-24 rounded-full object-cover border-4 border-white/30 shadow-lg">
                                @else
                                    <div class="w-20 h-20 md:w-24 md:h-24 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center text-white text-4xl md:text-5xl font-bold border-4 border-white/30 shadow-lg">
                                        {{ substr(auth()->user()->name, 0, 1) }}
                                    </div>
                                @endif
                                <div class="absolute bottom-0 right-0 w-6 h-6 bg-green-400 border-2 border-white rounded-full"></div>
                            </div>
                            
                            {{-- User Info --}}
                            <div class="text-white">
                                <h1 class="text-2xl md:text-3xl font-bold mb-1">
                                    @php
                                        $hour = now()->hour;
                                        if ($hour < 12) {
                                            $greeting = '🌅 Pagi';
                                        } elseif ($hour < 17) {
                                            $greeting = '☀️ Siang';
                                        } else {
                                            $greeting = '🌙 Malam';
                                        }
                                    @endphp
                                    {{ $greeting }}, <span class="font-black">{{ auth()->user()->name }}</span>!
                                </h1>
                                <p class="text-white/80 text-sm md:text-base mb-2">{{ auth()->user()->email }}</p>
                                <div class="flex flex-wrap gap-2">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm border border-white/30">
                                        👤 Kasir Member
                                    </span>
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm border border-white/30">
                                        📅 {{ today()->isoFormat('D MMM Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        {{-- Right: Quick Stats --}}
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3 md:gap-4">
                            {{-- Transactions Today --}}
                            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4 text-white text-center hover:bg-white/20 transition-colors">
                                <p class="text-xs md:text-sm text-white/70 mb-2">Transaksi Hari Ini</p>
                                <p class="text-2xl md:text-3xl font-bold">{{ \App\Models\Transaction::whereDate('created_at', today())->count() }}</p>
                            </div>
                            
                            {{-- QRIS Orders --}}
                            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4 text-white text-center hover:bg-white/20 transition-colors">
                                <p class="text-xs md:text-sm text-white/70 mb-2">QRIS</p>
                                <p class="text-2xl md:text-3xl font-bold">{{ \App\Models\Transaction::whereDate('created_at', today())->where('payment_method', 'qris')->count() }}</p>
                            </div>
                            
                            {{-- Cash Orders --}}
                            <div class="bg-white/10 backdrop-blur-sm border border-white/20 rounded-2xl p-4 text-white text-center hover:bg-white/20 transition-colors hidden md:block">
                                <p class="text-xs md:text-sm text-white/70 mb-2">Tunai</p>
                                <p class="text-2xl md:text-3xl font-bold">{{ \App\Models\Transaction::whereDate('created_at', today())->where('payment_method', 'cash')->count() }}</p>
                            </div>
                        </div>
                    </div>
                    
                    {{-- Motivational Message --}}
                    <div class="mt-6 pt-6 border-t border-white/20">
                        <p class="text-white/90 text-sm md:text-base">
                            <span class="font-semibold">💡 Tip:</span> 
                            @php
                                $tips = [
                                    'Pastikan setiap transaksi dicatat dengan akurat untuk laporan harian yang baik.',
                                    'Gunakan fitur barcode untuk mempercepat proses input produk.',
                                    'Periksa stok produk secara berkala untuk menghindari overselling.',
                                    'Kelola uang tunai dengan hati-hati dan lakukan rekonsiliasi di akhir hari.',
                                    'Manfaatkan fitur laporan untuk analisis penjualan dan performa Anda.',
                                ];
                                echo $tips[date('N') % count($tips)];
                            @endphp
                        </p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Stats Cards with Gradient --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            {{-- QRIS Orders --}}
            <a href="{{ route('kasir.transactions.index', ['method' => 'qris']) }}" class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-blue-100 dark:border-slate-700">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400 to-blue-600 opacity-10 rounded-bl-full -mr-8 -mt-8 group-hover:scale-110 transition-transform"></div>
                <div class="p-6 relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg shadow-blue-200 dark:shadow-blue-900/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-blue-600 dark:text-blue-400">{{ \App\Models\Transaction::whereDate('created_at', today())->where('payment_method', 'qris')->count() }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-slate-300 mb-1">Pesanan QRIS</h3>
                    <p class="text-xs text-gray-400 dark:text-slate-400">Pembayaran digital</p>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-500 to-blue-600 transform scale-x-0 group-hover:scale-x-100 transition-transform"></div>
            </a>

            {{-- Cash Orders --}}
            <a href="{{ route('kasir.transactions.index', ['method' => 'cash']) }}" class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-cyan-100 dark:border-slate-700">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-cyan-400 to-cyan-600 opacity-10 rounded-bl-full -mr-8 -mt-8 group-hover:scale-110 transition-transform"></div>
                <div class="p-6 relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-cyan-500 to-cyan-600 rounded-xl shadow-lg shadow-cyan-200 dark:shadow-cyan-900/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </div>
                        <span class="text-3xl font-bold text-cyan-600 dark:text-cyan-400">{{ \App\Models\Transaction::whereDate('created_at', today())->where('payment_method', 'cash')->count() }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-slate-300 mb-1">Pesanan Tunai</h3>
                    <p class="text-xs text-gray-400 dark:text-slate-400">Pembayaran cash</p>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-cyan-500 to-cyan-600 transform scale-x-0 group-hover:scale-x-100 transition-transform"></div>
            </a>

            {{-- Total Revenue --}}
            <a href="{{ route('kasir.transactions.index') }}" class="group relative overflow-hidden bg-white dark:bg-slate-800 rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-blue-100 dark:border-slate-700">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-400 to-cyan-600 opacity-10 rounded-bl-full -mr-8 -mt-8 group-hover:scale-110 transition-transform"></div>
                <div class="p-6 relative">
                    <div class="flex items-center justify-between mb-4">
                        <div class="p-3 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-xl shadow-lg shadow-blue-200 dark:shadow-blue-900/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <span class="text-2xl font-bold text-blue-600 dark:text-blue-400">Rp {{ number_format(\App\Models\Transaction::whereDate('created_at', today())->sum('total'), 0, ',', '.') }}</span>
                    </div>
                    <h3 class="text-sm font-semibold text-gray-600 dark:text-slate-300 mb-1">Total Pendapatan</h3>
                    <p class="text-xs text-gray-400 dark:text-slate-400">Hari ini</p>
                </div>
                <div class="absolute bottom-0 left-0 right-0 h-1 bg-gradient-to-r from-blue-600 to-cyan-600 transform scale-x-0 group-hover:scale-x-100 transition-transform"></div>
            </a>
        </div>

        {{-- Recent Transactions Table --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-lg border border-gray-100 dark:border-slate-700 overflow-hidden mb-8">
            <div class="px-6 py-5 border-b border-gray-100 dark:border-slate-700 bg-gradient-to-r from-gray-50 dark:from-slate-800 to-white dark:to-slate-800">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-bold text-gray-900 dark:text-white">Transaksi Terbaru</h2>
                            <p class="text-sm text-gray-500 dark:text-slate-400">5 transaksi terakhir hari ini</p>
                        </div>
                    </div>
                    <a href="{{ route('kasir.transactions.index') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 rounded-lg transition-colors">
                        Lihat Semua
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-50 dark:bg-slate-900 text-gray-500 dark:text-slate-400 text-xs uppercase">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Invoice</th>
                            <th class="px-6 py-3 font-semibold">Metode</th>
                            <th class="px-6 py-3 font-semibold">Total</th>
                            <th class="px-6 py-3 font-semibold">Status</th>
                            <th class="px-6 py-3 font-semibold">Waktu</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-slate-700 text-sm">
                        @php
                            $recentTransactions = \App\Models\Transaction::whereDate('created_at', today())->latest()->take(5)->get();
                        @endphp
                        @forelse($recentTransactions as $trx)
                        <tr class="hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors">
                            <td class="px-6 py-4 font-mono font-medium text-gray-900 dark:text-white">{{ $trx->invoice }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $trx->payment_method === 'qris' ? 'bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300' : 'bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300' }}">
                                    {{ strtoupper($trx->payment_method) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-bold text-gray-900 dark:text-white">Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300">
                                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    PAID
                                </span>
                            </td>
                            <td class="px-6 py-4 text-gray-500 dark:text-slate-400">{{ $trx->created_at->format('H:i') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-400 dark:text-slate-500">
                                    <svg class="w-16 h-16 mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                    <p class="text-sm font-medium">Belum ada transaksi hari ini</p>
                                    <p class="text-xs mt-1">Transaksi akan muncul otomatis setelah pembayaran</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Info Card --}}
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-2xl shadow-lg p-6 text-white">
            <div class="flex items-start gap-4">
                <div class="p-3 bg-white/20 rounded-xl backdrop-blur-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="font-bold text-lg mb-2">Info Sistem</h3>
                    <p class="text-blue-100 text-sm leading-relaxed">
                        Transaksi otomatis masuk setelah customer selesai pembayaran. Gunakan menu sidebar untuk filter pesanan QRIS/Tunai atau cetak struk. Pastikan koneksi internet stabil untuk update real-time.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection