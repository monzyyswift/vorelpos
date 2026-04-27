@extends('layouts.app')
@section('title', 'Katalog Produk')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-blue-600 via-blue-50 to-slate-100 dark:from-blue-900 dark:via-slate-800 dark:to-slate-900 pt-24">

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <div id="catalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        {{-- Category Filter Pills Section (Modern Design) --}}
        <div class="mb-16 flex flex-col items-start gap-6">
            {{-- Section Label --}}
            <div class="flex items-center gap-3">
                <div class="h-1 w-12 bg-gradient-to-r from-indigo-600 to-blue-600 rounded-full"></div>
                <p class="text-sm font-black uppercase tracking-widest text-slate-700 dark:text-slate-300 opacity-70">Pilih Kategori</p>
            </div>

            {{-- Category Pills Container (Horizontal Flex) --}}
            <div class="w-full flex items-center justify-start gap-3 flex-wrap">
                {{-- All Categories Pill --}}
                <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-bold transition-all duration-300 ease-out transform
                    {{ !request('category') && !request('search') ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-500/40 scale-105 ring-2 ring-indigo-300 dark:ring-indigo-600' : 'bg-white/20 dark:bg-slate-700/40 text-slate-700 dark:text-slate-200 hover:bg-white/30 dark:hover:bg-slate-700/60 backdrop-blur-sm border border-white/20 dark:border-slate-600/30 hover:scale-105' }} active:scale-95 hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 21H3.946A.75.75 0 013 20.25v-1.993c0-.439.19-.858.531-1.142m17.872-10.019A11.998 11.998 0 021.809 13.5H9a2.25 2.25 0 002.25 2.25h10.5A2.25 2.25 0 0024 13.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span>Semua Kategori</span>
                </a>

                {{-- Individual Category Pills --}}
                @php
                    $filteredCategories = $categories->filter(function ($c) {
                        $name = strtolower(trim($c->name ?? ''));
                        return !in_array($name, ['aksesoris', 'headset'], true);
                    });
                @endphp
                @forelse($filteredCategories as $category)
                    <a href="{{ route('catalog', ['category' => $category->id]) }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-full text-sm font-bold transition-all duration-300 ease-out transform
                        {{ request('category') == $category->id ? 'bg-gradient-to-r from-indigo-600 to-blue-600 text-white shadow-lg shadow-indigo-500/40 scale-105 ring-2 ring-indigo-300 dark:ring-indigo-600' : 'bg-white/20 dark:bg-slate-700/40 text-slate-700 dark:text-slate-200 hover:bg-white/30 dark:hover:bg-slate-700/60 backdrop-blur-sm border border-white/20 dark:border-slate-600/30 hover:scale-105' }} active:scale-95 hover:shadow-lg">
                        {{ $category->name }}
                    </a>
                @empty
                    <p class="text-sm text-slate-500 dark:text-slate-400 italic">Tidak ada kategori tersedia</p>
                @endforelse
            </div>
        </div>

        <!-- PRODUCT COUNT & INFO -->
        <div class="mb-8 flex items-center justify-between">
            <div class="space-y-1">
                <p class="text-sm font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400">Hasil Pencarian</p>
                <p class="text-3xl font-black text-slate-950 dark:text-slate-100">{{ $products->total() }} <span class="text-lg text-slate-500">Produk</span></p>
            </div>
        </div>

        <!-- MAIN CONTENT -->
        <main class="space-y-12">
            <!-- PRODUCT GRID - 4 COLUMNS RESPONSIVE -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 xl:gap-8">
                @forelse($products as $product)
                    <article 
                        data-id="{{ $product->id }}" 
                        data-name="{{ e($product->name) }}" 
                        data-price="{{ $product->price }}" 
                        data-stock="{{ $product->stock }}" 
                        data-img="{{ e($product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/480x480') }}" 
                        data-description="{{ e($product->description) }}" 
                        data-category="{{ e($product->category->name) }}" 
                        class="group flex flex-col overflow-hidden rounded-3xl border border-white/60 dark:border-slate-700/60 bg-white/80 dark:bg-slate-800/80 backdrop-blur-sm shadow-lg shadow-blue-500/10 dark:shadow-blue-900/20 hover:shadow-xl hover:shadow-indigo-500/20 dark:hover:shadow-indigo-900/30 transition-shadow duration-200 hover:border-indigo-300 dark:hover:border-indigo-600/60"
                    >
                        <!-- IMAGE SECTION WITH OVERLAY -->
                        <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-slate-200 to-slate-100 dark:from-slate-700 dark:to-slate-600">
                            <!-- Badge Category -->
                            <div class="absolute top-3 left-3 z-10">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-gradient-to-r from-indigo-500 to-blue-500 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-indigo-500/40 backdrop-blur-md">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 012-2h6a2 2 0 012 2v2h2a2 2 0 012 2v10a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2h2V3z"/></path></svg>
                                    {{ $product->category->name }}
                                </span>
                            </div>

                            <!-- Stock Badge -->
                            <div class="absolute top-3 right-3 z-10">
                                @if($product->stock > 0)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-500/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-white shadow-lg">
                                        <span class="w-2 h-2 bg-emerald-200 rounded-full animate-pulse"></span>
                                        {{ $product->stock }} Stok
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-red-500/90 backdrop-blur-md px-3 py-1.5 text-xs font-bold text-white shadow-lg">
                                        <span class="w-2 h-2 bg-red-200 rounded-full animate-pulse"></span>
                                        Habis
                                    </span>
                                @endif
                            </div>

                            <!-- Product Image -->
                            <img 
                                src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/480x480' }}" 
                                alt="{{ $product->name }}" 
                                class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-110" 
                            />

                            <!-- Gradient Overlay on Hover -->
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-200"></div>

                            <!-- Quick View Button -->
                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                <button 
                                    type="button"
                                    class="preview-btn inline-flex items-center gap-2 rounded-full bg-white text-indigo-600 font-bold px-6 py-3 shadow-lg hover:bg-indigo-50 hover:shadow-xl transition-shadow duration-200 active:scale-95">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Pratinjau
                                </button>
                            </div>
                        </div>

                        <!-- PRODUCT INFO SECTION -->
                        <div class="flex flex-1 flex-col justify-between p-5 space-y-4">
                            <!-- Product Details -->
                            <div class="space-y-3">
                                <!-- Product Name -->
                                <h3 class="text-lg font-black text-slate-950 dark:text-slate-100 line-clamp-2 leading-tight group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors duration-200">
                                    {{ $product->name }}
                                </h3>

                                <!-- Price Section -->
                                <div class="space-y-1">
                                    <p class="text-2xl font-black text-indigo-600 dark:text-indigo-400">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <p class="text-xs text-slate-500 dark:text-slate-400">Pengiriman ke seluruh Indonesia</p>
                                </div>

                                <!-- Rating (Mock) -->
                                <div class="flex items-center gap-2">
                                    <div class="flex gap-1">
                                        @for($i = 0; $i < 5; $i++)
                                            <svg class="w-4 h-4 {{ $i < 4 ? 'text-amber-400' : 'text-slate-300 dark:text-slate-600' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        @endfor
                                    </div>
                                    <span class="text-xs font-semibold text-slate-600 dark:text-slate-400">{{ rand(4, 5) }}.{{ rand(0, 9) }}</span>
                                </div>
                            </div>

                            <!-- Add to Cart Button -->
                            <button 
                                type="button" 
                                class="btn-add-cart w-full inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 hover:from-indigo-700 hover:to-blue-700 px-4 py-3 text-sm font-bold text-white shadow-lg shadow-indigo-500/30 dark:shadow-indigo-900/40 hover:shadow-indigo-500/50 transition-shadow duration-200 active:scale-95"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                <span>Tambah Keranjang</span>
                            </button>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full rounded-3xl border-2 border-dashed border-slate-300 dark:border-slate-600 bg-white/50 dark:bg-slate-800/50 backdrop-blur-sm px-8 py-24 text-center shadow-lg shadow-blue-500/5">
                        <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-gradient-to-br from-indigo-100 to-blue-100 dark:from-indigo-900/30 dark:to-blue-900/30 mb-6">
                            <svg class="w-10 h-10 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        </div>
                        <p class="text-sm font-black uppercase tracking-widest text-indigo-600 dark:text-indigo-400 mb-3">Tidak Ada Hasil</p>
                        <h2 class="text-3xl font-black text-slate-950 dark:text-slate-100 mb-3">Produk Tidak Ditemukan</h2>
                        <p class="text-sm leading-6 text-slate-600 dark:text-slate-400 max-w-md mx-auto mb-6">Coba ubah kata kunci pencarian atau filter kategori untuk menemukan produk yang Anda cari.</p>
                        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-2 rounded-2xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-3 shadow-lg shadow-indigo-500/40 hover:shadow-xl transition-all duration-300 hover:scale-105 active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                            Reset Pencarian
                        </a>
                    </div>
                @endforelse
            </div>

            <!-- PAGINATION -->
            @if($products->hasPages())
                <div class="mt-16 flex justify-center">
                    <div class="inline-block">
                        {{ $products->appends(request()->only('search','category','sort','min_price','max_price','stock'))->links() }}
                    </div>
                </div>
            @endif
        </main>

            {{-- PRODUCT DETAIL MODAL --}}
            <div id="productModal" class="hidden fixed inset-0 z-[120] flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
                <div
                    id="productModalContent"
                    class="relative mx-auto flex max-h-[90vh] w-full max-w-4xl flex-col gap-6 overflow-y-auto rounded-2xl bg-[#111827] shadow-2xl transition-opacity duration-300 ease-out md:flex-row md:gap-8"
                >
                    <!-- Kolom gambar: penuh di mobile, setengah lebar di desktop -->
                    <div class="w-full shrink-0 p-6 md:w-1/2 md:p-8">
                        <div class="rounded-2xl bg-[#1f2937] p-2 sm:p-2.5 ring-1 ring-white/5">
                            <div class="relative aspect-[4/5] w-full overflow-hidden rounded-2xl border border-white/5 shadow-[inset_0_2px_20px_rgba(0,0,0,0.4)]">
                                <img
                                    id="modalImg"
                                    src=""
                                    alt="Product"
                                    class="h-full w-full object-cover transition-transform duration-700 hover:scale-[1.02]"
                                />
                                <div class="pointer-events-none absolute inset-0 rounded-2xl bg-gradient-to-t from-slate-950/25 to-transparent"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom info -->
                    <div class="flex min-h-0 flex-1 flex-col border-t border-white/10 p-6 md:w-1/2 md:border-l md:border-t-0 md:p-8">
                        <div class="mb-6 flex items-start justify-between gap-4">
                            <div>
                                <h2 class="text-2xl font-black text-slate-100 sm:text-3xl">Detail Produk</h2>
                                <p class="mt-1 text-xs font-semibold text-slate-400">Lihat informasi lengkap sebelum membeli</p>
                            </div>
                            <button type="button" class="close-modal-btn inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white/10 text-slate-100 hover:bg-white/20 transition-all duration-200">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="flex flex-1 flex-col justify-between space-y-6">
                            <div>
                                <span id="modalCategory" class="mb-4 inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-indigo-500 to-blue-500 px-4 py-2 text-xs font-bold uppercase tracking-wider text-white shadow-lg shadow-indigo-500/40">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M5 3a2 2 0 012-2h6a2 2 0 012 2v2h2a2 2 0 012 2v10a2 2 0 01-2 2H3a2 2 0 01-2-2V7a2 2 0 012-2h2V3z"/></svg>
                                    <span id="categoryText">---</span>
                                </span>

                                <h3 id="modalName" class="mb-4 text-3xl font-black leading-tight text-slate-100 sm:text-4xl">Loading...</h3>
                                <div class="flex items-baseline gap-2 rounded-2xl bg-white/5 p-4 shadow-inner ring-1 ring-white/10">
                                    <span class="text-xl font-bold text-indigo-400">Rp</span>
                                    <span id="modalPrice" class="text-3xl font-black text-slate-100 sm:text-4xl">0</span>
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="rounded-2xl border border-amber-500/30 bg-amber-500/10 p-4">
                                    <div class="mb-2 flex items-center gap-2">
                                        <svg class="w-5 h-5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                        <span class="text-sm font-bold text-amber-200">Rating</span>
                                    </div>
                                    <p class="text-2xl font-black text-amber-300">4.8 <span class="text-xs font-semibold">(1.2K)</span></p>
                                </div>
                                <div id="stockBox" class="rounded-2xl border border-emerald-500/30 bg-emerald-500/10 p-4">
                                    <div class="mb-2 flex items-center gap-2">
                                        <span class="h-3 w-3 animate-pulse rounded-full bg-emerald-400"></span>
                                        <span class="text-sm font-bold text-emerald-200">Stok Tersedia</span>
                                    </div>
                                    <p class="text-2xl font-black text-emerald-300"><span id="modalStock">0</span> Unit</p>
                                </div>
                                <div id="outOfStockBox" class="col-span-2 hidden rounded-2xl border border-red-500/30 bg-red-500/10 p-4">
                                    <div class="flex items-center gap-2">
                                        <span class="h-3 w-3 animate-pulse rounded-full bg-red-400"></span>
                                        <span class="text-sm font-bold text-red-200">Produk Habis - Tidak Dapat Pesan</span>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-2xl border border-white/10 bg-white/5 p-5">
                                <p class="mb-2 text-sm font-semibold uppercase tracking-wider text-slate-400">Deskripsi</p>
                                <p id="modalDescription" class="text-base leading-relaxed text-slate-300">No description available</p>
                            </div>

                            <div class="space-y-4 border-t border-white/10 pt-4">
                                <div class="flex items-center justify-between">
                                    <label class="text-sm font-bold uppercase tracking-wider text-slate-200">Jumlah Pesanan:</label>
                                    <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-slate-900/80 p-2 shadow-md">
                                        <button type="button" id="qtyMinus" class="rounded-lg p-2.5 text-slate-300 transition-colors duration-200 hover:bg-white/10">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"/></svg>
                                        </button>
                                        <input type="number" id="modalQty" min="1" value="1" class="w-14 bg-transparent text-center font-black text-lg text-slate-100 outline-none" readonly />
                                        <button type="button" id="qtyPlus" class="rounded-lg p-2.5 text-slate-300 transition-colors duration-200 hover:bg-white/10">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                        </button>
                                    </div>
                                </div>

                                <button
                                    type="button"
                                    id="addToCartBtn"
                                    class="w-full inline-flex items-center justify-center gap-3 rounded-2xl bg-gradient-to-r from-indigo-600 to-blue-600 px-6 py-4 text-sm font-black text-white shadow-lg shadow-indigo-500/40 transition-all duration-300 hover:from-indigo-700 hover:to-blue-700 hover:shadow-2xl hover:shadow-indigo-500/50 disabled:cursor-not-allowed disabled:opacity-50 active:scale-95"
                                >
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span id="cartBtnText">✓ Tambah ke Keranjang</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Vanilla JS for Product Modal --}}
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('productModal');
        const closeButtons = document.querySelectorAll('.close-modal-btn');
        const previewButtons = document.querySelectorAll('.preview-btn');

        let currentProductId = null;
        let currentProductStock = 0;

        // Helper: Format number to Indonesian style
        function formatNumber(num) {
            return new Intl.NumberFormat('id-ID').format(num || 0);
        }

        // Helper: Show modal
        function showModal() {
            modal.classList.remove('hidden');
        }

        // Helper: Hide modal
        function hideModal() {
            modal.classList.add('hidden');
        }

        // Event delegation: Listen for clicks on ALL preview buttons
        document.addEventListener('click', function(e) {
            const previewBtn = e.target.closest('.preview-btn');
            if (!previewBtn) return;

            // Get the article (product card) containing this button
            const article = previewBtn.closest('article');
            if (!article) return;

            // Extract data from data attributes
            const productId = article.dataset.id;
            const productName = article.dataset.name || 'Unknown';
            const productPrice = parseInt(article.dataset.price) || 0;
            const productStock = parseInt(article.dataset.stock) || 0;
            const productImg = article.dataset.img || '';
            const productDescription = article.dataset.description || 'No description available';
            const productCategory = article.dataset.category || 'Uncategorized';

            // Store current product info
            currentProductId = productId;
            currentProductStock = productStock;

            // Populate modal with product data
            document.getElementById('modalName').textContent = productName;
            document.getElementById('modalPrice').textContent = formatNumber(productPrice);
            document.getElementById('modalStock').textContent = productStock;
            document.getElementById('categoryText').textContent = productCategory;
            document.getElementById('modalDescription').textContent = productDescription;
            document.getElementById('modalImg').src = productImg;
            document.getElementById('modalImg').alt = productName;

            // Reset quantity
            document.getElementById('modalQty').value = 1;

            // Update stock display
            const stockBox = document.getElementById('stockBox');
            const outOfStockBox = document.getElementById('outOfStockBox');
            const cartBtn = document.getElementById('addToCartBtn');

            if (productStock > 0) {
                stockBox.classList.remove('hidden');
                outOfStockBox.classList.add('hidden');
                cartBtn.disabled = false;
                document.getElementById('cartBtnText').textContent = '✓ Tambah ke Keranjang';
            } else {
                stockBox.classList.add('hidden');
                outOfStockBox.classList.remove('hidden');
                cartBtn.disabled = true;
                document.getElementById('cartBtnText').textContent = '✗ Stok Habis';
            }

            // Show modal
            showModal();
        });

        // Close button clicks
        closeButtons.forEach(btn => {
            btn.addEventListener('click', hideModal);
        });

        // Close on backdrop click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                hideModal();
            }
        });

        // Quantity controls
        document.getElementById('qtyMinus').addEventListener('click', function() {
            const qtyInput = document.getElementById('modalQty');
            const qty = Math.max(1, parseInt(qtyInput.value) - 1);
            qtyInput.value = qty;
        });

        document.getElementById('qtyPlus').addEventListener('click', function() {
            const qtyInput = document.getElementById('modalQty');
            const qty = Math.min(currentProductStock, parseInt(qtyInput.value) + 1);
            qtyInput.value = qty;
        });

        // Add to cart button
        document.getElementById('addToCartBtn').addEventListener('click', async function() {
            const qty = parseInt(document.getElementById('modalQty').value) || 1;

            if (!currentProductId || currentProductStock <= 0) {
                alert('Produk tidak tersedia');
                return;
            }

            if (typeof Swal !== 'undefined') {
                const { isConfirmed } = await Swal.fire({
                    text: 'Serius nih mau masukin ke keranjang?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Gass!',
                    cancelButtonText: 'Gak Jadi',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#64748b',
                });
                if (!isConfirmed) {
                    return;
                }
            }

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                const response = await fetch('/cart/add/' + currentProductId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ qty })
                });

                const data = await response.json();

                if (data.success) {
                    hideModal();
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.count || 0);
                    }
                    if (typeof showCartAddedToast === 'function') {
                        showCartAddedToast();
                    }
                } else {
                    alert(data.error || 'Gagal menambah produk ke keranjang');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menambah produk');
            }
        });

        // Keyboard shortcut: ESC to close modal
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                hideModal();
            }
        });

        // Event delegation: Add to Cart from product cards on main page
        document.addEventListener('click', async function(e) {
            const addCartBtn = e.target.closest('.btn-add-cart');
            if (!addCartBtn) return;
            e.stopPropagation();

            const article = addCartBtn.closest('article');
            if (!article) return;

            const productId = article.dataset.id;
            const productStock = parseInt(article.dataset.stock) || 0;

            if (!productId || productStock <= 0) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ text: 'Produk tidak tersedia atau stok habis', icon: 'warning', confirmButtonColor: '#3b82f6' });
                } else {
                    alert('Produk tidak tersedia atau stok habis');
                }
                return;
            }

            if (typeof Swal !== 'undefined') {
                const { isConfirmed } = await Swal.fire({
                    text: 'Serius nih mau masukin ke keranjang?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Gass!',
                    cancelButtonText: 'Gak Jadi',
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#64748b',
                });
                if (!isConfirmed) return;
            }

            try {
                const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
                const response = await fetch('/cart/add/' + productId, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ qty: 1 })
                });

                const data = await response.json();

                if (data.success) {
                    if (typeof updateCartCount === 'function') {
                        updateCartCount(data.count || 0);
                    }
                    if (typeof showCartAddedToast === 'function') {
                        showCartAddedToast();
                    }
                } else {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ text: data.error || 'Gagal menambah produk ke keranjang', icon: 'error', confirmButtonColor: '#3b82f6' });
                    } else {
                        alert(data.error || 'Gagal menambah produk ke keranjang');
                    }
                }
            } catch (error) {
                console.error('Error:', error);
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ text: 'Terjadi kesalahan saat menambah produk', icon: 'error', confirmButtonColor: '#3b82f6' });
                } else {
                    alert('Terjadi kesalahan saat menambah produk');
                }
            }
        });
    });
    </script>
</div>

@endsection