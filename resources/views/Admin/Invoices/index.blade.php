@extends('layouts.admin')
@section('title', 'Daftar Invoice')
@section('page-title', 'Daftar Invoice')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Header & Search --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">🧾 Daftar Invoice</h1>
            <p class="text-sm text-slate-500 dark:text-slate-300 mt-1">Semua bukti transaksi & tagihan pelanggan</p>
        </div>
        <form method="GET" class="flex items-center gap-2">
            <label for="search" class="sr-only">Cari invoice</label>
            <div class="relative w-64">
                <input id="search" type="text" name="search" value="{{ $search }}" placeholder="Cari invoice / nama / email..." 
                   class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 pr-12 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500 outline-none dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500">
                <button type="submit" class="absolute inset-y-0 right-0 mr-2 flex items-center justify-center rounded-full bg-indigo-600 p-2 text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500" aria-label="Cari invoice">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                        <path d="M10 2a8 8 0 105.293 14.293l4.707 4.707 1.414-1.414-4.707-4.707A8 8 0 0010 2zm0 2a6 6 0 110 12 6 6 0 010-12z"/>
                    </svg>
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden dark:bg-slate-900 dark:border-slate-700">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-slate-500 font-semibold dark:bg-slate-950 dark:text-slate-400">
                    <tr>
                        <th class="px-6 py-3">No. Invoice</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Metode</th>
                        <th class="px-6 py-3">Total</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @forelse($invoices as $inv)
                    <tr class="bg-white hover:bg-slate-50 transition-colors dark:bg-slate-950 dark:hover:bg-slate-900">
                        <td class="px-6 py-4 font-mono font-medium text-slate-900 dark:text-slate-100">{{ $inv->invoice }}</td>
                        <td class="px-6 py-4">
                            <p class="font-medium text-slate-900 dark:text-slate-100">{{ $inv->customer_name ?? 'Guest' }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">{{ $inv->customer_email }}</p>
                        </td>
                        <td class="px-6 py-4 text-slate-600 dark:text-slate-300">{{ $inv->created_at->format('d M Y, H:i') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $inv->payment_method === 'qris' ? 'bg-purple-100 text-purple-700 dark:bg-purple-900/40 dark:text-purple-200' : 'bg-green-100 text-green-700 dark:bg-emerald-900/40 dark:text-emerald-200' }}">
                                {{ strtoupper($inv->payment_method) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-900 dark:text-slate-100">Rp {{ number_format($inv->total, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 bg-emerald-100 text-emerald-700 rounded-full text-xs font-semibold uppercase dark:bg-emerald-900/40 dark:text-emerald-200">{{ $inv->status }}</span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.invoices.show', $inv->invoice) }}" class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-indigo-50 text-indigo-700 transition hover:bg-indigo-100 dark:bg-indigo-500/10 dark:text-indigo-200 dark:hover:bg-indigo-500/20" aria-label="Lihat detail invoice {{ $inv->invoice }}">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5">
                                    <path d="M12 3C7.771 3 4.5 6.271 4.5 10.5S7.771 18 12 18s7.5-3.271 7.5-7.5S16.229 3 12 3zm0 2a5.5 5.5 0 11-.001 11.001A5.5 5.5 0 0112 5zm.75 2.25h-1.5v3.75l3.25 1.95.75-1.23-2.5-1.5V7.25z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                            Tidak ada invoice ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($invoices->hasPages())
        <div class="px-6 py-4 border-t border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-950">
            {{ $invoices->links() }}
        </div>
        @endif
    </div>
</div>
@endsection