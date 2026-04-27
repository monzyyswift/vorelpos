@extends('layouts.admin')

@section('title', 'Detail Transaksi ' . $transaction->invoice)

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('admin.transactions.index') }}" class="text-sm text-indigo-600 hover:text-indigo-900 dark:text-indigo-300 dark:hover:text-indigo-100">
            &larr; Kembali ke Riwayat
        </a>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg dark:bg-slate-900 dark:ring-1 dark:ring-white/10">
        <div class="px-4 py-5 sm:px-6">
            <h3 class="text-lg leading-6 font-medium text-slate-900 dark:text-slate-100">
                Detail Transaksi: {{ $transaction->invoice }}
            </h3>
            <p class="mt-1 max-w-2xl text-sm text-slate-500 dark:text-slate-400">
                Dibuat pada {{ $transaction->created_at->format('d M Y, H:i') }}
            </p>
        </div>
        <div class="border-t border-slate-200 px-4 py-5 sm:px-6 dark:border-slate-700">
            <dl class="grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2">
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Status</dt>
                    <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100">
                        <span class="inline-flex rounded-full bg-green-100 px-2 text-xs font-semibold leading-5 text-green-800 dark:bg-emerald-900/60 dark:text-emerald-200">
                            {{ $transaction->status }}
                        </span>
                    </dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Metode Pembayaran</dt>
                    <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100 uppercase">{{ $transaction->payment_method }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Total Bayar</dt>
                    <dd class="mt-1 text-2xl font-bold text-indigo-600 dark:text-indigo-300">Rp {{ number_format($transaction->total, 0, ',', '.') }}</dd>
                </div>
                <div class="sm:col-span-1">
                    <dt class="text-sm font-medium text-slate-500 dark:text-slate-400">Pelanggan</dt>
                    <dd class="mt-1 text-sm text-slate-900 dark:text-slate-100">
                        {{ $transaction->customer_name ?? 'Guest' }}
                        <br>
                        <span class="text-slate-500 dark:text-slate-400">{{ $transaction->customer_email }}</span>
                    </dd>
                </div>
            </dl>
        </div>
        
        {{-- Items Table --}}
        <div class="border-t border-slate-200 px-4 py-5 sm:px-6 dark:border-slate-700">
            <h4 class="text-sm font-medium text-slate-900 dark:text-slate-100 mb-4">Item yang Dibeli</h4>
            <table class="min-w-full divide-y divide-slate-300 dark:divide-slate-700">
                <thead>
                    <tr>
                        <th class="text-left py-2 text-sm font-medium text-slate-500 dark:text-slate-400">Produk</th>
                        <th class="text-right py-2 text-sm font-medium text-slate-500 dark:text-slate-400">Harga</th>
                        <th class="text-right py-2 text-sm font-medium text-slate-500 dark:text-slate-400">Qty</th>
                        <th class="text-right py-2 text-sm font-medium text-slate-500 dark:text-slate-400">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 dark:divide-slate-700">
                    @foreach($transaction->items as $item)
                    <tr class="bg-white dark:bg-slate-950">
                        <td class="py-2 text-sm text-slate-900 dark:text-slate-100">{{ $item->product->name }}</td>
                        <td class="py-2 text-sm text-slate-500 dark:text-slate-300 text-right">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="py-2 text-sm text-slate-500 dark:text-slate-300 text-right">{{ $item->quantity }}</td>
                        <td class="py-2 text-sm font-medium text-slate-900 dark:text-slate-100 text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection