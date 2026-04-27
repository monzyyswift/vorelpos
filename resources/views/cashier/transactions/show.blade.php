@extends('layouts.kasir')
@section('title', 'Detail Transaksi')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <a href="{{ route('kasir.transactions.index') }}" class="inline-flex items-center text-sm text-gray-500 hover:text-gray-900 cursor-pointer">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <button onclick="window.print()" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition-colors shadow-lg shadow-indigo-200 print:hidden">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            Cetak Struk
        </button>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 print:block">
        
        {{-- Left: Transaction Details --}}
        <div class="lg:col-span-2 print:hidden">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
                <div class="bg-gray-50 px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $transaction->invoice }}</h2>
                        <p class="text-sm text-gray-500">{{ $transaction->created_at->format('d F Y, H:i') }}</p>
                    </div>
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-bold">LUNAS</span>
                </div>

                <div class="p-6">
                    <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4">Item Dibeli</h3>
                    <div class="space-y-4">
                        @foreach($transaction->items as $item)
                        <div class="flex justify-between items-center pb-4 border-b border-gray-100 last:border-0">
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                                    @if($item->product && $item->product->image)
                                        <img src="{{ asset('storage/'.$item->product->image) }}" class="w-full h-full object-cover">
                                    @else
                                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900">{{ $item->product->name ?? 'Produk Dihapus' }}</p>
                                    <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <span class="font-bold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
                    <div class="space-y-2">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Metode Pembayaran</span>
                            <span class="font-medium text-gray-900 capitalize">{{ $transaction->payment_method }}</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600">Subtotal</span>
                            <span class="font-medium text-gray-900">Rp {{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-lg font-bold pt-2 border-t border-gray-200">
                            <span class="text-gray-900">Total</span>
                            <span class="text-indigo-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: Receipt Preview (Thermal Printer Optimized) --}}
        <div class="print:block print:w-full">
            <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 print:shadow-none print:border-0 print:p-0">
                <div class="flex items-center justify-between mb-4 print:hidden">
                    <h3 class="font-bold text-gray-900">Preview Struk</h3>
                    <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Thermal 58mm</span>
                </div>

                {{-- RECEIPT CONTENT --}}
                <div id="receipt-content" class="receipt-box font-mono text-xs leading-relaxed print:w-full print:max-w-xs print:mx-auto">
                    
                    {{-- Header --}}
                    <div class="text-center mb-4 pb-3 border-b-2 border-dashed border-gray-300">
                        <div class="flex items-center justify-center gap-2 mb-1">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                            <h2 class="text-lg font-bold tracking-tight text-gray-900">Vorel POS</h2>
                        </div>
                        <p class="text-gray-600 text-[10px]">Jl. Kacapiring No. 135 122, Kota Bandung, Jawa Barat</p>
                        <p class="text-gray-600 text-[10px]">WA: 0838-4438-3514</p>
                    </div>

                    {{-- Transaction Info --}}
                    <div class="mb-4 pb-3 border-b-2 border-dashed border-gray-300 space-y-1">
                        <div class="flex justify-between">
                            <span class="text-gray-500">No. Invoice</span>
                            <span class="font-bold text-gray-900">{{ $transaction->invoice }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Tanggal</span>
                            <span class="font-bold text-gray-900">{{ $transaction->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Kasir</span>
                            <span class="font-bold text-gray-900">{{ $transaction->cashier?->name ?? 'Guest' }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Metode</span>
                            <span class="font-bold text-gray-900 uppercase">{{ $transaction->payment_method }}</span>
                        </div>
                    </div>

                    {{-- Items --}}
                    <div class="mb-4 pb-3 border-b-2 border-dashed border-gray-300">
                        <div class="grid grid-cols-12 gap-1 text-[10px] font-bold text-gray-500 mb-2 border-b border-gray-200 pb-1">
                            <div class="col-span-6">ITEM</div>
                            <div class="col-span-2 text-center">QTY</div>
                            <div class="col-span-4 text-right">TOTAL</div>
                        </div>
                        @foreach($transaction->items as $item)
                        <div class="grid grid-cols-12 gap-1 mb-2">
                            <div class="col-span-6 text-gray-900 truncate text-[11px]">{{ Str::limit($item->product->name ?? '-', 20) }}</div>
                            <div class="col-span-2 text-center text-gray-900">{{ $item->quantity }}</div>
                            <div class="col-span-4 text-right text-gray-900 font-semibold">{{ number_format($item->subtotal, 0, ',', '.') }}</div>
                        </div>
                        @endforeach
                    </div>

                    {{-- Totals --}}
                    <div class="space-y-1 mb-6 pb-4 border-b-2 border-dashed border-gray-300">
                        <div class="flex justify-between text-gray-600 text-[11px]">
                            <span>Subtotal</span>
                            <span>{{ number_format($transaction->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600 text-[11px]">
                            <span>Diskon</span>
                            <span>0</span>
                        </div>
                        <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t-2 border-dashed border-gray-300">
                            <span>TOTAL</span>
                            <span>Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    {{-- Payment Info --}}
                    <div class="mb-6 pb-4 border-b-2 border-dashed border-gray-300">
                        <div class="flex justify-between text-[11px] mb-1">
                            <span class="text-gray-600">Pembayaran</span>
                            <span class="font-bold">{{ ucfirst($transaction->payment_method) }}</span>
                        </div>
                        @if($transaction->payment_method === 'cash' && $transaction->amount_paid)
                        <div class="flex justify-between text-[11px] mb-1">
                            <span class="text-gray-600">Uang Diterima</span>
                            <span class="font-bold">Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-[11px]">
                            <span class="text-gray-600">Kembalian</span>
                            <span class="font-bold">Rp {{ number_format($transaction->change ?? 0, 0, ',', '.') }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- QR Code --}}
                    <div class="text-center mb-4">
                        <div class="inline-block bg-white p-2 rounded border border-gray-200">
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=VERIFY:{{ $transaction->invoice }}:{{ $transaction->total }}" 
                                 alt="QR Verification" class="w-24 h-24">
                        </div>
                        <p class="text-[9px] text-gray-500 mt-2">Scan untuk verifikasi struk</p>
                    </div>

                    {{-- Footer --}}
                    <div class="text-center border-t-2 border-dashed border-gray-300 pt-4">
                        <p class="font-bold text-gray-900 text-sm">Terima Kasih!</p>
                        <p class="text-[10px] text-gray-500 mt-1">Barang yang dibeli tidak dapat ditukar/dikembalikan</p>
                        <p class="text-[9px] text-gray-400 mt-3">Powered by vorelpos</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Print Styles --}}
@push('styles')
<style>
    @media print {
        @page {
            size: auto;
            margin: 0mm;
        }
        
        body * {
            visibility: hidden;
        }
        
        #receipt-content, #receipt-content * {
            visibility: visible;
        }
        
        #receipt-content {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: 80mm;
            margin: 0 auto;
            padding: 10mm;
        }
        
        .print\\:hidden {
            display: none !important;
        }
        
        .print\\:block {
            display: block !important;
        }
    }
    
    .receipt-box {
        font-family: 'Courier New', monospace;
    }
</style>
@endpush
@endsection