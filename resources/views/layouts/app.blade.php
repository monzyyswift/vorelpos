<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'vorelpos Admin')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @livewireStyles
    @stack('styles')
    
    <style>
        [x-cloak] { display: none !important; }
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 2s infinite;
        }
        
        /* Sidebar Collapsed Styles */
        aside a span[x-show], 
        aside a svg[x-show] {
            transition: opacity 0.3s ease;
        }
    </style>
</head>
<body class="bg-white dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors duration-300 flex flex-col min-h-screen" 
      x-data="{ sidebarCollapsed: false, isDark: localStorage.theme === 'dark' || ((!localStorage.theme) && window.matchMedia('(prefers-color-scheme: dark)').matches), showCatalog: {{ request()->routeIs('home') ? 'false' : 'true' }}, open: false, memberMenuOpen: false }"
      @dark-mode-change.window="isDark = $event.detail.isDark">
    @php
        $isAdmin = request()->routeIs('admin.*');
        $isKasir = request()->routeIs('kasir.*');
        $hideGuestNavFooter = ! $isAdmin && ! $isKasir
            && request()->routeIs('product.show')
            && request()->query('back') === 'cart';
    @endphp

    @if($isAdmin)
        {{-- Mobile Sidebar Overlay --}}
        <div x-cloak x-show="sidebarOpen" class="fixed inset-0 z-30 lg:hidden" @click="sidebarOpen = false">
            <div class="absolute inset-0 bg-gray-600 dark:bg-slate-900 opacity-75"></div>
        </div>

        {{-- Sidebar --}}
        <aside x-cloak @click.away="sidebarOpen = false" class="fixed inset-y-0 left-0 z-50 bg-white dark:bg-slate-800 shadow-lg transform -translate-x-full transition-all duration-300 ease-in-out lg:translate-x-0 lg:w-64 lg:static border-r border-slate-200 dark:border-slate-700 flex flex-col overflow-y-auto"
               :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0']"
               :style="`width: ${sidebarCollapsed ? '80px' : '256px'}`">
        
        <div class="flex items-center justify-between h-16 px-4 bg-indigo-600 flex-shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-white" :class="sidebarCollapsed ? 'hidden' : 'block'">vorelpos.</a>
            <div class="flex items-center gap-2">
                <button @click="sidebarCollapsed = !sidebarCollapsed" class="hidden lg:flex items-center justify-center w-8 h-8 text-white hover:bg-indigo-700 rounded-lg transition-colors" title="Toggle Sidebar">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="sidebarCollapsed ? 'M9 5l7 7-7 7' : 'M15 19l-7-7 7-7'" x-show="!sidebarCollapsed" d="M15 19l-7-7 7-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" x-show="sidebarCollapsed"/>
                    </svg>
                </button>
                <button @click="sidebarOpen = false" class="lg:hidden text-white hover:bg-indigo-700 rounded p-1 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>

        <nav class="flex-1 px-2 py-4 space-y-1 overflow-y-auto min-h-0">
            {{-- Dashboard --}}
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
                      {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }}"
               :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-start'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                <span x-show="!sidebarCollapsed">Dashboard</span>
            </a>

            {{-- Transactions --}}
            <a href="{{ route('admin.transactions.index') }}" 
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
                      {{ request()->routeIs('admin.transactions') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }}"
                :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-start'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                </svg>
                <span x-show="!sidebarCollapsed">Transaksi</span>
            </a>

            {{-- Reports --}}
            <a href="{{ route('admin.reports.index') }}" 
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
                      {{ request()->routeIs('admin.reports.*') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }}"
                :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-start'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span x-show="!sidebarCollapsed">Laporan</span>
            </a>

            {{-- Invoices --}}
            <a href="{{ route('admin.invoices.index') }}" 
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
                      {{ request()->routeIs('admin.invoices.*') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }}"
                :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-start'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <span x-show="!sidebarCollapsed">Invoice</span>
            </a>

            {{-- Products --}}
            <a href="{{ route('admin.products.index') }}" 
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
                      {{ request()->routeIs('admin.products.*') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }}"
                :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-start'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span x-show="!sidebarCollapsed">Produk</span>
            </a>

            {{-- Manajemen User --}}
            <a href="{{ route('admin.users.index') }}" 
               class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200 whitespace-nowrap
                      {{ request()->routeIs('admin.users.*') ? 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-400 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200' }}"
               :class="sidebarCollapsed ? 'justify-center px-2' : 'justify-start'">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <span x-show="!sidebarCollapsed">Manajemen User</span>
            </a>

        </nav>

        {{-- Sidebar Footer: Profile Section (Fixed at Bottom) --}}
        <div class="border-t border-slate-200 dark:border-slate-700 px-2 py-3 flex-shrink-0 flex items-center justify-center overflow-hidden">
            <a href="{{ route('profile.edit') }}" 
                class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-slate-600 dark:text-slate-400 hover:bg-slate-50 dark:hover:bg-slate-800 hover:text-slate-900 dark:hover:text-slate-200 transition-all duration-200"
                :class="sidebarCollapsed ? 'justify-center' : 'justify-start'"
                title="Profil Saya">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                <span x-show="!sidebarCollapsed" class="flex-1">Profil Saya</span>
            </a>
        </div>
    </aside>
    @endif

    {{-- Main Content with Dynamic Margin for Sidebar --}}
    <div class="min-h-screen transition-all duration-300 flex flex-col flex-1" 
         :style="$isAdmin ? `margin-left: ${sidebarCollapsed ? '80px' : '256px'}; @media (max-width: 1023px) { margin-left: 0; }` : ''">
        @if($isAdmin)
            {{-- Top Navigation (Admin) --}}
            <nav class="bg-white dark:bg-slate-800 border-b border-gray-200 dark:border-slate-700">
                <div class="px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex items-center">
                            <button @click="sidebarOpen = true" class="lg:hidden p-2 rounded-md text-gray-600 dark:text-slate-400 hover:bg-gray-100 dark:hover:bg-slate-700 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            </button>
                            <h1 class="ml-2 text-xl font-semibold text-gray-800 dark:text-slate-200">@yield('page-title', 'Admin Panel')</h1>
                        </div>
                        <div class="flex items-center gap-3">
                            {{-- Dark Mode Toggle Button --}}
                            <button @click="toggleDarkMode()" 
                                    class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-slate-800" 
                                    title="Toggle dark mode">
                                {{-- Moon Icon (Shows in Light Mode) --}}
                                <svg x-show="!isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                </svg>
                                {{-- Sun Icon (Shows in Dark Mode) --}}
                                <svg x-show="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </button>

                            <span class="text-sm text-slate-600 dark:text-slate-300 hidden sm:block">{{ auth()->user()->name }}</span>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="text-sm text-red-600 dark:text-red-400 hover:text-red-800 font-medium">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </nav>
        @else
            @unless($hideGuestNavFooter)
            {{-- Guest Navbar --}}
            @php $cartCount = array_sum(array_column(session('cart', []), 'qty')); @endphp
            <nav x-cloak x-show="showCatalog" class="sticky top-0 z-[100] w-full bg-[#0B1120]/90 backdrop-blur-md border-b border-white/10 text-slate-100">
                <div class="w-full px-4 sm:px-6 lg:px-8">
                    <div class="flex items-center justify-between h-16 gap-4">
                        {{-- Left: Menu + Logo --}}
                        <div class="flex items-center gap-4 min-w-fit">
                            <button type="button" @click="open = !open" class="inline-flex items-center justify-center w-10 h-10 rounded-lg text-slate-100 hover:bg-white/10 transition-colors">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                                </svg>
                            </button>
                            <a href="{{ route('home') }}" class="text-lg font-bold text-white hover:text-cyan-300 transition items-center justify-center gap-2 group hidden sm:flex">
                                <svg class="w-6 h-6 transition-transform duration-300 group-hover:rotate-12 group-hover:scale-110" fill="currentColor" viewBox="0 0 24 24"><path d="M13 2L3 14h7v8l10-12h-7V2z"/></svg>
                                <span class="transition-all duration-300 group-hover:scale-105">vorelpos</span>
                            </a>
                        </div>

                        {{-- Center: Search Bar --}}
                        <div class="flex-1 max-w-md">
                            <form method="GET" action="{{ route('catalog') }}" class="relative">
                                <input type="search" name="search" value="{{ request('search') }}" placeholder="Cari produk..." 
                                    class="w-full rounded-full border border-white/20 bg-white/10 backdrop-blur-md pl-4 pr-10 py-2.5 text-sm font-medium text-slate-100 outline-none focus:border-cyan-400/60 focus:ring-2 focus:ring-cyan-400/30 transition-colors duration-200 hover:border-white/30 placeholder:text-slate-400" />
                                <button type="submit" class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-slate-300 hover:text-cyan-300 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                                </button>
                            </form>
                        </div>

                        {{-- Right: Cart + Auth --}}
                        <div class="flex items-center gap-3 min-w-fit">
                            {{-- Dark Mode Toggle --}}
                            <button @click="toggleDarkMode()" 
                                    class="inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-3 py-2 text-slate-100 hover:bg-white/15 transition"
                                    title="Toggle dark mode">
                                {{-- Moon Icon (Shows in Light Mode) --}}
                                <svg x-show="!isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                                </svg>
                                {{-- Sun Icon (Shows in Dark Mode) --}}
                                <svg x-show="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                            </button>

                            {{-- Cart Button --}}
                            <a href="{{ route('cart.index') }}" class="relative inline-flex items-center justify-center rounded-full border border-white/20 bg-white/10 px-3 py-2 text-slate-100 hover:bg-white/15 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2 9m13-9l-2 9m-7-9v9"/></svg>
                                <span class="sr-only">Cart</span>
                                <span data-cart-count class="absolute -top-1 -right-1 inline-flex h-5 min-w-[1.25rem] items-center justify-center rounded-full bg-indigo-600 px-1.5 text-[10px] font-semibold text-white {{ $cartCount === 0 ? 'hidden' : '' }}">{{ $cartCount }}</span>
                            </a>

                            {{-- Auth Actions --}}
                            @auth
                                <div class="relative" @click.away="memberMenuOpen = false">
                                    <button type="button"
                                            @click="memberMenuOpen = !memberMenuOpen"
                                            class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-white/10 px-3 py-1.5 hover:bg-white/15 transition-colors">
                                        @if(auth()->user()->avatar)
                                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar {{ auth()->user()->name }}" class="w-8 h-8 rounded-full object-cover border border-slate-200 dark:border-slate-600">
                                        @else
                                            <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 flex items-center justify-center font-semibold text-xs">
                                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <span class="text-sm font-medium text-slate-100 hidden sm:inline">{{ auth()->user()->name }}</span>
                                        <svg class="w-4 h-4 text-slate-300 transition-transform duration-200" :class="memberMenuOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>

                                    <div x-show="memberMenuOpen"
                                         x-cloak
                                         x-transition:enter="transition ease-out duration-200"
                                         x-transition:enter-start="opacity-0 -translate-y-2"
                                         x-transition:enter-end="opacity-100 translate-y-0"
                                         x-transition:leave="transition ease-in duration-150"
                                         x-transition:leave-start="opacity-100 translate-y-0"
                                         x-transition:leave-end="opacity-0 -translate-y-2"
                                         class="absolute right-0 mt-3 w-64 rounded-2xl border border-slate-200/70 dark:border-slate-700 backdrop-blur-md bg-white/95 dark:bg-slate-800/90 ring-1 ring-black/5 dark:ring-white/10 shadow-2xl z-[119] overflow-hidden">
                                        <div class="px-4 py-4 border-b border-slate-200 dark:border-slate-700">
                                            <div class="flex items-center gap-3">
                                                @if(auth()->user()->avatar)
                                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar {{ auth()->user()->name }}" class="w-10 h-10 rounded-full object-cover border border-slate-200 dark:border-slate-600">
                                                @else
                                                    <div class="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-blue-500 text-white flex items-center justify-center font-bold text-xs">
                                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate">{{ auth()->user()->name }}</p>
                                                    <p class="text-xs text-slate-500 dark:text-slate-300 truncate">Member</p>
                                                </div>
                                            </div>
                                        </div>

                                        <a href="{{ route('cart.index') }}" class="group flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-100/80 dark:hover:bg-slate-700/80 hover:pl-5 transition-all duration-300">
                                            <svg class="w-4 h-4 text-slate-500 dark:text-slate-300 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/>
                                            </svg>
                                            Pesanan Saya
                                        </a>
                                        <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-200 dark:border-slate-700">
                                            @csrf
                                            <button type="submit" class="group w-full flex items-center gap-3 px-4 py-3 text-left text-sm text-red-600 dark:text-red-400 hover:bg-red-50/90 dark:hover:bg-red-900/20 hover:pl-5 transition-all duration-300">
                                                <svg class="w-4 h-4 text-red-500 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                                </svg>
                                                Keluar
                                    </button>
                                </form>
                                    </div>
                                </div>
                            @endauth
                            @guest
                                <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-4 py-2 text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600 rounded-lg transition shadow-md hover:shadow-lg">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3v-8a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                                    Masuk
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </nav>

            {{-- Sidebar (Slide-in Left) --}}
            <div x-cloak x-show="open" class="fixed inset-0 z-[115]">
                <div x-show="open"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="transition ease-in duration-200"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     class="absolute inset-0 bg-slate-950/60 backdrop-blur-sm"
                     @click="open = false"></div>

                <aside x-show="open"
                       x-transition:enter="transition ease-out duration-300"
                       x-transition:enter-start="-translate-x-full"
                       x-transition:enter-end="translate-x-0"
                       x-transition:leave="transition ease-in duration-200"
                       x-transition:leave-start="translate-x-0"
                       x-transition:leave-end="-translate-x-full"
                       class="absolute left-0 top-0 h-full w-80 max-w-[85vw] border-r border-white/10 bg-slate-900/80 backdrop-blur-xl shadow-2xl z-[110]">
                    <div class="flex items-center justify-between px-5 py-5 border-b border-white/10">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-2xl bg-white/10 border border-white/10 flex items-center justify-center">
                                <svg class="h-5 w-5 text-cyan-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-white">vorelpos</p>
                                <p class="text-xs text-slate-300">Menu</p>
                            </div>
                        </div>
                        <button type="button" @click="open = false" class="inline-flex items-center justify-center h-9 w-9 rounded-xl text-slate-200 hover:bg-white/10 transition-colors">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="px-5 py-5 border-b border-white/10">
                        @auth
                            <div class="flex items-center gap-3">
                                @if(auth()->user()->avatar)
                                    <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar {{ auth()->user()->name }}" class="h-11 w-11 rounded-full object-cover border border-white/20">
                                @else
                                    <div class="h-11 w-11 rounded-full bg-gradient-to-br from-indigo-500 to-cyan-500 text-white flex items-center justify-center font-bold text-sm">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-slate-300 truncate">Member</p>
                                </div>
                            </div>
                        @else
                            <p class="text-sm font-semibold text-white">Halo!</p>
                            <p class="mt-1 text-xs text-slate-300">Masuk untuk melihat pesanan dan checkout lebih cepat.</p>
                            <a href="{{ route('login') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition">
                                Masuk
                            </a>
                        @endauth
                    </div>

                    <nav class="px-3 py-4 space-y-1">
                        <a href="{{ route('home') }}" @click="open = false" class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors">
                            <svg class="h-5 w-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span>Home</span>
                        </a>

                        <a href="{{ route('home') }}#catalog" @click="open = false" class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors">
                            <svg class="h-5 w-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                            <span>Semua Produk</span>
                        </a>

                        <a href="@guest {{ route('login') }} @else {{ route('user.profile') }} @endguest" @click="open = false" class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors">
                            <svg class="h-5 w-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span>Profil Saya</span>
                        </a>

                        <a href="{{ route('cart.index') }}" @click="open = false" class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors">
                            <svg class="h-5 w-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            <span>Keranjang Saya</span>
                                <span data-cart-count class="ml-auto inline-flex min-w-[1.5rem] items-center justify-center rounded-full bg-indigo-600 px-2 py-1 text-xs font-semibold text-white {{ $cartCount === 0 ? 'hidden' : '' }}">{{ $cartCount }}</span>
                            </a>

                        <a href="{{ route('home', ['tab' => 'pembayaran']) }}" @click="open = false" class="group flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-semibold text-slate-200 hover:bg-white/10 transition-colors">
                            <svg class="h-5 w-5 text-slate-300 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span>Metode Pembayaran</span>
                        </a>
                    </nav>

                            @auth
                        <div class="mt-auto px-3 pb-5">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                <button type="submit" class="w-full group flex items-center justify-center gap-2 rounded-2xl border border-red-500/30 bg-red-500/10 px-4 py-3 text-sm font-semibold text-red-300 hover:bg-red-500/15 transition-colors">
                                    <svg class="h-5 w-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                            </svg>
                                    Keluar
                                        </button>
                                    </form>
                                </div>
                            @endauth
                </aside>
                </div>

            @endunless

        @endif

        {{-- Page Content with Proper Styling --}}
        <main class="p-0 bg-white dark:bg-slate-900 flex-grow transition-colors duration-300">
            @yield('content')
        </main>
    </div>

    @unless($hideGuestNavFooter ?? false)
    {{-- Footer (disembunyikan di mode fokus detail produk dari keranjang) --}}
    <footer x-cloak x-show="showCatalog" class="bg-gradient-to-br from-slate-800 via-blue-900 to-slate-900 dark:from-slate-900 dark:via-slate-950 dark:to-slate-950 border-t border-slate-700/50 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                {{-- Brand --}}
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">vorelpos</h3>
                    <p class="text-slate-300 text-sm">Partner digital terbaik untuk bisnis Anda. vorelpos menghadirkan pengalaman kasir yang cepat, aman, dan mudah digunakan kapan saja.</p>
                </div>

                {{-- Navigation --}}
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Navigasi</h4>
                    <ul class="space-y-3">
                        <li>
                            <a href="{{ url('/') }}" class="group inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">
                                <span class="h-px w-3 bg-slate-600 group-hover:w-5 group-hover:bg-cyan-400 transition-all duration-200"></span>
                                Home
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/catalog') }}" class="group inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">
                                <span class="h-px w-3 bg-slate-600 group-hover:w-5 group-hover:bg-cyan-400 transition-all duration-200"></span>
                                Catalog
                            </a>
                        </li>
                        <li>
                            <a href="{{ url('/cart') }}" class="group inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-all duration-200 hover:translate-x-1">
                                <span class="h-px w-3 bg-slate-600 group-hover:w-5 group-hover:bg-cyan-400 transition-all duration-200"></span>
                                Cart
                            </a>
                        </li>
                    </ul>
                </div>

                {{-- Information --}}
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Informasi</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-200">About</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-200">Privacy Policy</a></li>
                        <li><a href="#" class="text-slate-300 hover:text-white transition-colors duration-200">Terms of Service</a></li>
                    </ul>
                </div>

                {{-- Contact --}}
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Kontak</h4>
                    <ul class="space-y-2">
                        <li class="text-slate-300 text-sm">
                            Email: <a href="mailto:monzyyakun@gmail.com" class="hover:text-cyan-400 transition-colors duration-200 underline underline-offset-2 decoration-slate-500 hover:decoration-cyan-400">monzyyakun@gmail.com</a>
                        </li>
                        <li class="text-slate-300 text-sm">
                            Phone: <a href="https://wa.me/6283844383514" target="_blank" rel="noopener noreferrer" class="hover:text-cyan-400 transition-colors duration-200 underline underline-offset-2 decoration-slate-500 hover:decoration-cyan-400">+62-8384-4383-514</a>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Copyright --}}
            <div class="border-t border-slate-700/50 mt-8 pt-8 text-center">
                <p class="text-slate-400 text-sm">&copy; 2026 vorelpos. All rights reserved.</p>
            </div>
        </div>
    </footer>
    @endunless

    {{-- Dark Mode Initialization & Toggle Function --}}
    <script>
    // Initialize Dark Mode IMMEDIATELY before Alpine hydrates
    (function initDarkMode() {
        const savedTheme = localStorage.getItem('theme');
        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        const shouldBeDark = savedTheme === 'dark' || (!savedTheme && prefersDark);
        
        // Apply dark class to HTML element BEFORE anything else
        if (shouldBeDark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    })();

    // Toggle Dark Mode Function - Called by button
    function toggleDarkMode() {
        // Toggle the dark class on HTML element
        const isDark = document.documentElement.classList.toggle('dark');
        
        // Save preference
        const theme = isDark ? 'dark' : 'light';
        localStorage.setItem('theme', theme);
        
        // Dispatch event to update Alpine data
        document.dispatchEvent(new CustomEvent('dark-mode-change', {
            detail: { isDark: isDark }
        }));
        
        // Force a visual refresh by triggering Alpine reactivity
        if (window.Alpine) {
            Alpine.nextTick(() => {
                // Alpine will automatically update all x-show and dark: classes
            });
        }
    }

    // Listen for system theme preference changes
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
        // Only auto-switch if user hasn't manually set preference
        if (!localStorage.getItem('theme')) {
            if (e.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            // Dispatch event to keep Alpine data in sync
            document.dispatchEvent(new CustomEvent('dark-mode-change', {
                detail: { isDark: e.matches }
            }));
        }
    });

    // Update cart count badge
    function updateCartCount(count) {
        document.querySelectorAll('[data-cart-count]').forEach((badge) => {
            if (count > 0) {
                badge.textContent = count;
                badge.classList.remove('hidden');
            } else {
                badge.classList.add('hidden');
            }
        });
    }

    function showCartAddedToast() {
        if (typeof Swal === 'undefined') return;
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3500,
            timerProgressBar: true,
        });
        Toast.fire({
            icon: 'success',
            title: 'Produk berhasil ditambahkan!',
        });
    }
    </script>

    @livewireScripts
</body>
</html>