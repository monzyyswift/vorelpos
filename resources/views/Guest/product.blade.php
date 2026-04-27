@extends(request()->query('back') === 'cart' ? 'layouts.focused' : 'layouts.app')
@section('title', $product->name)

@section('content')
<div x-data="catalogApp()" x-init="init()" class="min-h-screen bg-slate-50 py-12 dark:bg-slate-900 {{ request()->query('back') === 'cart' ? 'pt-16 sm:pt-14' : '' }}">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium uppercase tracking-[0.35em] text-indigo-600">Detail Produk</p>
                <h1 class="mt-3 text-4xl font-semibold tracking-tight text-slate-950">{{ $product->name }}</h1>
            </div>
            @php
                $backUrl = request()->query('back') === 'cart' ? route('cart.index') : route('home');
                $backLabel = request()->query('back') === 'cart' ? 'Kembali ke Keranjang' : 'Kembali ke Katalog';
            @endphp
            <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 rounded-2xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-900">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                {{ $backLabel }}
            </a>
        </div>

        <div class="grid gap-8 lg:grid-cols-[420px_minmax(0,1fr)]">
            <div class="rounded-[32px] bg-white p-6 shadow-sm">
                <div class="aspect-square overflow-hidden rounded-[28px] bg-slate-100">
                    <img src="{{ $product->image ? asset('storage/'.$product->image) : 'https://via.placeholder.com/600' }}" alt="{{ $product->name }}" class="h-full w-full object-cover" />
                </div>
                <div class="mt-6 space-y-6">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Kategori</p>
                        <p class="mt-2 text-lg font-semibold text-slate-900">{{ $product->category->name }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Harga</p>
                        <p class="mt-2 text-3xl font-extrabold text-slate-950">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Deskripsi</p>
                        <p class="mt-2 text-sm leading-7 text-slate-600 whitespace-pre-line">{{ $product->description ?: 'Tidak ada deskripsi produk untuk produk ini.' }}</p>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-[32px] bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm text-slate-500">Ketersediaan</p>
                            <p class="mt-2 text-lg font-semibold text-slate-900">{{ $product->stock > 0 ? 'Tersedia' : 'Habis' }}</p>
                        </div>
                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-sm font-semibold text-slate-700">Stok rahasia</span>
                    </div>
                    <button type="button" @click="addToCart({{ $product->id }}, 1)" class="mt-6 inline-flex w-full items-center justify-center rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-200/40 hover:bg-indigo-700 transition">
                        Tambah ke Keranjang
                    </button>
                </div>

                <div class="rounded-[32px] bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold text-slate-500">Saran</p>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Gunakan produk ini sebagai bagian dari katalog premium Anda. Klik tombol tambah untuk lanjutkan ke keranjang tanpa kehilangan tampilan halaman.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function catalogApp() {
    return {
        init() {},
        async addToCart(id, qty) {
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
                const response = await fetch(`/cart/add/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ qty })
                });
                const data = await response.json();
                if (!response.ok || !data.success) {
                    throw new Error(data.error || data.message || 'Gagal menambah produk');
                }
                if (typeof updateCartCount === 'function' && data.count !== undefined) {
                    updateCartCount(data.count);
                }
                if (typeof showCartAddedToast === 'function') {
                    showCartAddedToast();
                }
            } catch (error) {
                console.error(error);
                alert(error.message || 'Terjadi kesalahan saat menambahkan produk.');
            }
        }
    }
}
</script>
@endsection
