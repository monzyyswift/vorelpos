@extends('layouts.admin')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
@php
    $roleFilter = $roleFilter ?? '';
    $search = $search ?? '';
@endphp
<div
    class="max-w-7xl mx-auto space-y-6"
    x-data="{
        modalOpen: false,
        loading: false,
        detail: null,
        error: null,
        async openDetail(id) {
            this.modalOpen = true;
            this.loading = true;
            this.detail = null;
            this.error = null;
            try {
                const res = await fetch('{{ url('/admin/users') }}/' + id, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error('Gagal memuat data');
                this.detail = await res.json();
            } catch (e) {
                this.error = 'Tidak dapat memuat detail user.';
            } finally {
                this.loading = false;
            }
        },
        closeModal() {
            this.modalOpen = false;
            this.detail = null;
            this.error = null;
        }
    }"
    x-on:keydown.escape.window="closeModal()"
>
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">Manajemen User</h1>
            <p class="text-slate-500 dark:text-slate-400 mt-1 text-sm">Kelola akun kasir dan pembeli — cari, filter, dan lihat detail.</p>
        </div>
    </div>

    {{-- Tab filter role + search --}}
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="inline-flex flex-wrap rounded-xl border border-slate-200 dark:border-slate-600 bg-slate-50 dark:bg-slate-800/80 p-1 gap-1">
            <a href="{{ route('admin.users.index', array_filter(['q' => $search])) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ $roleFilter === '' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-300 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200' }}">
                Semua
            </a>
            <a href="{{ route('admin.users.index', array_filter(['role' => 'kasir', 'q' => $search])) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ $roleFilter === 'kasir' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-300 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200' }}">
                Kasir
            </a>
            <a href="{{ route('admin.users.index', array_filter(['role' => 'pembeli', 'q' => $search])) }}"
               class="px-4 py-2 rounded-lg text-sm font-semibold transition {{ $roleFilter === 'pembeli' ? 'bg-white dark:bg-slate-700 text-indigo-600 dark:text-indigo-300 shadow-sm' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-slate-200' }}">
                Pembeli
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex w-full lg:w-auto gap-2">
            @if($roleFilter !== '')
                <input type="hidden" name="role" value="{{ $roleFilter }}">
            @endif
            <input type="search" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau HP…"
                   class="flex-1 lg:w-72 rounded-xl border border-slate-200 dark:border-slate-600 bg-white dark:bg-slate-800 px-4 py-2.5 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition">
            <button type="submit" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                Cari
            </button>
        </form>
    </div>

    {{-- Tabel --}}
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 dark:bg-slate-800/80 border-b border-slate-200 dark:border-slate-700">
                    <tr>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Nama</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Email</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Nomor HP</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Role</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200">Tanggal Bergabung</th>
                        <th class="px-6 py-4 font-semibold text-slate-700 dark:text-slate-200 text-center w-28">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($users as $user)
                        <tr class="bg-white hover:bg-slate-50 dark:bg-slate-950 dark:hover:bg-slate-800/80 transition-colors">
                            <td class="px-6 py-4 font-medium text-slate-900 dark:text-slate-100">{{ $user->name }}</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $user->email }}</td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $user->phone ?: '—' }}</td>
                            <td class="px-6 py-4">
                                @if($user->role === 'kasir')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-cyan-50 text-cyan-800 border border-cyan-100 dark:bg-cyan-900/30 dark:text-cyan-200 dark:border-cyan-800">Kasir</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-violet-50 text-violet-800 border border-violet-100 dark:bg-violet-900/30 dark:text-violet-200 dark:border-violet-800">Pembeli</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-slate-600 dark:text-slate-400 whitespace-nowrap">{{ $user->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-6 py-4 text-center">
                                <button type="button"
                                        x-on:click="openDetail({{ $user->id }})"
                                        class="inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-semibold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/30 hover:bg-indigo-100 dark:hover:bg-indigo-900/50 border border-indigo-100 dark:border-indigo-800 transition-colors"
                                        title="Detail">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center text-slate-500 dark:text-slate-400">
                                Tidak ada user yang cocok dengan filter ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-slate-200 dark:border-slate-700">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    {{-- Modal detail --}}
    <div x-show="modalOpen" x-cloak x-transition class="fixed inset-0 z-[200] flex items-center justify-center p-4">
        <div class="absolute inset-0 bg-slate-900/70 backdrop-blur-sm" x-on:click="closeModal()"></div>
        <div class="relative w-full max-w-lg max-h-[90vh] overflow-y-auto rounded-2xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shadow-2xl" x-on:click.stop>
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-slate-700">
                <h2 class="text-lg font-bold text-slate-900 dark:text-slate-100">Detail User</h2>
                <button type="button" x-on:click="closeModal()" class="p-2 rounded-lg text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="p-6 space-y-6">
                <template x-if="loading">
                    <div class="flex items-center justify-center py-12 text-slate-500 dark:text-slate-400 text-sm">Memuat…</div>
                </template>
                <template x-if="error && !loading">
                    <p class="text-red-600 dark:text-red-400 text-sm" x-text="error"></p>
                </template>
                <template x-if="detail && !loading">
                    <div class="space-y-5">
                        <div class="flex items-center gap-4">
                            <template x-if="detail.avatar_url">
                                <img :src="detail.avatar_url" alt="" class="w-16 h-16 rounded-2xl object-cover border border-slate-200 dark:border-slate-600">
                            </template>
                            <template x-if="!detail.avatar_url">
                                <div class="w-16 h-16 rounded-2xl bg-indigo-100 dark:bg-indigo-900/50 flex items-center justify-center text-xl font-bold text-indigo-700 dark:text-indigo-300" x-text="detail.name ? detail.name.charAt(0).toUpperCase() : '?'"></div>
                            </template>
                            <div>
                                <p class="font-bold text-slate-900 dark:text-slate-100 text-lg" x-text="detail.name"></p>
                                <span class="inline-flex mt-1 px-2.5 py-0.5 rounded-lg text-xs font-semibold"
                                      :class="detail.role === 'kasir' ? 'bg-cyan-100 text-cyan-800 dark:bg-cyan-900/40 dark:text-cyan-200' : 'bg-violet-100 text-violet-800 dark:bg-violet-900/40 dark:text-violet-200'"
                                      x-text="detail.role_label"></span>
                            </div>
                        </div>

                        <dl class="space-y-3 text-sm">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Email</dt>
                                <dd class="mt-0.5 text-slate-900 dark:text-slate-100" x-text="detail.email"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Nomor HP</dt>
                                <dd class="mt-0.5 text-slate-900 dark:text-slate-100" x-text="detail.phone || '—'"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Alamat lengkap</dt>
                                <dd class="mt-0.5 text-slate-700 dark:text-slate-300 whitespace-pre-wrap" x-text="detail.address || '—'"></dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Bergabung</dt>
                                <dd class="mt-0.5 text-slate-900 dark:text-slate-100" x-text="detail.created_at"></dd>
                            </div>
                        </dl>

                        <template x-if="detail.transactions_as_customer && detail.transactions_as_customer.length">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">Riwayat belanja (sebagai pembeli)</h3>
                                <ul class="rounded-xl border border-slate-200 dark:border-slate-700 divide-y divide-slate-100 dark:divide-slate-800 max-h-40 overflow-y-auto">
                                    <template x-for="row in detail.transactions_as_customer" :key="row.invoice">
                                        <li class="px-3 py-2 flex justify-between gap-2 text-xs">
                                            <span class="font-mono text-slate-700 dark:text-slate-300" x-text="row.invoice"></span>
                                            <span class="text-slate-500 dark:text-slate-400 shrink-0" x-text="row.date"></span>
                                            <span class="font-semibold text-slate-900 dark:text-slate-100" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(row.total)"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </template>

                        <template x-if="detail.transactions_as_cashier && detail.transactions_as_cashier.length">
                            <div>
                                <h3 class="text-xs font-bold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">Transaksi sebagai kasir</h3>
                                <ul class="rounded-xl border border-slate-200 dark:border-slate-700 divide-y divide-slate-100 dark:divide-slate-800 max-h-40 overflow-y-auto">
                                    <template x-for="row in detail.transactions_as_cashier" :key="row.invoice">
                                        <li class="px-3 py-2 flex justify-between gap-2 text-xs">
                                            <span class="font-mono text-slate-700 dark:text-slate-300" x-text="row.invoice"></span>
                                            <span class="text-slate-500 dark:text-slate-400 shrink-0" x-text="row.date"></span>
                                            <span class="font-semibold text-slate-900 dark:text-slate-100" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(row.total)"></span>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </template>

                        <template x-if="(!detail.transactions_as_customer || !detail.transactions_as_customer.length) && (!detail.transactions_as_cashier || !detail.transactions_as_cashier.length)">
                            <p class="text-xs text-slate-500 dark:text-slate-400">Belum ada riwayat transaksi tercatat.</p>
                        </template>
                    </div>
                </template>
            </div>
        </div>
    </div>
</div>
@endsection
