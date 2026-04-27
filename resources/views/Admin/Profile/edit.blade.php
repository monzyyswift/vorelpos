@extends('layouts.admin')
@section('title', 'Edit Profile')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    
    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Pengaturan Profil</h1>
        <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Kelola informasi akun dan password Anda.</p>
    </div>

    {{-- Profile Info Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 dark:bg-slate-900 dark:border-slate-700">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4">Informasi Profil</h2>
        
        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between bg-slate-50 dark:bg-slate-950 rounded-2xl p-4">
                <div class="flex items-center gap-4">
                    <div class="h-20 w-20 rounded-full overflow-hidden bg-slate-100 dark:bg-slate-800 flex items-center justify-center">
                        @if(auth()->user()->avatar)
                            <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Foto Profil" class="h-full w-full object-cover">
                        @else
                            <span class="text-slate-400 dark:text-slate-500">No Photo</span>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 dark:text-slate-100">Foto Profil</p>
                        <p class="text-sm text-slate-500 dark:text-slate-400">Unggah foto baru untuk personalisasi akun.</p>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Unggah Foto</label>
                    <input type="file" name="avatar" accept="image/*" class="w-full text-sm text-slate-900 dark:text-slate-100 file:border-0 file:bg-indigo-600 file:text-white file:px-4 file:py-2 rounded-xl border border-slate-300 dark:border-slate-600 bg-white dark:bg-slate-800">
                    @error('avatar')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" 
                           @class(["w-full px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all", 'border border-slate-300 dark:border-slate-600', 'border-red-500' => $errors->has('name')])>
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Email</label>
                    <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" 
                           @class(["w-full px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all", 'border border-slate-300 dark:border-slate-600', 'border-red-500' => $errors->has('email')])>
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium transition-all shadow-sm shadow-indigo-200 dark:shadow-indigo-900">
                    Simpan Perubahan
                </button>
                @if(session('success'))
                    <span class="text-sm text-emerald-600 font-medium">{{ session('success') }}</span>
                @endif
            </div>
        </form>
    </div>

    {{-- Change Password Form --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 dark:bg-slate-900 dark:border-slate-700">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-slate-100 mb-4">Ubah Password</h2>
        
        <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password Saat Ini</label>
                <input type="password" name="current_password" 
                       @class(["w-full px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all", 'border border-slate-300 dark:border-slate-600', 'border-red-500' => $errors->has('current_password')])>
                @error('current_password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Password Baru</label>
                    <input type="password" name="password" 
                           @class(["w-full px-4 py-2.5 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all", 'border border-slate-300 dark:border-slate-600', 'border-red-500' => $errors->has('password')])>
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1.5">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" 
                           class="w-full px-4 py-2.5 border border-slate-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-800 text-slate-900 dark:text-slate-100 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition-all">
                </div>
            </div>

            <div class="pt-4 flex items-center gap-3">
                <button type="submit" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-900 text-white rounded-xl font-medium transition-all shadow-sm dark:shadow-none">
                    Ubah Password
                </button>
            </div>
        </form>
    </div>
</div>
@endsection