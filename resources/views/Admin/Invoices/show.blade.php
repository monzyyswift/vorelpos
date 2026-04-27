@extends('layouts.admin')
@section('title', 'Invoice ' . $transaction->invoice)
@section('page-title', 'Detail Invoice')

@section('content')
<div class="px-4 sm:px-6 lg:px-8 py-8">
    
    {{-- Back & Print Button --}}
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('admin.invoices.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-600 hover:text-indigo-600 dark:text-slate-300 dark:hover:text-indigo-300">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Daftar
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 text-white rounded-lg hover:bg-slate-900 text-sm font-medium dark:bg-slate-700 dark:hover:bg-slate-600">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Invoice
        </button>
    </div>

    {{-- Receipt Container (Print Optimized) --}}
    <div id="receipt-area" class="bg-white rounded-xl shadow-lg border border-slate-200 overflow-hidden max-w-3xl mx-auto dark:bg-slate-900 dark:border-slate-700">
        
        {{-- Receipt Header --}}
        <div class="p-8 border-b border-slate-200 bg-slate-50 dark:border-slate-700 dark:bg-slate-950">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-100">vorelpos.</h1>
                    <p class="text-sm text-slate-500 mt-1 dark:text-slate-400">Jl. Teknologi No. 88, Digital City</p>
                    <p class="text-sm text-slate-500 dark:text-slate-400">WA: 0812-9999-8888</p>
                </div>
                <div class="text-right">
                    <h2 class="text-xl font-bold text-indigo-600 dark:text-indigo-300">INVOICE</h2>
                    <p class="text-sm font-mono text-slate-700 mt-1 dark:text-slate-200">{{ $transaction->invoice }}</p>
                    <p class="text-xs text-slate-500 mt-1 dark:text-slate-400">{{ $transaction->created_at->format('d M Y, H:i') }}</p>
                </div>
            </div>
        </div>

        {{-- Customer Info --}}
        <div class="p-8 grid grid-cols-2 gap-6 border-b border-slate-200 dark:border-slate-700">
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 dark:text-slate-500">Ditagihkan Kepada</p>
                <p class="font-bold text-slate-900 dark:text-slate-100">{{ $transaction->customer_name ?? 'Guest' }}</p>
                <p class="text-sm text-slate-600 dark:text-slate-300">{{ $transaction->customer_email }}</p>
                <p class="text-sm text-slate-600 dark:text-slate-300">{{ $transaction->customer_phone }}</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2 dark:text-slate-500">Info Pembayaran</p>
                <p class="text-sm font-medium text-slate-900 uppercase dark:text-slate-100">{{ $transaction->payment_method }}</p>
                <p class="text-sm text-slate-600 dark:text-slate-300">Kasir: {{ $transaction->cashier?->name ?? 'Guest' }}</p>
            </div>
        </div>

        {{-- Items Table --}}
        <div class="p-8">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-700">
                        <th class="text-left py-3 font-semibold text-slate-700 dark:text-slate-300">Item</th>
                        <th class="text-center py-3 font-semibold text-slate-700 dark:text-slate-300">Qty</th>
                        <th class="text-right py-3 font-semibold text-slate-700 dark:text-slate-300">Harga</th>
                        <th class="text-right py-3 font-semibold text-slate-700 dark:text-slate-300">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-700">
                    @foreach($transaction->items as $item)
                    <tr class="bg-white dark:bg-slate-950">
                        <td class="py-4 text-slate-900 dark:text-slate-100">{{ $item->product->name ?? 'Produk Dihapus' }}</td>
                        <td class="py-4 text-center text-slate-600 dark:text-slate-300">{{ $item->quantity }}</td>
                        <td class="py-4 text-right text-slate-600 dark:text-slate-300">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                        <td class="py-4 text-right font-medium text-slate-900 dark:text-slate-100">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totals --}}
        <div class="p-8 bg-slate-50 border-t border-slate-200 dark:bg-slate-950 dark:border-slate-700">
            <div class="flex justify-end">
                <div class="w-64 space-y-2">
                    <div class="flex justify-between text-sm text-slate-600 dark:text-slate-300">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-sm text-slate-600 dark:text-slate-300">
                        <span>Diskon</span>
                        <span>Rp 0</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold text-slate-900 dark:text-slate-100 pt-2 border-t border-slate-200 dark:border-slate-700">
                        <span>Total</span>
                        <span class="text-indigo-600 dark:text-indigo-300">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="p-6 text-center border-t border-slate-200 dark:border-slate-700">
            <p class="text-sm font-medium text-slate-900 dark:text-slate-100">Terima Kasih Telah Berbelanja!</p>
            <p class="text-xs text-slate-500 mt-1 dark:text-slate-400">Barang yang sudah dibeli tidak dapat dikembalikan.</p>
        </div>
    </div>
</div>

{{-- Print Styles --}}
<style>
@media print {
    body * { visibility: hidden; }
    #receipt-area, #receipt-area * { visibility: visible; }
    #receipt-area { position: absolute; left: 0; top: 0; width: 100%; margin: 0; padding: 20px; box-shadow: none; border: none; }
}
</style>
@endsection