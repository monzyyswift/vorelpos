@extends('layouts.kasir')
@section('title', 'Edit Profil')

@php
    $u = $user;
    $hasAvatar = $u->avatar && \Illuminate\Support\Facades\Storage::disk('public')->exists($u->avatar);
    $avatarUrl = $hasAvatar ? asset('storage/' . $u->avatar) : null;
@endphp

@section('content')
<div class="min-h-screen bg-gray-50 py-8 transition-colors duration-300 dark:bg-[#0f172a]">
    <div class="mx-auto flex w-full max-w-2xl flex-col items-center px-4 sm:px-6 lg:px-8">

        <div class="mb-8 w-full">
            <a href="{{ route('kasir.dashboard') }}" class="mb-4 inline-flex items-center text-sm text-gray-500 transition-colors hover:text-gray-900 dark:text-slate-400 dark:hover:text-white">
                <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Kembali ke Dashboard
            </a>
            <h1 class="text-center text-3xl font-bold text-gray-900 dark:text-white">Profil Saya</h1>
            <p class="mt-2 text-center text-gray-500 dark:text-slate-400">Kelola informasi akun dan keamanan Anda</p>
        </div>

        @if(session('success'))
            <div class="mb-6 flex w-full items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 dark:border-green-800 dark:bg-green-900/30">
                <svg class="h-5 w-5 flex-shrink-0 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium text-green-800 dark:text-green-300">{{ session('success') }}</span>
            </div>
        @endif

        <div class="flex w-full flex-col items-center space-y-8">

            {{-- Foto profil + ringkasan (centered) --}}
            <div class="flex flex-col items-center text-center">
                <div class="relative mb-4 inline-block">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}?v={{ $u->updated_at?->timestamp ?? time() }}" alt="{{ $u->name }}" class="h-32 w-32 rounded-full border-4 border-indigo-100 object-cover shadow-xl ring-4 ring-indigo-500/10 dark:border-indigo-900 dark:ring-indigo-400/20">
                    @else
                        <div class="flex h-32 w-32 items-center justify-center rounded-full border-4 border-indigo-100 bg-gradient-to-br from-indigo-500 to-purple-600 text-4xl font-bold text-white shadow-xl ring-4 ring-indigo-500/10 dark:border-indigo-900 dark:ring-indigo-400/20">
                            {{ \Illuminate\Support\Str::substr($u->name, 0, 1) }}
                        </div>
                    @endif
                    <label class="absolute bottom-0 right-0 cursor-pointer rounded-full bg-indigo-600 p-3 text-white shadow-lg transition-colors hover:bg-indigo-700 hover:scale-110" title="Upload Foto Profil">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <input type="file" id="avatar-upload" accept="image/*" class="hidden" onchange="uploadAvatar(this)">
                    </label>
                </div>
                <h3 class="text-lg font-bold text-gray-900 dark:text-white">{{ $u->name }}</h3>
                <p class="mt-1 max-w-md break-all text-sm text-gray-500 dark:text-slate-400">{{ $u->email }}</p>
                <span class="mt-3 inline-flex items-center rounded-full bg-indigo-100 px-3 py-1.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300">
                    Role: Kasir
                </span>
            </div>

            @php
                $cardBase = 'w-full overflow-hidden rounded-2xl border border-slate-200/90 bg-white shadow-xl shadow-slate-900/10 transition-colors dark:border-slate-700/90 dark:bg-[#0f172a] dark:shadow-black/40';
            @endphp

            {{-- Informasi Pribadi --}}
            <div class="{{ $cardBase }}">
                <div class="flex items-center gap-3 border-b border-slate-100 bg-gradient-to-r from-indigo-50 to-purple-50 px-6 py-4 dark:border-slate-700 dark:from-slate-900 dark:to-slate-800">
                    <div class="rounded-lg bg-indigo-100 p-2.5 dark:bg-indigo-900/50">
                        <svg class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Informasi Pribadi</h2>
                </div>

                <form method="POST" action="{{ route('kasir.profile.update') }}" enctype="multipart/form-data" class="space-y-5 p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $u->name) }}" required
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:placeholder-slate-500 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
                        @error('name') <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Email</label>
                        <input type="email" name="email" value="{{ old('email', $u->email) }}" required
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:placeholder-slate-500 dark:focus:border-indigo-400 dark:focus:ring-indigo-400">
                        @error('email') <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Nomor Telepon</label>
                            <input type="tel" name="phone" value="{{ old('phone', $u->phone ?? '') }}"
                                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:placeholder-slate-500 dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                   placeholder="+62 ...">
                            @error('phone') <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Alamat</label>
                            <input type="text" name="address" value="{{ old('address', $u->address ?? '') }}"
                                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all placeholder-gray-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:placeholder-slate-500 dark:focus:border-indigo-400 dark:focus:ring-indigo-400"
                                   placeholder="Jl. ...">
                            @error('address') <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-6 dark:border-slate-700">
                        <button type="submit" class="inline-flex transform items-center rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 font-semibold text-white shadow-lg shadow-indigo-200 transition-all hover:-translate-y-0.5 hover:from-indigo-700 hover:to-purple-700 dark:shadow-indigo-900/50">
                            <svg class="mr-2 inline h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            {{-- Ubah Password --}}
            <div class="{{ $cardBase }}">
                <div class="flex items-center gap-3 border-b border-slate-100 bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 dark:border-slate-700 dark:from-slate-900 dark:to-slate-800">
                    <div class="rounded-lg bg-purple-100 p-2.5 dark:bg-purple-900/50">
                        <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">Ubah Password</h2>
                </div>

                <form method="POST" action="{{ route('kasir.profile.update-password') }}" class="space-y-5 p-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Password Saat Ini</label>
                        <input type="password" name="current_password" required
                               class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all focus:border-purple-500 focus:ring-2 focus:ring-purple-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:focus:border-purple-400 dark:focus:ring-purple-400">
                        @error('current_password') <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div>
                            <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Password Baru</label>
                            <input type="password" name="password" required
                                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all focus:border-purple-500 focus:ring-2 focus:ring-purple-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:focus:border-purple-400 dark:focus:ring-purple-400"
                                   placeholder="Min. 8 karakter">
                            @error('password') <p class="mt-1.5 text-xs text-red-500 dark:text-red-400">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-2.5 block text-sm font-semibold text-gray-700 dark:text-slate-300">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full rounded-xl border border-gray-300 bg-white px-4 py-3 text-gray-900 transition-all focus:border-purple-500 focus:ring-2 focus:ring-purple-500 dark:border-slate-600 dark:bg-slate-800/80 dark:text-white dark:focus:border-purple-400 dark:focus:ring-purple-400"
                                   placeholder="Ulang password baru">
                        </div>
                    </div>

                    <div class="flex justify-end border-t border-slate-100 pt-6 dark:border-slate-700">
                        <button type="submit" class="inline-flex transform items-center rounded-xl bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-3 font-semibold text-white shadow-lg shadow-purple-200 transition-all hover:-translate-y-0.5 hover:from-purple-700 hover:to-pink-700 dark:shadow-purple-900/50">
                            <svg class="mr-2 inline h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Ubah Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function uploadAvatar(input) {
    if (!input.files || !input.files[0]) return;

    const file = input.files[0];

    if (file.size > 2 * 1024 * 1024) {
        showErrorMessage('Ukuran file terlalu besar. Maksimal 2MB.');
        input.value = '';
        return;
    }

    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
    if (!validTypes.includes(file.type)) {
        showErrorMessage('Format file harus berupa JPEG, PNG, JPG, atau GIF.');
        input.value = '';
        return;
    }

    const formData = new FormData();
    formData.append('avatar', file);
    formData.append('name', document.querySelector('input[name="name"]').value);
    formData.append('email', document.querySelector('input[name="email"]').value);
    formData.append('phone', document.querySelector('input[name="phone"]').value);
    formData.append('address', document.querySelector('input[name="address"]').value);
    formData.append('_method', 'PUT');

    showLoadingMessage('Mengupload foto...');

    fetch('{{ route("kasir.profile.update") }}', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'text/html,application/json',
        },
        body: formData
    })
    .then(function (response) {
        if (response.ok) {
            showLoadingMessage('Foto berhasil diupload. Memuat ulang...');
            setTimeout(function () { window.location.reload(); }, 600);
        } else {
            response.text().then(function (text) {
                console.error('Upload error response:', text);
                showErrorMessage('Gagal mengupload foto. Silakan coba lagi.');
            });
        }
    })
    .catch(function (error) {
        console.error('Upload error:', error);
        showErrorMessage('Terjadi kesalahan: ' + error.message);
    });

    input.value = '';
}

function showLoadingMessage(msg) {
    const existing = document.getElementById('upload-message');
    if (existing) existing.remove();

    const message = document.createElement('div');
    message.id = 'upload-message';
    message.className = 'fixed top-4 right-4 z-50 rounded-lg border border-blue-200 bg-blue-50 p-4 font-medium text-blue-800 shadow-lg dark:border-blue-800 dark:bg-blue-900/30 dark:text-blue-300';
    message.textContent = msg;
    document.body.appendChild(message);
}

function showErrorMessage(msg) {
    const existing = document.getElementById('upload-message');
    if (existing) existing.remove();

    const message = document.createElement('div');
    message.id = 'upload-message';
    message.className = 'fixed top-4 right-4 z-50 rounded-lg border border-red-200 bg-red-50 p-4 font-medium text-red-800 shadow-lg dark:border-red-800 dark:bg-red-900/30 dark:text-red-300';
    message.textContent = msg;
    document.body.appendChild(message);

    setTimeout(function () { message.remove(); }, 4000);
}
</script>
@endsection
