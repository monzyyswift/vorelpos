<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use Spatie\Permission\Models\Role;

new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $address = '';
    public string $password = '';
    public string $password_confirmation = '';

    /**
     * Handle an incoming registration request.
     */
    public function register(): void
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => [
                'required',
                'string',
                'confirmed',
                'min:8',
                'regex:/^[A-Z](?=.*[a-z])(?=.*\d).+$/',
            ],
        ], [
            'password.min' => 'Password minimal 8 karakter.',
            'password.regex' => 'Password harus diawali huruf kapital serta mengandung huruf kecil dan angka.',
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $validated['role'] = 'pembeli';

        $user = User::create($validated);

        Role::firstOrCreate(['name' => 'pembeli', 'guard_name' => 'web']);
        $user->assignRole('pembeli');

        event(new Registered($user));

        Auth::login($user);

        $this->redirect(route('home', absolute: false), navigate: true);
    }
}; ?>

<div class="fixed inset-0 z-50" x-data="registerUI()" x-cloak>
    <div class="grid min-h-screen grid-cols-1 lg:grid-cols-2 bg-slate-950">
        <section class="relative hidden lg:flex items-center overflow-hidden bg-gradient-to-br from-slate-950 via-blue-950 to-indigo-900 px-14">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_20%_30%,rgba(59,130,246,0.35),transparent_40%),radial-gradient(circle_at_80%_20%,rgba(99,102,241,0.3),transparent_38%),radial-gradient(circle_at_60%_80%,rgba(14,116,144,0.25),transparent_45%)]"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: linear-gradient(rgba(255,255,255,0.2) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,0.2) 1px, transparent 1px); background-size: 30px 30px;"></div>
            <div class="relative max-w-lg text-white">
                <p class="text-sm uppercase tracking-[0.32em] text-blue-200/90">vorelpos</p>
                <h1 class="mt-5 text-5xl font-black leading-tight">Daftar akun pembeli dalam pengalaman yang aman dan premium.</h1>
                <p class="mt-5 text-base text-blue-100/90">Pantau transaksi, status pesanan, dan histori belanja dalam satu dashboard modern.</p>
            </div>
        </section>

        <section class="relative flex items-center justify-center px-5 py-10 sm:px-8 bg-slate-100 dark:bg-slate-950">
            <div class="w-full max-w-xl rounded-3xl border border-white/30 bg-white/65 dark:bg-slate-900/55 shadow-2xl backdrop-blur-xl flex flex-col h-auto max-h-[90vh]">
                {{-- Header --}}
                <div class="p-6 sm:p-8 border-b border-white/20 dark:border-slate-700/50">
                    <div class="mb-4">
                        <p class="text-sm uppercase tracking-[0.2em] text-blue-600 dark:text-blue-300">Akun Pembeli</p>
                        <h2 class="mt-2 text-3xl font-extrabold text-slate-900 dark:text-slate-100">Buat Akun Baru</h2>
                    </div>
                    
                    {{-- Progress Indicator --}}
                    <div class="flex items-center gap-3 mt-5">
                        <div class="flex-1 h-1 rounded-full transition-all duration-300"
                             :class="regStep >= 1 ? 'bg-blue-500' : 'bg-slate-300 dark:bg-slate-700'"></div>
                        <div class="flex-1 h-1 rounded-full transition-all duration-300"
                             :class="regStep >= 2 ? 'bg-blue-500' : 'bg-slate-300 dark:bg-slate-700'"></div>
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-3">
                        <span x-text="`Langkah ${regStep}`"></span> dari 2
                    </p>
                </div>

                {{-- Form Container with Scrolling --}}
                <div class="flex-1 overflow-y-auto overflow-x-hidden p-1">
                    <form method="POST" action="{{ route('register.post') }}" class="space-y-5 p-6 sm:p-8 pb-10">
                    @csrf
                    
                    {{-- STEP 1: Data Diri --}}
                    <div x-show="regStep === 1"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-4"
                         x-cloak class="space-y-5">
                        
                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Nama Lengkap</label>
                            <input wire:model="name" id="name" type="text" name="name" required autofocus autocomplete="name"
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                   placeholder="Masukkan nama lengkap">
                            @error('name')
                                <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-600 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Email</label>
                            <input wire:model="email" id="email" type="email" name="email" required autocomplete="username"
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                   placeholder="contoh@email.com">
                            @error('email')
                                <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-600 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Nomor HP (opsional)</label>
                            <input wire:model="phone" id="phone" type="text" name="phone" autocomplete="tel"
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                   placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-600 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="address" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Alamat (opsional)</label>
                            <textarea wire:model="address" id="address" name="address" rows="2"
                                      class="w-full rounded-xl border border-slate-300/70 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                      placeholder="Alamat pengiriman utama"></textarea>
                            @error('address')
                                <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-600 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Next Button for Step 1 --}}
                        <button type="button" @click="regStep = 2"
                                class="w-full rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 transition-all duration-300 hover:scale-[1.01] hover:shadow-xl">
                            Selanjutnya
                        </button>
                    </div>

                    
                    {{-- STEP 2: Keamanan (Password) --}}
                    <div x-show="regStep === 2"
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 translate-y-4"
                         x-transition:enter-end="opacity-100 translate-y-0"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 -translate-y-4"
                         x-cloak class="space-y-5">
                        
                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Password</label>
                            <div class="relative">
                                <input wire:model="password" @input="onPasswordInput($event.target.value)" id="password" :type="showPassword ? 'text' : 'password'" name="password" required autocomplete="new-password"
                                       class="w-full rounded-xl border border-slate-300/70 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 px-4 py-3 pr-12 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                       placeholder="Buat password aman">
                                <button type="button" @click="showPassword = !showPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-600 transition-colors">
                                    <svg x-show="!showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.944-9.543-7a9.964 9.964 0 012.223-3.592m2.55-1.9A9.956 9.956 0 0112 5c4.478 0 8.27 2.943 9.543 7a9.968 9.968 0 01-4.205 5.197M15 12a3 3 0 00-3-3m0 0a2.99 2.99 0 00-2.12.879M3 3l18 18"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700">
                                <div class="h-full rounded-full transition-all duration-300"
                                     :class="strengthColor"
                                     :style="`width: ${strengthPercent}%`"></div>
                            </div>
                            <p class="mt-2 text-xs font-medium" :class="strengthTextColor" x-text="strengthLabel"></p>

                            <ul class="mt-3 space-y-1 text-xs">
                                <li class="flex items-center gap-2" :class="rules.minLength ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'">
                                    <span x-text="rules.minLength ? '✓' : '•'"></span> Minimal 8 karakter
                                </li>
                                <li class="flex items-center gap-2" :class="rules.firstUpper ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'">
                                    <span x-text="rules.firstUpper ? '✓' : '•'"></span> Diawali huruf kapital
                                </li>
                                <li class="flex items-center gap-2" :class="rules.lowerAndNumber ? 'text-emerald-600 dark:text-emerald-400' : 'text-slate-500 dark:text-slate-400'">
                                    <span x-text="rules.lowerAndNumber ? '✓' : '•'"></span> Kombinasi huruf kecil dan angka
                                </li>
                            </ul>

                            @error('password')
                                <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-600 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Konfirmasi Password</label>
                            <div class="relative">
                                <input wire:model="password_confirmation" id="password_confirmation" :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required autocomplete="new-password"
                                       class="w-full rounded-xl border border-slate-300/70 dark:border-slate-700 bg-white/80 dark:bg-slate-800/80 px-4 py-3 pr-12 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/20 outline-none transition-all duration-300"
                                       placeholder="Ulangi password">
                                <button type="button" @click="showConfirmPassword = !showConfirmPassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-blue-600 transition-colors">
                                    <svg x-show="!showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5s8.268 2.943 9.542 7c-1.274 4.057-5.065 7-9.542 7s-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg x-show="showConfirmPassword" class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.27-2.944-9.543-7a9.964 9.964 0 012.223-3.592m2.55-1.9A9.956 9.956 0 0112 5c4.478 0 8.27 2.943 9.543 7a9.968 9.968 0 01-4.205 5.197M15 12a3 3 0 00-3-3m0 0a2.99 2.99 0 00-2.12.879M3 3l18 18"/>
                                    </svg>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <p class="mt-2 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs text-red-600 dark:border-red-900/60 dark:bg-red-900/20 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Navigation Buttons for Step 2 --}}
                        <div class="flex gap-3 pt-2">
                            <button type="button" @click="regStep = 1"
                                    class="flex-1 rounded-xl border-2 border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-3 text-sm font-semibold text-slate-700 dark:text-slate-300 transition-all duration-300 hover:bg-slate-50 dark:hover:bg-slate-700 hover:border-slate-400 dark:hover:border-slate-500">
                                Kembali
                            </button>
                            <button type="submit"
                                    class="flex-1 rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 transition-all duration-300 hover:scale-[1.01] hover:shadow-xl">
                                Daftar Sekarang
                            </button>
                        </div>
                    </div>
                </form>
                </div>

                {{-- Footer --}}
                <div class="px-6 sm:px-8 py-4 border-t border-white/20 dark:border-slate-700/50 bg-white/40 dark:bg-slate-900/30 rounded-b-3xl">
                    <p class="text-center text-sm text-slate-600 dark:text-slate-300">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" wire:navigate class="font-semibold text-blue-600 dark:text-blue-300 hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </section>

@script
<script>
    Alpine.data('registerUI', () => ({
        regStep: 1,
        showPassword: false,
        showConfirmPassword: false,
        strengthPercent: 0,
        strengthLabel: 'Kekuatan password: belum diisi',
        strengthColor: 'bg-slate-300',
        strengthTextColor: 'text-slate-500',
        rules: {
            minLength: false,
            firstUpper: false,
            lowerAndNumber: false,
        },
        onPasswordInput(value) {
            this.rules.minLength = value.length >= 8;
            this.rules.firstUpper = /^[A-Z]/.test(value);
            this.rules.lowerAndNumber = /[a-z]/.test(value) && /\d/.test(value);

            const score = [this.rules.minLength, this.rules.firstUpper, this.rules.lowerAndNumber].filter(Boolean).length;
            this.strengthPercent = score === 0 ? 0 : score * 33.33;

            if (score <= 1) {
                this.strengthLabel = 'Kekuatan password: lemah';
                this.strengthColor = 'bg-red-500';
                this.strengthTextColor = 'text-red-500';
                return;
            }

            if (score === 2) {
                this.strengthLabel = 'Kekuatan password: sedang';
                this.strengthColor = 'bg-amber-500';
                this.strengthTextColor = 'text-amber-500';
                return;
            }

            this.strengthLabel = 'Kekuatan password: kuat';
            this.strengthColor = 'bg-emerald-500';
            this.strengthTextColor = 'text-emerald-500';
        },
    }));
</script>
@endscript
