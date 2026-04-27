<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

state([
    'email' => '',
    'password' => '',
    'remember' => false,
]);

rules([
    'email' => ['required', 'string', 'email'],
    'password' => ['required', 'string'],
]);

$login = function () {
    $this->validate();

    if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    request()->session()->regenerate();

    // Redirect berdasarkan role user (cek dari database column)
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->intended(route('admin.dashboard', absolute: false));
    } elseif ($user->role === 'kasir') {
        return redirect()->intended(route('kasir.dashboard', absolute: false));
    }
    
    return redirect()->intended(route('home', absolute: false));
};

?>

<div class="min-h-screen bg-slate-50 flex items-center justify-center p-4 font-sans">
    <style>
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-15px); } }
        @keyframes gradientMove { 0%, 100% { background-position: 0% 50%; } 50% { background-position: 100% 50%; } }
        .anim-fade { animation: fadeInUp 0.6s ease-out forwards; }
        .anim-float { animation: float 6s ease-in-out infinite; }
        .anim-gradient { background-size: 200% 200%; animation: gradientMove 10s ease infinite; }
        .delay-1 { animation-delay: 100ms; }
        .delay-2 { animation-delay: 200ms; }
        .delay-3 { animation-delay: 300ms; }
        .delay-4 { animation-delay: 400ms; }
    </style>

    <div class="w-full max-w-5xl bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row anim-fade">
        
        {{-- LEFT: FORM --}}
        <div class="w-full md:w-1/2 p-8 lg:p-12 flex flex-col justify-center relative bg-white">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-400 via-blue-600 to-cyan-400"></div>

            <div class="text-center mb-8 anim-fade delay-1">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-600 to-cyan-500 shadow-lg shadow-blue-500/30 mb-4 anim-float">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-slate-900">Selamat Datang</h2>
                <p class="text-slate-500 mt-1 text-sm">Masuk untuk mengelola toko Anda</p>
            </div>

            @if (session('status'))
                <div class="mb-4 p-3 bg-emerald-50 text-emerald-700 rounded-xl text-sm border border-emerald-200 anim-fade delay-2">
                    {{ session('status') }}
                </div>
            @endif

            <form wire:submit.prevent="login" class="space-y-5">
                {{-- Email --}}
                <div class="space-y-1 anim-fade delay-2">
                    <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <input wire:model="email" type="email" id="email" placeholder="admin@vorelpos.id" 
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300" autofocus required>
                    </div>
                    @error('email') <span class="text-xs text-red-500 font-medium">{{ $message }}</span> @enderror
                </div>

                {{-- Password --}}
                <div class="space-y-1 anim-fade delay-3">
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-xs text-blue-600 hover:text-blue-800 font-medium transition-colors">Lupa password?</a>
                        @endif
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-slate-400 group-focus-within:text-blue-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input wire:model="password" type="password" id="password" placeholder="••••••••" 
                               class="w-full pl-10 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300" required>
                    </div>
                    @error('password') <span class="text-xs text-red-500 font-medium">{{ $message }}</span> @enderror
                </div>

                {{-- Remember Me --}}
                <div class="flex items-center anim-fade delay-3">
                    <input wire:model="remember" id="remember" type="checkbox" class="h-4 w-4 text-blue-600 border-slate-300 rounded focus:ring-blue-500 cursor-pointer">
                    <label for="remember" class="ml-2 block text-sm text-slate-600 cursor-pointer select-none">Ingat saya</label>
                </div>

                {{-- Button --}}
                <button type="submit" class="w-full py-3.5 px-4 bg-gradient-to-r from-blue-600 via-blue-500 to-cyan-500 text-white font-bold rounded-xl shadow-lg shadow-blue-500/30 hover:shadow-blue-500/50 hover:-translate-y-0.5 active:translate-y-0 transition-all duration-300 anim-fade delay-4 flex items-center justify-center gap-2 group">
                    <span>Masuk ke Akun</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </button>
            </form>

            <div class="mt-8 text-center anim-fade delay-4">
                <p class="text-sm text-slate-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-800 transition-colors">Daftar sekarang</a>
                </p>
            </div>

            <div class="mt-auto pt-8 text-center">
                <a href="{{ route('home') }}" class="inline-flex items-center text-sm text-slate-500 hover:text-blue-600 transition-colors group">
                    <svg class="w-4 h-4 mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Kembali ke Katalog
                </a>
            </div>
        </div>

        {{-- RIGHT: VISUALS --}}
        <div class="hidden md:flex w-1/2 bg-gradient-to-br from-blue-600 via-blue-700 to-cyan-600 anim-gradient relative items-center justify-center overflow-hidden">
            <div class="absolute top-0 right-0 w-64 h-64 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 anim-float"></div>
            <div class="absolute bottom-0 left-0 w-64 h-64 bg-cyan-400 rounded-full mix-blend-multiply filter blur-3xl opacity-20 anim-float" style="animation-delay: 2s;"></div>
            
            <div class="relative z-10 text-center text-white p-8">
                <div class="mb-6">
                     <div class="inline-block p-4 bg-white/10 rounded-full backdrop-blur-sm border border-white/20 mb-4 anim-float">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h1 class="text-5xl font-extrabold tracking-tight mb-2">WELCOME!</h1>
                    <p class="text-blue-100 text-lg">Log in to continue</p>
                </div>

                <div class="space-y-4 mt-8">
                    <div class="flex items-center justify-center gap-3 bg-white/10 backdrop-blur-md rounded-lg px-4 py-2 border border-white/10">
                        <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm font-medium">Akses Dashboard Lengkap</span>
                    </div>
                    <div class="flex items-center justify-center gap-3 bg-white/10 backdrop-blur-md rounded-lg px-4 py-2 border border-white/10">
                        <svg class="w-5 h-5 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span class="text-sm font-medium">Kelola Transaksi Mudah</span>
                    </div>
                </div>

                <div class="mt-10 grid grid-cols-3 gap-4 text-center">
                    <div>
                        <div class="text-2xl font-bold text-white">4</div>
                        <div class="text-xs text-blue-200">Users</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">10</div>
                        <div class="text-xs text-blue-200">Products</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-white">200%</div>
                        <div class="text-xs text-blue-200">Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>