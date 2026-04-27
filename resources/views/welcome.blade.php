<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Produk</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased font-sans bg-slate-100 dark:bg-slate-950" x-data="{ viewMode: 'landing' }">
    @php
        $products = $products ?? collect();
        $categories = $categories ?? collect();
        $filteredCategories = $categories->filter(function ($c) {
            $name = strtolower(trim($c->name ?? ''));
            return !in_array($name, ['aksesoris', 'headset'], true);
        });
    @endphp

    {{-- Landing Banner (Eksklusif) --}}
    <section
        x-cloak
        x-show="viewMode === 'landing'"
        class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-900 via-indigo-900 to-slate-950 px-6"
    >
        <div class="text-center text-white max-w-3xl">
            <h1 class="text-4xl sm:text-6xl font-black tracking-tight">Temukan Produk Terbaik untuk Maen FF</h1>
            <p class="mt-4 text-blue-100 text-lg">Belanja cepat, tampilan modern, dan pengalaman checkout premium untuk member vorelpos.</p>
            <button type="button"
                    @click="viewMode = 'catalog'; window.scrollTo({top: 0, behavior: 'smooth'})"
                    class="mt-8 inline-flex items-center gap-2 rounded-2xl bg-white px-8 py-4 text-sm font-extrabold text-blue-700 shadow-xl hover:bg-blue-50 transition">
                Mulai Belanja
            </button>
            <button type="button"
                    @click="viewMode = 'catalog'; window.scrollTo({top: 0, behavior: 'smooth'})"
                    class="mt-3 ml-0 sm:ml-3 inline-flex items-center gap-2 rounded-2xl border border-white/35 bg-white/10 px-8 py-4 text-sm font-bold text-white hover:bg-white/15 backdrop-blur-md transition">
                Jelajahi Katalog
            </button>
        </div>
    </section>

    {{-- Katalog Mode (Eksklusif: Navbar + Konten + Footer) --}}
    <div
        x-cloak
        x-show="viewMode === 'catalog'"
        x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 translate-y-10"
    >
        {{-- Sticky Navbar --}}
        <nav class="sticky top-0 z-[100] bg-slate-950/80 backdrop-blur-md border-b border-slate-700/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <span class="text-indigo-400 font-bold text-lg">vorelpos</span>
                <a href="{{ route('login') }}" class="text-sm font-semibold text-white bg-indigo-600 hover:bg-indigo-700 px-4 py-2 rounded-lg transition">Masuk</a>
            </div>
        </nav>

        {{-- Katalog --}}
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-10">
            <div class="mb-8">
                <h2 class="text-3xl font-black text-slate-900 dark:text-slate-100">Katalog Produk</h2>
                <p class="text-sm text-slate-600 dark:text-slate-300 mt-1">Pilih kategori dan produk favorit Anda.</p>
            </div>

            <div class="mb-8 flex flex-wrap gap-3">
                <a href="#" class="px-5 py-2.5 rounded-full bg-indigo-600 text-white font-semibold text-sm">Semua Kategori</a>
                @foreach($filteredCategories as $category)
                    <span class="px-5 py-2.5 rounded-full bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-700 dark:text-slate-200 text-sm font-semibold">
                        {{ $category->name }}
                    </span>
                @endforeach
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($products as $product)
                    <article class="rounded-2xl bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 p-5 shadow-sm">
                        <h3 class="font-bold text-slate-900 dark:text-slate-100">{{ $product->name }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </article>
                @empty
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-10 text-center text-slate-500 dark:text-slate-400">
                        Belum ada produk untuk ditampilkan.
                    </div>
                @endforelse
            </div>
        </main>

        {{-- Footer --}}
        <footer class="bg-slate-900 text-slate-300 py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-sm text-center">
                &copy; 2026 vorelpos. Semua hak dilindungi.
            </div>
        </footer>
    </div>
</body>
</html>
