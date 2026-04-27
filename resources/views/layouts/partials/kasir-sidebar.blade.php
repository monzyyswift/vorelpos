@php
    $todayQris = \App\Models\Transaction::whereDate('created_at', today())->where('payment_method', 'qris')->count();
    $todayCash = \App\Models\Transaction::whereDate('created_at', today())->where('payment_method', 'cash')->count();
    $kasirUser = auth()->user();
    $kasirHasAvatar = $kasirUser->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($kasirUser->avatar);
    $kasirAvatarUrl = $kasirHasAvatar ? asset('storage/' . $kasirUser->avatar) . '?v=' . ($kasirUser->updated_at?->timestamp ?? time()) : null;
@endphp

<div class="space-y-1">
    {{-- Dashboard --}}
    <a href="{{ route('kasir.dashboard') }}" 
       class="{{ request()->routeIs('kasir.dashboard') ? 'bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-200 border-r-4 border-indigo-600 dark:border-indigo-400 shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 mb-2">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kasir.dashboard') ? 'text-indigo-600 dark:text-indigo-300' : 'text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
        </svg>
        Dashboard
    </a>

    <div class="pt-4 pb-2 px-3">
        <p class="text-xs font-semibold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Pesanan Hari Ini</p>
    </div>

    {{-- Pesanan QRIS --}}
    <a href="{{ route('kasir.transactions.index', ['method' => 'qris']) }}" 
       class="{{ request('method') == 'qris' ? 'bg-purple-50 dark:bg-purple-900/40 text-purple-700 dark:text-purple-200 border-r-4 border-purple-600 dark:border-purple-400 shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200">
        <svg class="w-5 h-5 mr-3 {{ request('method') == 'qris' ? 'text-purple-600 dark:text-purple-300' : 'text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        <span class="flex-1">Pesanan QRIS</span>
        <span class="ml-auto bg-gradient-to-r from-purple-500 to-pink-500 text-white py-0.5 px-2.5 rounded-full text-xs font-bold shadow-sm dark:shadow-purple-900/50">{{ $todayQris }}</span>
    </a>

    {{-- Pesanan Tunai --}}
    <a href="{{ route('kasir.transactions.index', ['method' => 'cash']) }}" 
       class="{{ request('method') == 'cash' ? 'bg-green-50 dark:bg-emerald-900/40 text-green-700 dark:text-emerald-200 border-r-4 border-green-600 dark:border-emerald-400 shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 mb-4">
        <svg class="w-5 h-5 mr-3 {{ request('method') == 'cash' ? 'text-green-600 dark:text-emerald-300' : 'text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
        </svg>
        <span class="flex-1">Pesanan Tunai</span>
        <span class="ml-auto bg-gradient-to-r from-green-500 to-emerald-500 text-white py-0.5 px-2.5 rounded-full text-xs font-bold shadow-sm dark:shadow-emerald-900/50">{{ $todayCash }}</span>
    </a>

    <div class="pt-4 pb-2 px-3 border-t border-gray-100 dark:border-slate-700/60">
        <p class="text-xs font-semibold text-gray-400 dark:text-slate-500 uppercase tracking-wider">Menu</p>
    </div>

    {{-- Katalog Produk --}}
    <a href="{{ route('catalog') }}" class="text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100 group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200">
        <svg class="w-5 h-5 mr-3 text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        <span class="flex-1">Katalog Produk</span>
        <svg class="w-4 h-4 ml-auto text-gray-400 dark:text-slate-600 group-hover:dark:text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
        </svg>
    </a>

    {{-- Riwayat Transaksi --}}
    <a href="{{ route('kasir.transactions.index') }}" 
       class="{{ request()->routeIs('kasir.transactions.index') && !request('method') ? 'bg-indigo-50 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-200 border-r-4 border-indigo-600 dark:border-indigo-400 shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kasir.transactions.index') && !request('method') ? 'text-indigo-600 dark:text-indigo-300' : 'text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Riwayat Transaksi
    </a>

    {{-- Stok Menipis --}}
    @php
        $lowStock = \App\Models\Product::where('stock', '<', 5)->count();
    @endphp
    <a href="{{ route('kasir.stock.alert') }}" 
       class="{{ request()->routeIs('kasir.stock.alert') ? 'bg-red-50 dark:bg-red-900/40 text-red-700 dark:text-red-200 border-r-4 border-red-600 dark:border-red-400 shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 mt-2">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kasir.stock.alert') ? 'text-red-600 dark:text-red-300' : 'text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        <span class="flex-1">Stok Menipis</span>
        @if($lowStock > 0)
            <span class="ml-auto bg-gradient-to-r from-red-500 to-pink-500 text-white py-0.5 px-2.5 rounded-full text-xs font-bold shadow-sm dark:shadow-red-900/50">{{ $lowStock }}</span>
        @endif
    </a>

    {{-- Profil Saya --}}
    <a href="{{ route('kasir.profile.edit') }}" 
       class="{{ request()->routeIs('kasir.profile.edit') ? 'bg-blue-50 dark:bg-sky-900/40 text-blue-700 dark:text-sky-200 border-r-4 border-blue-600 dark:border-sky-400 shadow-sm' : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-800/50 hover:text-gray-900 dark:hover:text-slate-100' }} group flex items-center px-3 py-2.5 text-sm font-medium rounded-xl transition-all duration-200 mt-2">
        <svg class="w-5 h-5 mr-3 {{ request()->routeIs('kasir.profile.edit') ? 'text-blue-600 dark:text-sky-300' : 'text-gray-400 dark:text-slate-500 group-hover:text-gray-500 dark:group-hover:text-slate-300' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
        </svg>
        Profil Saya
    </a>
</div>

{{-- User Info Footer (avatar = path sama dengan halaman profil) --}}
<div class="mt-auto border-t border-gray-200 dark:border-slate-700/60 px-3 pt-6">
    <div class="flex items-center gap-3">
        @if($kasirAvatarUrl)
            <img src="{{ $kasirAvatarUrl }}" alt="{{ $kasirUser->name }}" class="h-10 w-10 flex-shrink-0 rounded-full border-2 border-indigo-200/80 dark:border-indigo-500/40 object-cover shadow-md">
        @else
            <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-sm font-bold text-white shadow-md">
                {{ \Illuminate\Support\Str::substr($kasirUser->name, 0, 1) }}
            </div>
        @endif
        <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-medium text-gray-900 dark:text-white">{{ $kasirUser->name }}</p>
            <p class="truncate text-xs text-gray-500 dark:text-slate-400">{{ $kasirUser->email }}</p>
        </div>
    </div>
</div>