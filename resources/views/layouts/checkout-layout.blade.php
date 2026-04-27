<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'vorelpos Checkout')</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @livewireStyles
    @stack('styles')
    
    <style>
        [x-cloak] { display: none !important; }

        @keyframes vorelSwalShake {
            0%, 100% { transform: translateX(0); }
            12%, 36%, 60%, 84% { transform: translateX(-6px); }
            24%, 48%, 72% { transform: translateX(6px); }
        }
        .vorel-swal-shake-popup {
            animation: vorelSwalShake 0.55s ease-in-out !important;
        }
        
        /* Focused Layout Styles */
        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        main {
            flex: 1;
        }
    </style>
</head>
<body class="bg-slate-50 dark:bg-slate-900 text-slate-900 dark:text-slate-100 transition-colors" x-data="{ isDark: localStorage.theme === 'dark' }">
    {{-- Main Content (Full Width without Navbar/Footer) --}}
    <main class="flex-grow w-full">
        @yield('content')
    </main>

    {{-- Livewire Scripts --}}
    @livewireScripts
    @stack('scripts')
    
    {{-- Dark Mode Toggle Script --}}
    <script>
        function toggleDarkMode() {
            const html = document.documentElement;
            const isDark = localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
            
            if (isDark) {
                html.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                html.classList.add('dark');
                localStorage.theme = 'dark';
            }
        }

        // Initialize dark mode on page load
        document.addEventListener('DOMContentLoaded', function() {
            const isDark = localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);
            if (isDark) {
                document.documentElement.classList.add('dark');
            }
        });
    </script>
</body>
</html>
