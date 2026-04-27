@extends('layouts.checkout-layout')
@section('title', 'Keranjang Belanja')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-blue-50 via-slate-50 to-slate-50 py-12 px-4">
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="mb-12">
            <a href="{{ url('/catalog') }}" class="inline-flex items-center gap-2 text-indigo-500 hover:text-indigo-700 transition-colors duration-200 font-medium mb-6">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Kembali ke Katalog
            </a>
            <div class="space-y-2">
                <h1 class="text-5xl font-bold tracking-tight text-slate-950">Keranjang Belanja</h1>
                <p class="text-lg text-slate-600">Review produk Anda sebelum melanjutkan ke checkout.</p>
            </div>
        </div>

        @if(empty($cart))
            <div class="relative overflow-hidden rounded-[32px] border border-slate-200/80 bg-white p-10 shadow-xl shadow-indigo-500/5 dark:border-slate-700 dark:bg-slate-800/80 sm:p-16">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-gradient-to-br from-indigo-200/40 to-blue-200/30 blur-2xl dark:from-indigo-900/40 dark:to-blue-900/30"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-12 h-48 w-48 rounded-full bg-gradient-to-tr from-cyan-200/30 to-transparent blur-2xl dark:from-cyan-900/20"></div>
                <div class="relative mx-auto max-w-lg text-center">
                    <div class="mx-auto mb-8 flex h-28 w-28 items-center justify-center rounded-3xl bg-gradient-to-br from-indigo-100 to-blue-100 ring-4 ring-indigo-500/10 dark:from-indigo-950/80 dark:to-blue-950/60 dark:ring-indigo-400/20">
                        <svg class="h-14 w-14 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13l-2 9m13-9l-2 9m-7-9v9"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-indigo-600 dark:text-indigo-400">Keranjang</p>
                    <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900 dark:text-slate-50 sm:text-4xl">Wah, keranjangmu masih kosong nih...🙏</h2>
                    <p class="mt-4 text-base leading-relaxed text-slate-600 dark:text-slate-400">Yuk jelajahi katalog dan pilih produk favoritmu. Barang yang kamu tambahkan bakal muncul di sini.</p>
                    <a href="{{ url('/catalog') }}" class="mt-10 inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 px-8 py-4 text-sm font-bold text-white shadow-lg shadow-indigo-500/30 transition hover:from-indigo-700 hover:to-blue-700 hover:shadow-xl active:scale-[0.98] dark:shadow-indigo-900/40">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Mulai Belanja
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Items Header -->
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-3xl font-bold text-slate-950">Item Keranjang</h2>
                            <p class="mt-2 text-lg text-slate-600">Anda memiliki <span class="font-bold text-blue-600">{{ count($cart) }} produk</span> dalam keranjang</p>
                        </div>
                    </div>

                    <!-- Cart Items List -->
                    <div class="space-y-4" id="cart-items-container">
                        @foreach($cart as $item)
                        <div class="group rounded-3xl border-2 border-blue-100 bg-white p-6 shadow-sm hover:shadow-lg hover:border-blue-300 transition-all duration-300" data-product-id="{{ $item['id'] }}">
                            <div class="flex items-start gap-6">
                                {{-- Product Image --}}
                                <a href="{{ route('product.show', [$item['id'], 'back' => 'cart']) }}" class="flex-shrink-0">
                                    <div class="relative overflow-hidden rounded-3xl w-28 h-28">
                                        <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : 'https://via.placeholder.com/112x112?text=Produk' }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                                        <div class="absolute inset-0 bg-blue-600/0 group-hover:bg-blue-600/10 transition-colors duration-300"></div>
                                    </div>
                                </a>

                                {{-- Product Details --}}
                                <div class="flex-1 min-w-0">
                                    <a href="{{ route('product.show', [$item['id'], 'back' => 'cart']) }}" class="inline-block font-bold text-lg text-slate-950 hover:text-blue-600 transition-colors mb-2 line-clamp-2">
                                        {{ $item['name'] }}
                                    </a>
                                    <p class="text-sm text-slate-600 mb-4">Harga Satuan: <span class="font-bold text-slate-950">Rp {{ number_format($item['price'], 0, ',', '.') }}</span></p>
                                    
                                    {{-- Stock Badge --}}
                                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-blue-50 border border-blue-200 mb-4">
                                        <div class="w-2 h-2 rounded-full {{ $item['stock'] > 0 ? 'bg-green-500' : 'bg-red-500' }}"></div>
                                        <span class="text-xs font-semibold text-blue-700">Stok: {{ $item['stock'] }} tersedia</span>
                                    </div>
                                    
                                    {{-- Quantity Control --}}
                                    <div class="flex items-center gap-4 qty-control">
                                        <span class="text-sm font-semibold text-slate-700">Jumlah:</span>
                                        <div class="inline-flex items-center border-2 border-blue-200 rounded-xl bg-blue-50 overflow-hidden">
                                            <button onclick="updateQuantity({{ $item['id'] }}, Math.max(1, this.closest('.qty-control').querySelector('input').value - 1))" 
                                                class="px-4 py-2 text-blue-600 hover:bg-blue-100 transition font-bold text-lg">−</button>
                                            <input type="number" value="{{ $item['qty'] }}" min="1" max="{{ $item['stock'] }}" 
                                                class="qty-input w-16 text-center outline-none text-slate-950 font-bold bg-transparent text-lg"
                                                data-product-id="{{ $item['id'] }}"
                                                onchange="updateQuantity({{ $item['id'] }}, Math.max(1, Math.min(this.value, {{ $item['stock'] }})))">
                                            <button onclick="updateQuantity({{ $item['id'] }}, Math.min({{ $item['stock'] }}, parseInt(this.closest('.qty-control').querySelector('input').value) + 1))" 
                                                class="px-4 py-2 text-blue-600 hover:bg-blue-100 transition font-bold text-lg">+</button>
                                        </div>
                                    </div>
                                </div>
                                
                                {{-- Price & Actions --}}
                                <div class="flex flex-col items-end gap-4">
                                    <div class="text-right">
                                        <p class="text-xs text-slate-600 mb-1">Subtotal</p>
                                        <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                                    </div>
                                    <button type="button" onclick="removeItem(event, {{ $item['id'] }})" 
                                        class="px-4 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 dark:hover:bg-red-950/30 rounded-xl transition border border-red-200 hover:border-red-400 flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary Sidebar -->
                <div class="lg:col-span-1">
                    <div class="sticky top-24 rounded-3xl border-2 border-blue-200 bg-gradient-to-br from-blue-50 to-cyan-50 p-8 shadow-lg overflow-hidden">
                        {{-- Background decoration --}}
                        <div class="absolute top-0 right-0 w-40 h-40 bg-blue-200 rounded-full -mr-20 -mt-20 opacity-20"></div>
                        <div class="absolute bottom-0 left-0 w-32 h-32 bg-cyan-200 rounded-full -ml-16 -mb-16 opacity-20"></div>

                        <div class="relative z-10">
                            <h3 class="text-2xl font-bold text-slate-950 mb-6 flex items-center gap-2">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Ringkasan Pesanan
                            </h3>

                            {{-- Summary Box --}}
                            <div class="rounded-2xl bg-white/80 backdrop-blur p-6 mb-6 border border-white/60 space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-slate-600">Subtotal</span>
                                    <span id="subtotal" class="font-bold text-slate-900">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                                <div class="h-px bg-gradient-to-r from-transparent via-blue-200 to-transparent"></div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-slate-600">Diskon</span>
                                    <span id="discount" class="font-bold text-slate-900">Rp 0</span>
                                </div>
                                <div class="h-px bg-gradient-to-r from-transparent via-blue-200 to-transparent"></div>
                                <div class="flex items-center justify-between pt-2">
                                    <span class="text-base font-bold text-slate-950">Total Bayar</span>
                                    <span id="total-price" class="text-2xl font-bold text-blue-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                                </div>
                            </div>

                            {{-- CTA Buttons --}}
                            <a href="{{ route('checkout.index') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-4 text-sm font-bold text-white shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 mb-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                Lanjut ke Checkout
                            </a>

                            <button type="button" onclick="clearCart(event)" class="w-full px-4 py-3 text-sm font-semibold text-slate-700 hover:text-slate-900 bg-white/50 hover:bg-white/80 dark:bg-slate-800/50 dark:text-slate-200 dark:hover:bg-slate-800 rounded-xl transition border border-slate-300/50 hover:border-slate-400 dark:border-slate-600">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Kosongkan Keranjang
                            </button>

                            {{-- Trust Badge --}}
                            <div class="mt-6 pt-6 border-t border-white/60 text-center space-y-2">
                                <div class="flex justify-center gap-1">
                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                </div>
                                <p class="text-xs text-slate-600 font-medium">Belanja Aman & Terpercaya</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<script>
function cartSwalTheme() {
    var dark = document.documentElement.classList.contains('dark');
    return {
        colorScheme: dark ? 'dark' : 'light',
        background: dark ? '#0f172a' : '#ffffff',
        color: dark ? '#f1f5f9' : '#0f172a',
    };
}

function updateQuantity(productId, quantity) {
    quantity = Math.max(1, parseInt(quantity) || 1);
    
    fetch(`/cart/update/${productId}`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ qty: quantity })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.querySelector(`input[data-product-id="${productId}"]`).value = quantity;
            calculateTotals(data.total);
            updateCartBadge(data.count);
            showNotification('Jumlah produk berhasil diperbarui');
        }
    })
    .catch(error => console.error('Error:', error));
}

function performRemoveItem(productId) {
    fetch(`/cart/remove/${productId}`, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const itemElement = document.querySelector(`[data-product-id="${productId}"]`);
            if (!itemElement) return;
            itemElement.classList.add('opacity-0', 'scale-95');
            setTimeout(() => {
                itemElement.remove();
                updateCartBadge(data.count);
                if (document.querySelectorAll('[data-product-id]').length === 0) {
                    location.reload();
                } else {
                    calculateTotals(data.total);
                }
            }, 300);
            showNotification('Produk berhasil dihapus dari keranjang');
        }
    })
    .catch(error => console.error('Error:', error));
}

async function removeItem(evt, productId) {
    if (evt) {
        evt.preventDefault();
        evt.stopPropagation();
    }
    if (typeof Swal === 'undefined') {
        if (confirm('Hapus barang ini dari keranjang?')) {
            performRemoveItem(productId);
        }
        return;
    }
    var t = cartSwalTheme();
    var result = await Swal.fire(Object.assign({
        icon: 'warning',
        title: 'Hapus barang ini dari keranjang?',
        showCancelButton: true,
        confirmButtonText: 'Ya, Hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
        focusCancel: true,
    }, t));
    if (result.isConfirmed) {
        performRemoveItem(productId);
    }
}

function performClearCart() {
    fetch('/cart/clear', {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}

async function clearCart(evt) {
    if (evt) {
        evt.preventDefault();
        evt.stopPropagation();
    }
    if (typeof Swal === 'undefined') {
        if (confirm('Serius mau kosongin semua keranjang?')) {
            performClearCart();
        }
        return;
    }
    var t = cartSwalTheme();
    var result = await Swal.fire(Object.assign({
        icon: 'error',
        title: 'Serius mau kosongin semua keranjang?',
        iconColor: '#ef4444',
        html: '<p class="text-sm opacity-90 mt-2">Tindakan ini tidak bisa dibatalkan lho!</p>',
        showCancelButton: true,
        confirmButtonText: 'Ya, Kosongkan',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        reverseButtons: true,
        focusCancel: true,
        showClass: {
            popup: 'vorel-swal-shake-popup',
        },
    }, t));
    if (result.isConfirmed) {
        performClearCart();
    }
}

function calculateTotals(total) {
    const formattedTotal = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    }).format(total);
    
    document.getElementById('subtotal').textContent = formattedTotal;
    document.getElementById('total-price').textContent = formattedTotal;
}

function updateCartBadge(count) {
    const badge = document.querySelector('[data-cart-count]');
    if (badge) {
        if (count === 0) {
            badge.classList.add('hidden');
        } else {
            badge.classList.remove('hidden');
            badge.textContent = count;
        }
    }
}

function showNotification(message) {
    if (typeof Swal !== 'undefined') {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: message,
            showConfirmButton: false,
            timer: 2800,
            timerProgressBar: true,
            colorScheme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
        });
    } else {
        alert(message);
    }
}

// Add qty-control class to quantity control containers for better selector
document.querySelectorAll('.flex.items-center').forEach(el => {
    if (el.querySelector('input[type="number"]')) {
        el.classList.add('qty-control');
    }
});
</script>
@endsection
