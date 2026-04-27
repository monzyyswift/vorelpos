<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - vorelpos</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>[x-cloak] { display: none !important; }</style>
    <script>
    (function initVorelTheme() {
        var saved = localStorage.getItem('theme');
        var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        var shouldBeDark = saved === 'dark' || (!saved && prefersDark);
        if (shouldBeDark) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    })();
    </script>
    @livewireStyles
    @stack('styles')
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased transition-colors duration-300 dark:bg-[#0f172a] dark:text-slate-100"
      x-data="{
          sidebarCollapsed: false,
          isDark: localStorage.getItem('theme') === 'dark' || (!localStorage.getItem('theme') && window.matchMedia('(prefers-color-scheme: dark)').matches),
          profileDropdownOpen: false
      }"
      @dark-mode-change.window="isDark = $event.detail.isDark">
    <div class="flex h-screen overflow-hidden bg-slate-50 transition-colors duration-300 dark:bg-[#0f172a]">
        
        @include('layouts.sidebar')

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col overflow-hidden transition-[margin-left] duration-300 ease-in-out"
             :class="sidebarCollapsed ? 'md:ml-20' : 'md:ml-64'">
            {{-- Top Bar Mobile --}}
            <header class="md:hidden bg-white dark:bg-slate-900 border-b border-slate-200 dark:border-slate-700 px-4 py-3 flex items-center justify-between">
                <span class="font-bold text-slate-800 dark:text-slate-100">vorelpos</span>
                <div class="flex items-center gap-2">
                    <button type="button" @click="toggleDarkMode()" class="p-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors focus:outline-none" title="Toggle dark mode">
                        <svg x-show="!isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm text-red-600">Logout</button></form>
                </div>
            </header>

            {{-- Page Content Header Desktop --}}
            <header class="hidden md:flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900">
                <div class="flex items-center gap-4">
                    {{-- Toggle Sidebar Button --}}
                    <button @click="sidebarCollapsed = !sidebarCollapsed" 
                        class="relative p-1.5 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 hover:scale-105 transition-all duration-300"
                            title="Toggle Sidebar">
                        <svg x-show="!sidebarCollapsed" class="w-5 h-5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                        <svg x-show="sidebarCollapsed" class="w-5 h-5 transition-transform duration-300 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold text-slate-900 dark:text-slate-100">@yield('page-title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <button type="button" @click="toggleDarkMode()" class="p-2 rounded-lg text-slate-500 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700 transition-colors focus:outline-none" title="Toggle dark mode">
                        <svg x-show="!isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                        </svg>
                        <svg x-show="isDark" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </button>
                    <div class="relative" @click.away="profileDropdownOpen = false">
                        <button type="button"
                                @click="profileDropdownOpen = !profileDropdownOpen"
                                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 px-3 py-1.5 hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors">
                            @if(auth()->user()->avatar)
                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar Vorel Admin" class="w-8 h-8 rounded-full object-cover border border-slate-200 dark:border-slate-600">
                            @else
                                <div class="w-8 h-8 rounded-full bg-indigo-100 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300 flex items-center justify-center font-semibold text-xs">
                                    VA
                                </div>
                            @endif
                            <span class="text-sm font-medium text-slate-700 dark:text-slate-200 hidden sm:inline">Vorel Admin</span>
                            <svg class="w-4 h-4 text-slate-500 dark:text-slate-300 transition-transform duration-200"
                                 :class="profileDropdownOpen ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div x-show="profileDropdownOpen"
                             x-cloak
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 -translate-y-2"
                             x-transition:enter-end="opacity-100 translate-y-0"
                             x-transition:leave="transition ease-in duration-150"
                             x-transition:leave-start="opacity-100 translate-y-0"
                             x-transition:leave-end="opacity-0 -translate-y-2"
                             class="absolute right-0 mt-3 w-64 rounded-2xl border border-slate-200/70 dark:border-slate-700 backdrop-blur-md bg-white/95 dark:bg-slate-800/90 ring-1 ring-black/5 dark:ring-white/10 shadow-2xl z-[70] overflow-hidden">
                            <div class="px-4 py-4 border-b border-slate-200 dark:border-gray-700">
                                <div class="flex items-center gap-3">
                                    @if(auth()->user()->avatar)
                                        <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar Vorel Admin" class="w-11 h-11 rounded-full object-cover border-2 border-white/60 dark:border-slate-600 shadow-md">
                                    @else
                                        <div class="w-11 h-11 rounded-full bg-gradient-to-br from-indigo-500 to-blue-500 text-white flex items-center justify-center font-bold text-sm shadow-md">
                                            VA
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100 truncate">Vorel Admin</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-300 truncate">Administrator</p>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('profile.edit') }}"
                               class="group flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-100/80 dark:hover:bg-slate-700/80 hover:pl-5 transition-all duration-300">
                                <svg class="w-4 h-4 text-indigo-500 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Edit Profil
                            </a>
                            <a href="{{ route('profile.edit') }}#settings"
                               class="group flex items-center gap-3 px-4 py-3 text-sm text-slate-700 dark:text-slate-200 hover:bg-slate-100/80 dark:hover:bg-slate-700/80 hover:pl-5 transition-all duration-300 border-t border-slate-200 dark:border-gray-700">
                                <svg class="w-4 h-4 text-slate-500 dark:text-slate-300 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317a1 1 0 011.35-.936l1.086.434a1 1 0 00.838 0l1.086-.434a1 1 0 011.35.936l.127 1.194a1 1 0 00.558.78l1.062.53a1 1 0 01.432 1.34l-.53 1.062a1 1 0 000 .838l.53 1.062a1 1 0 01-.432 1.34l-1.062.53a1 1 0 00-.558.78l-.127 1.194a1 1 0 01-1.35.936l-1.086-.434a1 1 0 00-.838 0l-1.086.434a1 1 0 01-1.35-.936l-.127-1.194a1 1 0 00-.558-.78l-1.062-.53a1 1 0 01-.432-1.34l.53-1.062a1 1 0 000-.838l-.53-1.062a1 1 0 01.432-1.34l1.062-.53a1 1 0 00.558-.78l.127-1.194z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15a3 3 0 100-6 3 3 0 000 6z"/>
                                </svg>
                                Pengaturan
                            </a>
                            <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-200 dark:border-gray-700">
                                @csrf
                                <button type="submit"
                                        class="group w-full flex items-center gap-3 px-4 py-3 text-left text-sm text-red-600 dark:text-red-400 hover:bg-red-50/90 dark:hover:bg-red-900/20 hover:pl-5 transition-all duration-300">
                                    <svg class="w-4 h-4 text-red-500 group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            
            <main class="flex-1 overflow-y-auto bg-slate-50 p-4 transition-colors duration-300 dark:bg-[#0f172a] md:p-6 lg:p-8">
                @if(session('success'))
                    <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center gap-3 text-emerald-700 text-sm">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        {{ session('success') }}
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm">
                        <ul class="list-disc pl-4 space-y-1">
                            @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
    function toggleDarkMode() {
        var isDark = document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        document.dispatchEvent(new CustomEvent('dark-mode-change', { detail: { isDark: isDark } }));
    }

    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
        if (!localStorage.getItem('theme')) {
            if (e.matches) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
            document.dispatchEvent(new CustomEvent('dark-mode-change', { detail: { isDark: e.matches } }));
        }
    });
    </script>
    @stack('scripts')
    @livewireScripts
</body>
</html>