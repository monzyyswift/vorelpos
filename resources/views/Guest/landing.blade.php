<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>vorelpos | Landing</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>
<body class="antialiased font-sans bg-slate-950 text-white">
    <section
        x-data="{
            activeSlide: 1,
            totalSlides: 3,
            timer: null,
            init() { this.startAutoplay() },
            startAutoplay() {
                clearInterval(this.timer)
                this.timer = setInterval(() => {
                    this.activeSlide = this.activeSlide >= this.totalSlides ? 1 : this.activeSlide + 1
                }, 5000)
            },
            pauseAutoplay() {
                clearInterval(this.timer)
                this.timer = null
            },
            goToSlide(n) {
                this.activeSlide = n
                this.startAutoplay()
            },
            prevSlide() {
                this.activeSlide = this.activeSlide <= 1 ? this.totalSlides : this.activeSlide - 1
                this.startAutoplay()
            },
            nextSlide() {
                this.activeSlide = this.activeSlide >= this.totalSlides ? 1 : this.activeSlide + 1
                this.startAutoplay()
            }
        }"
        x-on:mouseenter="pauseAutoplay()"
        x-on:mouseleave="startAutoplay()"
        class="relative isolate min-h-[100dvh] flex flex-col overflow-hidden bg-slate-950"
    >
        {{-- Base: dark premium blue + subtle grid (shared underlay) --}}
        <div
            class="pointer-events-none absolute inset-0 bg-gradient-to-br from-[#0a1628] via-[#0f172a] to-[#020617]"
            aria-hidden="true"
        ></div>
        <div
            class="pointer-events-none absolute inset-0 opacity-[0.08] bg-[linear-gradient(rgba(255,255,255,0.85)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.85)_1px,transparent_1px)] bg-[size:28px_28px]"
            aria-hidden="true"
        ></div>

        {{-- Slide 1: Main — battle-royale silhouette + cyan glow base --}}
        <div
            x-cloak
            x-show="activeSlide === 1"
            x-transition:enter="transition-opacity duration-700 ease-in-out"
            x-transition:enter-start="opacity-0"
            x-transition:leave="transition-opacity duration-700 ease-in-out"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
        >
            <div class="absolute inset-0 bg-gradient-to-b from-cyan-500/10 via-transparent to-transparent"></div>
            <div class="absolute bottom-0 left-1/2 h-[45%] w-[120%] -translate-x-1/2 bg-gradient-to-t from-cyan-400/35 via-sky-500/15 to-transparent blur-2xl"></div>
            <svg class="absolute bottom-0 left-1/2 h-[min(52vh,420px)] w-auto max-w-[92vw] -translate-x-1/2 translate-y-[8%] text-slate-900/80 opacity-[0.35] drop-shadow-[0_0_40px_rgba(34,211,238,0.55)]" viewBox="0 0 320 400" fill="currentColor" aria-hidden="true">
                <path d="M160 20c18 0 32 16 30 35l-4 38 28 12c8 3 14 10 16 18l8 40c2 12-4 24-15 30l-24 14-6 72h-26l-8-48-8 48h-26l-6-72-24-14c-11-6-17-18-15-30l8-40c2-8 8-15 16-18l28-12-4-38c-2-19 12-35 30-35z"/>
                <ellipse cx="160" cy="380" rx="120" ry="14" class="opacity-50"/>
            </svg>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-cyan-400/20 via-transparent to-blue-500/10 mix-blend-screen"></div>
        </div>

        {{-- Slide 2: Weapons / high-tier items — red–violet aggression --}}
        <div
            x-cloak
            x-show="activeSlide === 2"
            x-transition:enter="transition-opacity duration-700 ease-in-out"
            x-transition:enter-start="opacity-0"
            x-transition:leave="transition-opacity duration-700 ease-in-out"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
        >
            <div class="absolute inset-0 bg-gradient-to-tr from-rose-900/30 via-fuchsia-950/20 to-violet-950/40"></div>
            <div class="absolute -right-[10%] top-1/4 h-[70%] w-[55%] rounded-full bg-gradient-to-bl from-rose-600/25 to-purple-900/20 blur-3xl"></div>
            <div class="absolute bottom-[12%] left-[8%] h-[28vh] w-[80vw] max-w-xl rotate-[-8deg] opacity-45">
                <svg class="h-full w-full text-rose-950 drop-shadow-[0_0_50px_rgba(244,63,94,0.45)]" viewBox="0 0 480 200" fill="currentColor" aria-hidden="true">
                    <path d="M40 100h280l80-36 20 20-36 48 36 48-20 20-80-36H40c-22 0-40-18-40-40V100c0-22 18-40 40-40z"/>
                    <rect x="320" y="88" width="140" height="24" rx="6" opacity="0.85"/>
                </svg>
            </div>
        </div>

        {{-- Slide 3: Promo — bundle silhouette + sparks / dust (Tailwind animations) --}}
        <div
            x-cloak
            x-show="activeSlide === 3"
            x-transition:enter="transition-opacity duration-700 ease-in-out"
            x-transition:enter-start="opacity-0"
            x-transition:leave="transition-opacity duration-700 ease-in-out"
            x-transition:leave-end="opacity-0"
            class="absolute inset-0"
        >
            <div class="absolute inset-0 bg-gradient-to-b from-amber-900/15 via-slate-950/80 to-indigo-950/90"></div>
            <div class="absolute left-1/2 top-[18%] h-[40vh] w-[min(90vw,340px)] -translate-x-1/2 opacity-40">
                <svg class="h-full w-full text-amber-100/90 drop-shadow-[0_0_30px_rgba(251,191,36,0.35)]" viewBox="0 0 200 240" fill="currentColor" aria-hidden="true">
                    <rect x="40" y="40" width="120" height="140" rx="12"/>
                    <path d="M70 180h60v40H70z"/>
                    <rect x="55" y="60" width="90" height="22" rx="4" opacity="0.5"/>
                </svg>
            </div>
            <span class="absolute left-[12%] top-[22%] h-1 w-1 rounded-full bg-amber-200/90 opacity-70 animate-ping"></span>
            <span class="absolute left-[78%] top-[30%] h-1.5 w-1.5 rounded-full bg-white/80 opacity-60 animate-pulse"></span>
            <span class="absolute left-[65%] top-[48%] h-1 w-1 rounded-full bg-cyan-200/80 opacity-50 animate-pulse [animation-delay:400ms]"></span>
            <span class="absolute left-[22%] top-[55%] h-1 w-1 rounded-full bg-amber-100/70 opacity-40 animate-bounce"></span>
            <span class="absolute left-[48%] top-[38%] h-0.5 w-0.5 rounded-full bg-white animate-ping [animation-delay:200ms]"></span>
            <span class="absolute left-[85%] top-[62%] h-1 w-1 rounded-full bg-amber-200/60 opacity-55 animate-pulse [animation-delay:700ms]"></span>
            <span class="absolute left-[30%] top-[72%] h-1 w-1 rounded-full bg-yellow-200/50 animate-bounce [animation-delay:300ms]"></span>
            <span class="absolute left-[58%] top-[68%] h-0.5 w-0.5 rounded-full bg-white/90 animate-pulse"></span>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/3 bg-gradient-to-t from-amber-500/5 to-transparent"></div>
        </div>

        {{-- Vignette + readability (all slides) --}}
        <div
            class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_center,transparent_0%,rgba(0,0,0,0.5)_55%,rgba(0,0,0,0.92)_100%)]"
            aria-hidden="true"
        ></div>
        <div class="pointer-events-none absolute inset-0 shadow-[inset_0_0_120px_40px_rgba(0,0,0,0.75)]" aria-hidden="true"></div>

        {{-- Navigasi panah (glassmorphism) — absolute di kiri/kanan container banner --}}
        <button
            type="button"
            x-on:click="prevSlide()"
            class="absolute left-4 top-1/2 z-20 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white shadow-lg backdrop-blur-md transition-all duration-300 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-cyan-400/50 sm:h-12 sm:w-12"
            aria-label="Slide sebelumnya"
        >
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button
            type="button"
            x-on:click="nextSlide()"
            class="absolute right-4 top-1/2 z-20 inline-flex h-11 w-11 -translate-y-1/2 items-center justify-center rounded-full border border-white/10 bg-white/10 text-white shadow-lg backdrop-blur-md transition-all duration-300 hover:bg-white/20 focus:outline-none focus:ring-2 focus:ring-cyan-400/50 sm:h-12 sm:w-12"
            aria-label="Slide berikutnya"
        >
            <svg class="h-5 w-5 sm:h-6 sm:w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        {{-- Content --}}
        <div class="relative z-10 flex flex-1 flex-col items-center justify-center px-6 py-20 text-center">
            <div class="relative w-full max-w-4xl">
                {{-- Slide copy blocks (synced) --}}
                <div
                    x-show="activeSlide === 1"
                    x-transition:enter="transition-opacity duration-700 ease-in-out"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-700 ease-in-out"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="space-y-6"
                >
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">VORELPOS MARKETPLACE</p>
                    <h1 class="text-5xl sm:text-6xl font-extrabold leading-[1.08] bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                        Temukan Produk Terbaik untuk Maen FF
                    </h1>
                    <p class="mx-auto max-w-2xl text-lg text-gray-300">
                        Belanja cepat, tampilan modern, dan pengalaman checkout premium untuk member vorelpos.
                    </p>
                </div>
                <div
                    x-show="activeSlide === 2"
                    x-transition:enter="transition-opacity duration-700 ease-in-out"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-700 ease-in-out"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="space-y-6"
                >
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">VORELPOS MARKETPLACE</p>
                    <h1 class="text-5xl sm:text-6xl font-extrabold leading-[1.08] bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                        Senjata &amp; Item Tier Tinggi
                    </h1>
                    <p class="mx-auto max-w-2xl text-lg text-gray-300">
                        Upgrade loadout dengan koleksi curated: performa maksimal, estetika agresif, stok terjamin.
                    </p>
                </div>
                <div
                    x-show="activeSlide === 3"
                    x-transition:enter="transition-opacity duration-700 ease-in-out"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition-opacity duration-700 ease-in-out"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="space-y-6"
                >
                    <p class="text-sm font-semibold uppercase tracking-[0.3em] text-slate-400">VORELPOS MARKETPLACE</p>
                    <h1 class="text-5xl sm:text-6xl font-extrabold leading-[1.08] bg-gradient-to-r from-white to-gray-400 bg-clip-text text-transparent">
                        Promo Spesial Bundle Eksklusif
                    </h1>
                    <p class="mx-auto max-w-2xl text-lg text-gray-300">
                        Paket hemat dengan bonus menarik — kilatkan timing checkout sebelum slot promo habis.
                    </p>
                </div>

                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row sm:gap-4">
                    <a
                        href="{{ route('catalog') }}"
                        class="inline-flex w-full sm:w-auto min-w-[200px] items-center justify-center rounded-2xl bg-white px-8 py-4 text-sm font-extrabold text-slate-900 shadow-lg transition hover:scale-105 hover:text-blue-900 hover:shadow-[0_0_20px_rgba(59,130,246,0.5)]"
                    >
                        Mulai Belanja
                    </a>
                    <a
                        href="{{ route('catalog') }}"
                        class="inline-flex w-full sm:w-auto min-w-[200px] items-center justify-center rounded-2xl border border-white/50 bg-transparent px-8 py-4 text-sm font-bold text-white backdrop-blur-sm transition hover:scale-[1.02] hover:border-white hover:bg-white/10 hover:shadow-[0_0_18px_rgba(255,255,255,0.12)]"
                    >
                        Jelajahi Katalog
                    </a>
                </div>
            </div>

            {{-- Dots (before scroll arrow) --}}
            <div class="mt-14 flex items-center justify-center gap-2">
                <button
                    type="button"
                    x-on:click="goToSlide(1)"
                    class="rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-cyan-400/60 focus:ring-offset-2 focus:ring-offset-slate-950"
                    :class="activeSlide === 1 ? 'h-2.5 w-8 bg-white' : 'h-2 w-2 bg-white/25 hover:bg-white/45'"
                    aria-label="Slide 1"
                ></button>
                <button
                    type="button"
                    x-on:click="goToSlide(2)"
                    class="rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-cyan-400/60 focus:ring-offset-2 focus:ring-offset-slate-950"
                    :class="activeSlide === 2 ? 'h-2.5 w-8 bg-white' : 'h-2 w-2 bg-white/25 hover:bg-white/45'"
                    aria-label="Slide 2"
                ></button>
                <button
                    type="button"
                    x-on:click="goToSlide(3)"
                    class="rounded-full transition-all duration-300 focus:outline-none focus:ring-2 focus:ring-cyan-400/60 focus:ring-offset-2 focus:ring-offset-slate-950"
                    :class="activeSlide === 3 ? 'h-2.5 w-8 bg-white' : 'h-2 w-2 bg-white/25 hover:bg-white/45'"
                    aria-label="Slide 3"
                ></button>
            </div>

            {{-- Scroll to catalog --}}
            <a
                href="{{ route('catalog') }}"
                class="mt-6 inline-flex flex-col items-center gap-1 text-slate-400 transition hover:text-white"
                aria-label="Lanjut ke katalog"
            >
                <span class="text-xs uppercase tracking-widest opacity-80">Jelajahi</span>
                <svg class="h-6 w-6 animate-bounce opacity-90" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                </svg>
            </a>
        </div>
    </section>
</body>
</html>
