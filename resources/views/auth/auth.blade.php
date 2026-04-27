@php
    $authMode = $authMode ?? 'login';
    $initialLogin = $authMode === 'login' && ! ($errors->any() && old('name') !== null);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Autentikasi — vorelpos</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak]{display:none!important}</style>
</head>
<body
    class="min-h-screen flex items-center justify-center p-4 sm:p-6 bg-[#020617] text-slate-100 antialiased"
    x-data="authSliding(@js($initialLogin))"
>
    {{-- Vignette latar Vorelpos --}}
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(ellipse_at_center,transparent_0%,rgba(0,0,0,0.55)_55%,rgba(0,0,0,0.92)_100%)]" aria-hidden="true"></div>
    <div class="pointer-events-none fixed inset-0 bg-[radial-gradient(circle_at_20%_30%,rgba(59,130,246,0.12),transparent_45%),radial-gradient(circle_at_80%_70%,rgba(99,102,241,0.1),transparent_40%)]" aria-hidden="true"></div>

    <div class="relative z-10 w-full max-w-5xl">
        <div class="mx-auto flex w-full max-w-5xl flex-col overflow-hidden rounded-3xl bg-white shadow-2xl min-h-[560px] h-auto md:h-[600px] md:min-h-[600px] max-h-[min(92vh,760px)]">
            {{-- Track geser: 200% lebar, dua layar penuh --}}
            <div
                class="flex h-full min-h-[520px] w-[200%] shrink-0 flex-1 transition-all duration-500 ease-in-out"
                :class="isLogin ? 'translate-x-0' : '-translate-x-1/2'"
            >
                {{-- Layar 1: Form Login (kiri) | Branding Login (kanan) --}}
                <div class="flex h-full w-1/2 shrink-0 flex-col md:flex-row">
                    {{-- Panel putih — Login --}}
                    <div class="flex min-h-0 w-full flex-col justify-center overflow-y-auto bg-white px-5 py-8 sm:px-8 md:w-1/2">
                        <div class="mx-auto w-full max-w-md">
                            <p class="text-sm uppercase tracking-[0.2em] text-blue-600">Login Akun</p>
                            <h2 class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">Masuk ke Akun Anda</h2>
                            <p class="mt-2 text-sm text-slate-600">Gunakan email dan password yang sudah terdaftar.</p>

                            @if (session('status'))
                                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2 text-sm text-emerald-700">
                                    {{ session('status') }}
                                </div>
                            @endif

                            @if ($errors->any() && old('name') === null)
                                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                                    <ul class="space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.post') }}" class="mt-6 space-y-5">
                                @csrf
                                <div>
                                    <label for="login-email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                    <input type="email" id="login-email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                           class="w-full rounded-xl border border-slate-300/70 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                           placeholder="contoh@email.com">
                                </div>
                                <div>
                                    <div class="mb-2 flex items-center justify-between">
                                        <label for="login-password" class="block text-sm font-semibold text-slate-700">Password</label>
                                        <a href="{{ route('password.request') }}" class="text-xs font-medium text-blue-600 hover:underline">Lupa password?</a>
                                    </div>
                                    <div class="relative">
                                        <input :type="showPasswordLogin ? 'text' : 'password'" id="login-password" name="password" required autocomplete="current-password"
                                               class="w-full rounded-xl border border-slate-300/70 bg-white px-4 py-3 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                               placeholder="Masukkan password">
                                        <button type="button" x-on:click="showPasswordLogin = !showPasswordLogin" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-600 transition-colors">
                                            <svg x-show="!showPasswordLogin" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showPasswordLogin" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.944-9.543-7a9.964 9.964 0 012.223-3.592m2.55-1.9A9.956 9.956 0 0112 5c4.478 0 8.27 2.943 9.543 7a9.968 9.968 0 01-4.205 5.197M15 12a3 3 0 00-3-3m0 0a2.99 2.99 0 00-2.12.879M3 3l18 18"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <label for="remember" class="flex items-center gap-2 text-sm text-slate-600">
                                    <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}
                                           class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                    Ingat saya
                                </label>
                                <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 transition-all duration-300 hover:scale-[1.01] hover:shadow-xl">
                                    Masuk Sekarang
                                </button>
                                <p class="text-center text-sm text-slate-600">
                                    Belum punya akun?
                                    <button type="button" x-on:click="isLogin = false" class="font-semibold text-blue-600 hover:underline">Daftar di sini</button>
                                </p>
                                <p class="text-center text-sm">
                                    <a href="{{ route('catalog') }}" class="font-medium text-slate-500 transition-colors hover:text-blue-600">Kembali ke Katalog</a>
                                </p>
                            </form>
                        </div>
                    </div>

                    {{-- Panel biru — Branding Login (image_15) --}}
                    <div class="relative flex min-h-[280px] w-full flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-900 px-6 py-8 sm:px-10 md:min-h-0 md:w-1/2">
                        <div class="pointer-events-none absolute inset-0 opacity-[0.07] bg-[linear-gradient(rgba(255,255,255,0.85)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.85)_1px,transparent_1px)] bg-[size:28px_28px]"></div>
                        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_30%_40%,rgba(59,130,246,0.35),transparent_45%),radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.25),transparent_40%)]"></div>
                        <div class="relative z-10 flex flex-1 flex-col justify-center">
                            <p class="text-sm uppercase tracking-[0.32em] text-blue-200/90">vorelpos</p>
                            <h1 class="mt-4 text-3xl font-black leading-tight text-white sm:text-4xl lg:text-[2.35rem]">Selamat datang kembali, lanjutkan belanja dengan nyaman.</h1>
                            <p class="mt-4 text-sm leading-relaxed text-blue-100/90 sm:text-base">Masuk untuk mengelola keranjang, melihat riwayat transaksi, dan menyelesaikan checkout lebih cepat.</p>
                            <div class="mt-8 flex justify-center sm:justify-start">
                                <img src="{{ asset('images/auth/image_15.png') }}" alt="" class="max-h-44 w-auto object-contain opacity-95 drop-shadow-[0_0_24px_rgba(56,189,248,0.35)]" loading="lazy" onerror="this.classList.add('hidden')">
                            </div>
                        </div>
                        <div class="relative z-10 mt-6">
                            <button type="button" x-on:click="isLogin = false" class="w-full rounded-xl border border-white/25 bg-white/10 px-4 py-3 text-sm font-semibold text-white backdrop-blur-sm transition-all duration-500 ease-in-out hover:bg-white/20">
                                Daftar Sekarang
                            </button>
                        </div>
                    </div>
                </div>

                {{-- Layar 2: Branding Register (kiri) | Form Register (kanan) --}}
                <div class="flex h-full w-1/2 shrink-0 flex-col md:flex-row">
                    {{-- Panel biru — Branding Register (image_14) --}}
                    <div class="relative flex min-h-[280px] w-full flex-col justify-between overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-900 px-6 py-8 sm:px-10 md:min-h-0 md:w-1/2">
                        <div class="pointer-events-none absolute inset-0 opacity-[0.07] bg-[linear-gradient(rgba(255,255,255,0.85)_1px,transparent_1px),linear-gradient(90deg,rgba(255,255,255,0.85)_1px,transparent_1px)] bg-[size:28px_28px]"></div>
                        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_70%_30%,rgba(59,130,246,0.35),transparent_45%),radial-gradient(circle_at_20%_80%,rgba(14,116,144,0.2),transparent_40%)]"></div>
                        <div class="relative z-10 flex flex-1 flex-col justify-center">
                            <p class="text-sm uppercase tracking-[0.32em] text-blue-200/90">vorelpos</p>
                            <h1 class="mt-4 text-3xl font-black leading-tight text-white sm:text-4xl lg:text-[2.35rem]">Daftar akun pembeli dalam pengalaman yang aman dan premium.</h1>
                            <p class="mt-4 text-sm leading-relaxed text-blue-100/90 sm:text-base">Pantau transaksi, status pesanan, dan histori belanja dalam satu dashboard modern.</p>
                            <div class="mt-8 flex justify-center sm:justify-start">
                                <img src="{{ asset('images/auth/image_14.png') }}" alt="" class="max-h-44 w-auto object-contain opacity-95 drop-shadow-[0_0_24px_rgba(56,189,248,0.35)]" loading="lazy" onerror="this.classList.add('hidden')">
                            </div>
                        </div>
                        <div class="relative z-10 mt-6">
                            <button type="button" x-on:click="isLogin = true" class="w-full rounded-xl border border-white/25 bg-white/10 px-4 py-3 text-sm font-semibold text-white backdrop-blur-sm transition-all duration-500 ease-in-out hover:bg-white/20">
                                Masuk Sekarang
                            </button>
                        </div>
                    </div>

                    {{-- Panel putih — Register --}}
                    <div class="flex min-h-0 w-full flex-col justify-center overflow-y-auto bg-white px-5 py-8 sm:px-8 md:w-1/2">
                        <div class="mx-auto w-full max-w-md">
                            <p class="text-sm uppercase tracking-[0.2em] text-blue-600">Akun Pembeli</p>
                            <h2 class="mt-2 text-2xl font-extrabold text-slate-900 sm:text-3xl">Buat Akun Baru</h2>

                            @if ($errors->any() && old('name') !== null)
                                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 px-3 py-2 text-sm text-red-700">
                                    <ul class="space-y-0.5">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register.post') }}" class="mt-6 space-y-5">
                                @csrf
                                <div>
                                    <label for="reg-name" class="mb-2 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                                    <input type="text" id="reg-name" name="name" value="{{ old('name') }}" required autocomplete="name"
                                           class="w-full rounded-xl border border-slate-300/70 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                           placeholder="Masukkan nama lengkap">
                                    @error('name')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="reg-email" class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                                    <input type="email" id="reg-email" name="email" value="{{ old('email') }}" required autocomplete="username"
                                           class="w-full rounded-xl border border-slate-300/70 bg-white px-4 py-3 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                           placeholder="contoh@email.com">
                                    @error('email')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="reg-password" class="mb-2 block text-sm font-semibold text-slate-700">Password</label>
                                    <div class="relative">
                                        <input
                                            x-on:input="onPasswordInput($event.target.value)"
                                            :type="showPasswordReg ? 'text' : 'password'"
                                            id="reg-password"
                                            name="password"
                                            required
                                            autocomplete="new-password"
                                            class="w-full rounded-xl border border-slate-300/70 bg-white px-4 py-3 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                            placeholder="Buat password aman"
                                        >
                                        <button type="button" x-on:click="showPasswordReg = !showPasswordReg" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-600 transition-colors">
                                            <svg x-show="!showPasswordReg" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showPasswordReg" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.944-9.543-7a9.964 9.964 0 012.223-3.592m2.55-1.9A9.956 9.956 0 0112 5c4.478 0 8.27 2.943 9.543 7a9.968 9.968 0 01-4.205 5.197M15 12a3 3 0 00-3-3m0 0a2.99 2.99 0 00-2.12.879M3 3l18 18"/></svg>
                                        </button>
                                    </div>
                                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                                        <div class="h-full rounded-full transition-all duration-300" :class="strengthColor" :style="`width: ${strengthPercent}%`"></div>
                                    </div>
                                    <p class="mt-2 text-xs font-medium" :class="strengthTextColor" x-text="strengthLabel"></p>
                                    <ul class="mt-3 space-y-1 text-xs">
                                        <li class="flex items-center gap-2" :class="rules.minLength ? 'text-emerald-600' : 'text-slate-500'">
                                            <span x-text="rules.minLength ? '✓' : '•'"></span> Minimal 8 karakter
                                        </li>
                                        <li class="flex items-center gap-2" :class="rules.firstUpper ? 'text-emerald-600' : 'text-slate-500'">
                                            <span x-text="rules.firstUpper ? '✓' : '•'"></span> Diawali huruf kapital
                                        </li>
                                        <li class="flex items-center gap-2" :class="rules.lowerAndNumber ? 'text-emerald-600' : 'text-slate-500'">
                                            <span x-text="rules.lowerAndNumber ? '✓' : '•'"></span> Kombinasi huruf kecil dan angka
                                        </li>
                                    </ul>
                                    @error('password')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="reg-password-confirmation" class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi Password</label>
                                    <div class="relative">
                                        <input :type="showConfirmPassword ? 'text' : 'password'" id="reg-password-confirmation" name="password_confirmation" required autocomplete="new-password"
                                               class="w-full rounded-xl border border-slate-300/70 bg-white px-4 py-3 pr-12 text-slate-900 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                               placeholder="Ulangi password">
                                        <button type="button" x-on:click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-600 transition-colors">
                                            <svg x-show="!showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/></svg>
                                            <svg x-show="showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-cloak><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.944-9.543-7a9.964 9.964 0 012.223-3.592m2.55-1.9A9.956 9.956 0 0112 5c4.478 0 8.27 2.943 9.543 7a9.968 9.968 0 01-4.205 5.197M15 12a3 3 0 00-3-3m0 0a2.99 2.99 0 00-2.12.879M3 3l18 18"/></svg>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                        <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                                <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 transition-all duration-300 hover:scale-[1.01] hover:shadow-xl">
                                    Daftar Sekarang
                                </button>
                                <p class="text-center text-sm text-slate-600">
                                    Sudah punya akun?
                                    <button type="button" x-on:click="isLogin = true" class="font-semibold text-blue-600 hover:underline">Masuk di sini</button>
                                </p>
                                <p class="text-center text-sm">
                                    <a href="{{ route('catalog') }}" class="font-medium text-slate-500 transition-colors hover:text-blue-600">Kembali ke Katalog</a>
                                </p>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
