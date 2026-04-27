@extends('layouts.app')
@section('title', 'Pengaturan Profil')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-slate-50 via-slate-50 to-white dark:from-slate-950 dark:via-slate-900 dark:to-slate-950">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <div class="mb-8 sm:mb-10">
            <p class="text-xs font-bold uppercase tracking-[0.25em] text-indigo-600 dark:text-indigo-300">Akun Pembeli</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-950 dark:text-slate-100">Pengaturan Profil</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300">Kelola informasi akun dan preferensi belanja Anda.</p>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-700 dark:border-emerald-900/50 dark:bg-emerald-900/20 dark:text-emerald-200">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-6 sm:space-y-8">
            {{-- Card 1: Foto Profil & Informasi Pribadi --}}
            <div class="rounded-2xl border border-slate-200/70 bg-white/70 backdrop-blur-xl shadow-2xl shadow-indigo-500/5 dark:border-gray-700 dark:bg-gray-900/60 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200/70 dark:border-gray-700">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Foto Profil & Informasi Pribadi</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">Kelola data akun dan alamat pengiriman Anda.</p>
                </div>

                <form id="profileForm" method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" class="p-6 sm:p-7 space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                        <div class="relative">
                            @if($user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar {{ $user->name }}" class="w-24 h-24 rounded-full object-cover ring-4 ring-indigo-500/15 border border-white/40 dark:border-white/10">
                            @else
                                <div class="w-24 h-24 rounded-full bg-gradient-to-br from-indigo-600 to-cyan-500 text-white flex items-center justify-center text-3xl font-extrabold ring-4 ring-indigo-500/15">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif

                            <label for="avatar" class="absolute -bottom-1 -right-1 inline-flex items-center justify-center w-9 h-9 rounded-full bg-slate-900 text-white border border-white/10 shadow-lg hover:bg-slate-800 transition cursor-pointer">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h4l2-2h6l2 2h4v12H3V7z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 17a4 4 0 100-8 4 4 0 000 8z"/>
                                </svg>
                            </label>
                            <input id="avatar" name="avatar" type="file" accept="image/png,image/jpeg,image/jpg,image/webp" class="hidden">
                        </div>

                        <div class="min-w-0">
                            <p class="text-base font-bold text-slate-950 dark:text-slate-100 truncate">{{ $user->name }}</p>
                            <p class="mt-1 text-sm text-slate-600 dark:text-slate-300 truncate">{{ $user->email }}</p>
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Ukuran maks 2MB. Format: JPG/PNG/WEBP.</p>
                            @error('avatar')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div>
                            <label for="name" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Nama Lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-gray-700 bg-white/90 dark:bg-gray-800/70 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-300">
                            @error('name')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <div class="mb-2 flex items-center justify-between gap-3">
                                <label for="email" class="block text-sm font-semibold text-slate-700 dark:text-slate-200">Email</label>
                                <span class="inline-flex items-center gap-1 rounded-full border border-slate-200/70 bg-slate-50 px-2.5 py-1 text-[11px] font-semibold text-slate-600 dark:border-white/10 dark:bg-white/5 dark:text-slate-200">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                    Terverifikasi
                                </span>
                            </div>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" readonly
                                   class="w-full rounded-xl border border-slate-200/70 dark:border-white/10 bg-slate-50/80 dark:bg-white/5 px-4 py-3 text-slate-800 dark:text-slate-100 placeholder:text-slate-400 outline-none">
                            <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">Email tidak dapat diubah melalui halaman ini.</p>
                        </div>

                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Nomor HP</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone', $user->phone) }}"
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-gray-700 bg-white/90 dark:bg-gray-800/70 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-300"
                                   placeholder="08xxxxxxxxxx">
                            @error('phone')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="lg:col-span-2">
                            <label for="address" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Alamat Lengkap</label>
                            <textarea id="address" name="address" rows="4"
                                      class="w-full rounded-xl border border-slate-300/70 dark:border-gray-700 bg-white/90 dark:bg-gray-800/70 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-300"
                                      placeholder="Tulis alamat lengkap untuk pengiriman...">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>

            {{-- Card 2: Keamanan Akun (Ubah Password) --}}
            <div class="rounded-2xl border border-slate-200/70 bg-white/70 backdrop-blur-xl shadow-2xl shadow-indigo-500/5 dark:border-gray-700 dark:bg-gray-900/60 overflow-hidden">
                <div class="px-6 py-5 border-b border-slate-200/70 dark:border-gray-700">
                    <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Keamanan Akun</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-300">Ubah password Anda secara berkala untuk keamanan.</p>
                </div>

                <form id="passwordForm" method="POST" action="{{ route('user.profile.password') }}" class="p-6 sm:p-7 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                        <div>
                            <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Password Saat Ini</label>
                            <input id="current_password" name="current_password" type="password" autocomplete="current-password" required
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-gray-700 bg-white/90 dark:bg-gray-800/70 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-300"
                                   placeholder="••••••••">
                            @error('current_password')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Password Baru</label>
                            <input id="password" name="password" type="password" autocomplete="new-password" required
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-gray-700 bg-white/90 dark:bg-gray-800/70 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-300"
                                   placeholder="••••••••">
                            @error('password')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="lg:col-span-2">
                            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-slate-700 dark:text-slate-200">Konfirmasi Password Baru</label>
                            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                                   class="w-full rounded-xl border border-slate-300/70 dark:border-gray-700 bg-white/90 dark:bg-gray-800/70 px-4 py-3 text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-4 focus:ring-blue-500/20 focus:border-blue-500 outline-none transition-all duration-300"
                                   placeholder="••••••••">
                            @error('password_confirmation')
                                <p class="mt-2 text-xs text-red-600 dark:text-red-300">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-1 flex justify-end">
                        <button type="submit" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-800 hover:bg-slate-50 transition dark:border-white/10 dark:bg-white/5 dark:text-slate-100 dark:hover:bg-white/10">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Action Buttons (Bottom / Sticky-like) --}}
        <div class="mt-8 sm:mt-10">
            <div class="rounded-2xl border border-slate-200/70 bg-white/70 backdrop-blur-xl shadow-xl shadow-indigo-500/5 dark:border-gray-700 dark:bg-gray-900/60 px-4 py-4 sm:px-6 flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between">
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition dark:border-white/10 dark:bg-white/5 dark:text-slate-200 dark:hover:bg-white/10">
                    Kembali ke Katalog
                </a>
                <button type="submit" form="profileForm" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 via-indigo-600 to-cyan-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-500/30 hover:shadow-blue-500/45 hover:scale-[1.01] transition">
                    Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

