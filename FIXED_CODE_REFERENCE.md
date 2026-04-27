# COMPLETE FIXED CODE REFERENCE

## File 1: resources/js/app.js

```javascript
import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// ✅ Register catalogApp component BEFORE Alpine.start()
Alpine.data('catalogApp', () => ({
    cart: [], 
    cartOpen: false, 
    modalOpen: false,
    modalId: 0, 
    modalName: '', 
    modalPrice: 0, 
    modalStock: 0, 
    modalImg: '', 
    modalDescription: '', 
    modalCategory: '', 
    modalQty: 1,
    qtyByProduct: {},
    
    get cartTotal() { 
        return (this.cart || []).reduce((s, i) => s + ((i.price || 0) * (i.qty || 1)), 0); 
    },
    
    init() { 
        this.loadCart(); 
    },
    
    openModal(event) {
        const card = event.currentTarget;
        this.modalId = Number(card.dataset.id);
        this.modalName = card.dataset.name || '';
        this.modalPrice = Number(card.dataset.price || 0);
        this.modalStock = Number(card.dataset.stock || 0);
        this.modalImg = card.dataset.img || '';
        this.modalDescription = card.dataset.description || '';
        this.modalCategory = card.dataset.category || '';
        this.modalQty = 1;
        this.modalOpen = true;
    },
    
    async addToCart(id, qty) {
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch('/cart/add/' + id, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ qty })
            });
            const data = await res.json();
            if (data.success) {
                this.cart = data.cart;
                if (typeof updateCartCount === 'function' && data.count !== undefined) {
                    updateCartCount(data.count);
                }
                window.location.href = '/cart';
            } else {
                alert(data.error || 'Gagal menambah produk');
            }
        } catch (e) { 
            alert('Terjadi kesalahan'); 
        }
    },
    
    async updateQty(id, delta) {
        const item = this.cart.find(i => i.id == id); 
        if (!item) return;
        const newQty = Math.max(1, item.qty + delta);
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch('/cart/update/' + id, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ qty: newQty })
            });
            const data = await res.json(); 
            if (data.cart) this.cart = data.cart;
        } catch (e) { 
            console.error(e); 
        }
    },
    
    async removeItem(id) {
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch('/cart/remove/' + id, { 
                method: 'DELETE', 
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } 
            });
            const data = await res.json(); 
            if (data.cart) this.cart = data.cart;
        } catch (e) { 
            console.error(e); 
        }
    },
    
    async loadCart() {
        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
            const res = await fetch('/cart/api/sync', { 
                method: 'POST', 
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } 
            });
            const data = await res.json(); 
            this.cart = data.cart || [];
        } catch (e) { 
            console.error(e); 
        }
    },
    
    formatNumber(n) { 
        return new Intl.NumberFormat('id-ID').format(n || 0); 
    }
}));

// ✅ Initialize Alpine AFTER component is registered
Alpine.start();
```

---

## File 2: resources/views/layouts/app.blade.php (HEAD Section)

```blade
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'vorelpos Admin')</title>
    
    {{-- ✅ SINGLE Alpine load via Vite only (no CDN) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    @stack('styles')
    
    <style>
        [x-cloak] { display: none !important; }
        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        .animate-bounce-slow {
            animation: bounce-slow 2s infinite;
        }
        
        /* Sidebar Collapsed Styles */
        aside a span[x-show], 
        aside a svg[x-show] {
            transition: opacity 0.3s ease;
        }
    </style>
</head>
```

---

## File 3: resources/views/guest/catalog.blade.php

Key sections to verify:

### Section 1: Blade Opening

```blade
@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
{{-- ✅ CORRECT: x-data="catalogApp" references Alpine.data('catalogApp') from app.js --}}
<div x-data="catalogApp" x-init="init()" class="min-h-screen bg-slate-50 py-8">
    <!-- Hero Section and Product Grid Here -->
</div>
```

### Section 2: Product Card

```blade
{{-- Product Card with click handler --}}
<article 
    @click="openModal($event)"
    data-id="{{ $product->id }}"
    data-name="{{ $product->name }}"
    data-price="{{ $product->price }}"
    data-stock="{{ $product->stock }}"
    data-img="{{ asset('storage/' . $product->image) }}"
    data-description="{{ $product->description }}"
    data-category="{{ $product->category->name ?? 'Uncategorized' }}"
    class="bg-white rounded-lg shadow cursor-pointer hover:shadow-lg transition-shadow"
>
    <!-- Card content -->
</article>
```

### Section 3: Modal

```blade
{{-- Product Modal --}}
<div 
    x-show="modalOpen" 
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-95"
    x-transition:enter-end="opacity-100 scale-100"
    @click.outside="modalOpen = false"
    class="fixed inset-0 z-50 flex items-center justify-center"
>
    <!-- Modal backdrop -->
    <div class="absolute inset-0 bg-black/50"></div>
    
    <!-- Modal content -->
    <div class="relative bg-white rounded-lg shadow-xl max-w-2xl w-full mx-4">
        <!-- Header with close button -->
        <button @click="modalOpen = false" class="absolute top-4 right-4">✕</button>
        
        <!-- Product details -->
        <div class="grid grid-cols-2 gap-6 p-6">
            <img :src="modalImg" :alt="modalName" class="w-full rounded-lg">
            <div>
                <h2 x-text="modalName" class="text-2xl font-bold"></h2>
                <p x-text="'Rp. ' + formatNumber(modalPrice)" class="text-xl text-indigo-600 font-bold"></p>
                <p x-text="modalDescription" class="text-gray-600 mt-4"></p>
                
                {{-- Stock status --}}
                <div class="mt-4">
                    <span x-show="modalStock > 0" x-text="'Stok: ' + modalStock" class="text-green-600"></span>
                    <span x-show="modalStock == 0" class="text-red-600">Habis</span>
                </div>
                
                {{-- Quantity selector --}}
                <div class="flex items-center gap-3 mt-6">
                    <button @click="modalQty = Math.max(1, modalQty - 1)" class="px-3 py-1 bg-gray-200 rounded">-</button>
                    <span x-text="modalQty" class="px-4"></span>
                    <button @click="modalQty = Math.min(modalStock, modalQty + 1)" class="px-3 py-1 bg-gray-200 rounded">+</button>
                </div>
                
                {{-- Add to cart button --}}
                <button 
                    @click="addToCart(modalId, modalQty)"
                    :disabled="modalStock == 0"
                    class="mt-6 w-full px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50"
                >
                    Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
```

### Section 4: **NO SCRIPT TAG** (This is the key fix!)

```blade
{{-- ✅ FIXED: No redundant Alpine.data() registration here --}}
{{-- Component now registered in app.js before Alpine.start() --}}

@endsection
```

---

## CRITICAL CHANGES SUMMARY

| File | Change | Why |
|------|--------|-----|
| app.js | Added Alpine.data() BEFORE Alpine.start() | Component must be registered before initialization |
| app.blade.php | Removed CDN Alpine load | Single instance from Vite only |
| catalog.blade.php | Removed script tag at EOF | Eliminate duplicate registration |

---

## COMMANDS TO RUN

### 1. Clear Cache
```bash
php artisan cache:clear
php artisan view:clear
php artisan route:cache
```

### 2. Build Assets
```bash
npm run build
```

### 3. Verify Files
```bash
# Check that assets were built
ls -la public/build/assets/

# Verify app.js was compiled
cat public/build/assets/app-*.js | grep -i "cartopen"
```

---

## SUCCESS INDICATORS

After deployment:
- ✅ `public/build/assets/app-*.js` exists
- ✅ No console errors when opening catalog
- ✅ First product click opens modal
- ✅ Modal STILL opens after page F5 refresh
- ✅ Modal opens after multiple refresh cycles
- ✅ Quantity controls work
- ✅ Add to cart succeeds

---

## ROLLBACK (If Needed)

If something breaks:

```bash
# Restore from git
git checkout HEAD -- resources/js/app.js resources/views/

# Clear cache
php artisan cache:clear
php artisan view:clear

# Rebuild
npm run build
```

