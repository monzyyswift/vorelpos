@extends('layouts.kasir')
@section('title', 'Mode Kasir')

@section('content')
<div x-data="posSystem()" x-init="init()" class="h-screen flex flex-col bg-gray-50">
    
    {{-- Header --}}
    <header class="bg-white border-b border-gray-200 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">vorelpos <span class="text-gray-400 font-normal">| Mode Kasir</span></h1>
        </div>
        
        <div class="flex items-center gap-4">
            <button @click="toggleFullscreen()" class="px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                ⛶ Fullscreen
            </button>
            <a href="{{ route('home') }}" target="_blank" class="px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">
                🔗 Lihat Toko
            </a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-sm text-red-600 hover:bg-red-50 rounded-lg">
                    Logout
                </button>
            </form>
        </div>
    </header>

    <div class="flex flex-1 overflow-hidden">
        
        {{-- Left: Product Catalog --}}
        <div class="flex-1 flex flex-col overflow-hidden">
            {{-- Search & Filter --}}
            <div class="p-4 bg-white dark:bg-slate-800 border-b border-gray-200 dark:border-slate-700">
                <div class="mb-3">
                    <div class="relative">
                        <input type="text" x-model="search" @input="filterProducts()" 
                               placeholder="🔍 Cari produk atau scan barcode..." 
                               class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-slate-600 rounded-xl bg-white dark:bg-slate-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none dark:focus:border-indigo-500">
                        <svg class="w-5 h-5 text-gray-400 dark:text-slate-500 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                </div>
                
                {{-- Category Filter --}}
                <div class="flex gap-2 overflow-x-auto">
                    <button @click="filterCategory('all')" 
                            :class="activeCategory === 'all' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors">
                        Semua
                    </button>
                    @foreach($categories as $cat)
                    <button @click="filterCategory({{ $cat->id }})" 
                            :class="activeCategory === {{ $cat->id }} ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-slate-700 text-gray-700 dark:text-slate-300 hover:bg-gray-200 dark:hover:bg-slate-600'"
                            class="px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap transition-colors">
                        {{ $cat->name }}
                    </button>
                    @endforeach
                </div>
            </div>

            {{-- Product Grid --}}
            <div class="flex-1 overflow-y-auto p-4">
                <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                    @foreach($products as $product)
                    <div x-show="shouldShow({{ $product->id }}, {{ $product->category_id }})" 
                         @click="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})"
                         class="bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 rounded-xl p-3 cursor-pointer hover:shadow-lg hover:border-indigo-300 dark:hover:border-indigo-500 transition-all group">
                        
                        <div class="aspect-square bg-gray-100 dark:bg-slate-700 rounded-lg mb-2 overflow-hidden">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-gray-200 dark:bg-slate-600">
                                    <span class="text-2xl font-bold text-gray-400 dark:text-slate-500">{{ substr($product->name, 0, 1) }}</span>
                                </div>
                            @endif
                        </div>
                        
                        <h3 class="font-medium text-sm text-gray-900 dark:text-white line-clamp-2 mb-1">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-500 dark:text-slate-400 mb-2">SKU: {{ $product->sku }}</p>
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-indigo-600">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            <span class="text-xs {{ $product->stock <= 5 ? 'text-red-600 dark:text-red-400 font-semibold' : 'text-gray-500 dark:text-slate-400' }}">Stok: {{ $product->stock }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Right: Cart --}}
        <div class="w-96 bg-white dark:bg-slate-800 border-l border-gray-200 dark:border-slate-700 flex flex-col">
            {{-- Cart Header --}}
            <div class="px-4 py-3 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-900">
                <h2 class="font-semibold text-gray-900 dark:text-white">Keranjang Belanja</h2>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5" x-text="cart.length + ' item'"></p>
            </div>

            {{-- Cart Items --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-2">
                <template x-if="cart.length === 0">
                    <div class="text-center py-12 text-gray-400 dark:text-slate-500">
                        <svg class="w-16 h-16 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <p class="text-sm">Keranjang kosong</p>
                        <p class="text-xs mt-1">Klik produk untuk menambahkan</p>
                    </div>
                </template>

                <template x-for="(item, index) in cart" :key="item.id">
                    <div class="bg-gray-50 dark:bg-slate-900 rounded-xl p-3 border border-gray-200 dark:border-slate-700">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex-1 min-w-0">
                                <h3 class="font-medium text-sm text-gray-900 dark:text-white truncate" x-text="item.name"></h3>
                                <p class="text-xs text-gray-500 dark:text-slate-400 mt-0.5">Rp <span x-text="formatNumber(item.price)"></span></p>
                            </div>
                            <button @click="removeFromCart(index)" class="text-gray-400 dark:text-slate-500 hover:text-red-600 dark:hover:text-red-400 ml-2 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                        
                        <div class="flex items-center gap-2">
                            <button @click="updateQty(index, -1)" 
                                    class="w-7 h-7 rounded-lg bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 flex items-center justify-center text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 text-sm font-medium transition-colors">
                                -
                            </button>
                            <span class="flex-1 text-center font-medium text-sm text-gray-900 dark:text-white" x-text="item.qty"></span>
                            <button @click="updateQty(index, 1)" 
                                    class="w-7 h-7 rounded-lg bg-white dark:bg-slate-800 border border-gray-300 dark:border-slate-600 flex items-center justify-center text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700 text-sm font-medium transition-colors">
                                +
                            </button>
                        </div>
                        
                        <div class="mt-2 pt-2 border-t border-gray-200 dark:border-slate-700 flex justify-between items-center">
                            <span class="text-xs text-gray-500 dark:text-slate-400">Subtotal</span>
                            <span class="font-bold text-sm text-gray-900 dark:text-white">Rp <span x-text="formatNumber(item.price * item.qty)"></span></span>
                        </div>
                    </div>
                </template>
            </div>

            {{-- Cart Footer --}}
            <div class="border-t border-gray-200 dark:border-slate-700 p-4 bg-gray-50 dark:bg-slate-900 space-y-3">
                {{-- Total --}}
                <div class="space-y-2">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600 dark:text-slate-400">Total Item</span>
                        <span class="font-medium text-gray-900 dark:text-white" x-text="cart.reduce((sum, item) => sum + item.qty, 0)"></span>
                    </div>
                    <div class="flex justify-between text-lg font-bold">
                        <span class="text-gray-900 dark:text-white">Total Bayar</span>
                        <span class="text-indigo-600">Rp <span x-text="formatNumber(cartTotal)"></span></span>
                    </div>
                </div>

                {{-- Payment Method --}}
                <div class="grid grid-cols-2 gap-2">
                    <button @click="paymentMethod = 'cash'" 
                            :class="paymentMethod === 'cash' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-slate-600'"
                            class="px-3 py-2 rounded-lg border text-sm font-medium transition-all">
                        💵 Tunai
                    </button>
                    <button @click="paymentMethod = 'qris'" 
                            :class="paymentMethod === 'qris' ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white dark:bg-slate-800 text-gray-700 dark:text-slate-300 border-gray-300 dark:border-slate-600'"
                            class="px-3 py-2 rounded-lg border text-sm font-medium transition-all">
                        📱 QRIS
                    </button>
                </div>

                {{-- Cash Input --}}
                <template x-if="paymentMethod === 'cash'">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 dark:text-slate-300 mb-1.5">Uang Diterima</label>
                        <input type="number" x-model.number="cashReceived" @input="calculateChange()"
                               class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-gray-900 dark:text-white placeholder-gray-400 dark:placeholder-slate-400 focus:ring-2 focus:ring-indigo-500 outline-none text-sm"
                               placeholder="0">
                        <div x-show="cashReceived >= cartTotal && cashReceived > 0" class="mt-2 p-2 bg-emerald-50 dark:bg-emerald-900/30 rounded-lg">
                            <div class="flex justify-between text-xs">
                                <span class="text-emerald-700 dark:text-emerald-300">Kembalian</span>
                                <span class="font-bold text-emerald-700 dark:text-emerald-300">Rp <span x-text="formatNumber(cashReceived - cartTotal)"></span></span>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Process Payment Button --}}
                <button @click="processPayment()" 
                        :disabled="cart.length === 0 || (paymentMethod === 'cash' && (!cashReceived || cashReceived < cartTotal))"
                        class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 disabled:bg-gray-300 dark:disabled:bg-slate-600 disabled:cursor-not-allowed text-white rounded-xl font-semibold shadow-sm transition-all">
                    Proses Pembayaran
                </button>
            </div>
        </div>
    </div>

    {{-- Payment Success Modal --}}
    <div x-show="showReceipt" x-cloak class="fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4">
        <div class="bg-white dark:bg-slate-800 rounded-2xl max-w-md w-full p-6">
            <div class="text-center mb-6">
                <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/30 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Pembayaran Berhasil!</h2>
                <p class="text-sm text-gray-500 dark:text-slate-400 mt-1" x-text="'Invoice: ' + lastInvoice"></p>
            </div>

            <div class="bg-gray-50 dark:bg-slate-900 rounded-xl p-4 mb-6 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-slate-400">Total Bayar</span>
                    <span class="font-bold text-gray-900 dark:text-white">Rp <span x-text="formatNumber(cartTotal)"></span></span>
                </div>
                <template x-if="paymentMethod === 'cash'">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-slate-400">Uang Diterima</span>
                        <span class="font-medium text-gray-900 dark:text-white">Rp <span x-text="formatNumber(cashReceived)"></span></span>
                    </div>
                </template>
                <div class="flex justify-between pt-2 border-t border-gray-200 dark:border-slate-700">
                    <span class="text-gray-600 dark:text-slate-400">Kembalian</span>
                    <span class="font-bold text-emerald-600 dark:text-emerald-400">Rp <span x-text="formatNumber(paymentMethod === 'cash' ? cashReceived - cartTotal : 0)"></span></span>
                </div>
            </div>

            <div class="flex gap-3">
                <button @click="printReceipt()" class="flex-1 px-4 py-2.5 bg-gray-800 dark:bg-slate-700 hover:bg-gray-900 dark:hover:bg-slate-600 text-white rounded-xl font-medium transition-colors">
                    🖨️ Cetak Struk
                </button>
                <button @click="newTransaction()" class="flex-1 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl font-medium transition-colors">
                    Transaksi Baru
                </button>
            </div>
        </div>
    </div>

</div>

<script>
function posSystem() {
    return {
        cart: [],
        search: '',
        activeCategory: 'all',
        paymentMethod: 'cash',
        cashReceived: 0,
        showReceipt: false,
        lastInvoice: '',
        
        get cartTotal() {
            return this.cart.reduce((sum, item) => sum + (item.price * item.qty), 0);
        },

        init() {
            console.log('POS System initialized');
        },

        filterProducts() {
            // Filter handled by shouldShow
        },

        filterCategory(catId) {
            this.activeCategory = catId;
        },

        shouldShow(productId, categoryId) {
            const matchesSearch = this.search === '' || 
                @json($products).find(p => p.id === productId).name.toLowerCase().includes(this.search.toLowerCase());
            const matchesCategory = this.activeCategory === 'all' || categoryId === this.activeCategory;
            return matchesSearch && matchesCategory;
        },

        addToCart(id, name, price, stock) {
            if (stock <= 0) {
                alert('Stok habis!');
                return;
            }

            const existingItem = this.cart.find(item => item.id === id);
            if (existingItem) {
                if (existingItem.qty < stock) {
                    existingItem.qty++;
                } else {
                    alert('Stok tidak mencukupi!');
                }
            } else {
                this.cart.push({
                    id: id,
                    name: name,
                    price: price,
                    stock: stock,
                    qty: 1
                });
            }
        },

        updateQty(index, delta) {
            const item = this.cart[index];
            const newQty = item.qty + delta;
            
            if (newQty <= 0) {
                this.cart.splice(index, 1);
            } else if (newQty <= item.stock) {
                item.qty = newQty;
            } else {
                alert('Stok tidak mencukupi!');
            }
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
        },

        calculateChange() {
            // Auto-calculated in template
        },

        async processPayment() {
            if (this.cart.length === 0) return;
            if (this.paymentMethod === 'cash' && (!this.cashReceived || this.cashReceived < this.cartTotal)) {
                alert('Uang yang diterima tidak cukup!');
                return;
            }

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                const response = await fetch('/checkout/process', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'X-XSRF-TOKEN': '',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        items: this.cart,
                        payment_method: this.paymentMethod,
                        amount_paid: this.paymentMethod === 'cash' ? this.cashReceived : this.cartTotal,
                        cashier_id: {{ auth()->id() }}
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    this.lastInvoice = data.invoice;
                    this.showReceipt = true;
                } else {
                    alert('Error: ' + (data.error || 'Transaksi gagal'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat memproses pembayaran');
            }
        },

        printReceipt() {
            window.print();
        },

        newTransaction() {
            this.cart = [];
            this.cashReceived = 0;
            this.showReceipt = false;
            this.paymentMethod = 'cash';
        },

        toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }
        },

        formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num);
        }
    }
}
</script>
@endsection