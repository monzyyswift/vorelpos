@extends('layouts.checkout-layout')
@section('title', 'Checkout')

@section('content')
<div class="min-h-screen bg-slate-50 py-12 px-4">
    <div class="max-w-6xl mx-auto">
        
        <!-- Header -->
        <div class="mb-10">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-medium mb-4">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Kembali Belanja
            </a>
            <h1 class="text-4xl font-semibold tracking-tight text-slate-950">Checkout</h1>
            <p class="mt-3 text-sm text-slate-600 max-w-2xl">Lengkapi data pengiriman dan pilih metode pembayaran. Ringkasan pesanan akan muncul di sisi kanan dengan gambar produk dan opsi batal request.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700 text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- FORM SECTION -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Informasi & Pembayaran</h2>

                    <form method="POST" action="{{ route('checkout.process') }}" id="checkout-form">
                        @csrf
                        
                        <!-- HIDDEN INPUT PENTING: Agar Laravel selalu terima value payment_method -->
                        <input type="hidden" name="payment_method" id="hidden_payment_method" value="cash">

                        <!-- Contact Info -->
                        <div class="space-y-4 mb-8">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                                    <input type="email" name="customer_email" value="{{ old('customer_email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">
                                </div>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                <input type="tel" name="customer_phone" value="{{ old('customer_phone') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                                <textarea name="customer_address" rows="3" required class="w-full px-4 py-2 border border-gray-300 rounded-lg text-gray-900 placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('customer_address') }}</textarea>
                            </div>
                        </div>

                        <!-- Payment Method Selection -->
                        <h3 class="font-bold text-gray-900 mb-4">Pilih Metode Pembayaran</h3>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <!-- Tunai -->
                            <div class="payment-card cursor-pointer border-2 border-indigo-600 bg-indigo-50 rounded-xl p-4 text-center transition-all" onclick="selectPayment('cash')">
                                <div class="text-3xl mb-2">💵</div>
                                <div class="font-bold text-gray-900">Tunai</div>
                                <div class="text-xs text-gray-500">Bayar di Kasir</div>
                            </div>
                            <!-- QRIS -->
                            <div class="payment-card cursor-pointer border-2 border-gray-200 rounded-xl p-4 text-center transition-all hover:border-indigo-300" onclick="selectPayment('qris')">
                                <div class="text-3xl mb-2">📱</div>
                                <div class="font-bold text-gray-900">QRIS</div>
                                <div class="text-xs text-gray-500">Scan & Bayar</div>
                            </div>
                        </div>

                        <!-- Button to Trigger Process -->
                        <button type="button" onclick="openPaymentModal()" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-lg transition-all">
                            Proses Pembayaran
                        </button>
                    </form>
                </div>
            </div>

            <!-- SUMMARY SECTION -->
            <div class="lg:col-span-1">
                @php
                    $cart = session('cart', []);
                    $total = collect($cart)->sum(fn($i) => $i['price'] * $i['qty']);
                @endphp
                <div class="bg-white rounded-[32px] border border-slate-200 p-6 shadow-sm sticky top-6">
                    <h3 class="text-xl font-semibold text-slate-950 mb-6">Ringkasan Pesanan</h3>
                    <div class="text-sm text-slate-600 mb-6">
                        <p>Total item yang akan dibayarkan:</p>
                        <p class="mt-2 text-lg font-semibold text-slate-950">{{ count($cart) }} produk</p>
                    </div>
                        @foreach($cart as $item)
                        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-4 shadow-sm">
                            <div class="flex items-start gap-4">
                                <img src="{{ $item['image'] ? asset('storage/'.$item['image']) : 'https://via.placeholder.com/80x80?text=Produk' }}" alt="{{ $item['name'] }}" class="h-20 w-20 rounded-3xl object-cover">
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-semibold text-slate-950 truncate">{{ $item['name'] }}</h4>
                                    <p class="mt-1 text-sm text-slate-500">Qty: <span class="font-semibold text-slate-900">{{ $item['qty'] }} unit</span></p>
                                    <p class="mt-3 text-base font-semibold text-slate-900">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="rounded-3xl bg-slate-50 p-5 border border-slate-200">
                        <div class="flex items-center justify-between text-sm text-slate-500">
                            <span>Subtotal</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="mt-3 flex items-center justify-between text-sm text-slate-500">
                            <span>Diskon</span>
                            <span>Rp 0</span>
                        </div>
                        <div class="mt-3 border-t border-slate-200 pt-4 flex items-center justify-between text-lg font-semibold text-slate-950">
                            <span>Total Bayar</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ================= MODALS ================= -->

<!-- 1. MODAL MENUNGGU KASIR (UNTUK TUNAI) -->
<div id="modal-cash" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6 text-center">
        <div id="cash-loading-state">
            <div class="animate-spin w-12 h-12 border-4 border-indigo-200 border-t-indigo-600 rounded-full mx-auto mb-4"></div>
            <h3 class="text-lg font-bold text-gray-900">Menunggu Konfirmasi</h3>
            <p class="text-sm text-gray-500 mt-2">Mohon tunggu, kasir sedang memverifikasi pembayaran tunai Anda...</p>
        </div>
        <div id="cash-success-state" class="hidden">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Pembayaran Diterima!</h3>
            <p class="text-sm text-gray-500 mt-2">Transaksi berhasil. Mengalihkan ke halaman sukses...</p>
        </div>
    </div>
</div>

<!-- 2. MODAL QRIS (UNTUK QRIS) -->
<div id="modal-qris" class="fixed inset-0 bg-black/50 z-50 hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-sm w-full p-6">
        <div class="text-center">
            <h3 class="text-lg font-bold text-gray-900 mb-2">Scan QRIS</h3>
            <p class="text-sm text-gray-500 mb-4">Scan kode di bawah menggunakan e-wallet Anda</p>
            
            <!-- QR Code Generator API (Dinamis sesuai Total) -->
            <div class="bg-white border-2 border-gray-100 p-2 rounded-lg mb-4 inline-block">
                <img id="qris-image" src="" alt="QR Code" class="w-48 h-48">
            </div>
            
            <p class="font-bold text-indigo-600 text-xl mb-4">Rp <span id="qris-amount"></span></p>
            
            <button onclick="confirmQris()" class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl transition-all">
                Saya Sudah Bayar
            </button>
            <button onclick="closeModals()" class="w-full py-2 text-gray-500 hover:text-gray-700 text-sm mt-2">
                Batal
            </button>
        </div>
    </div>
</div>

<script>
    // 1. Logic Pemilihan Metode (Update Visual + Hidden Input)
    function selectPayment(method) {
        // Update hidden input (FIX UTAMA VALIDASI LARAVEL)
        document.getElementById('hidden_payment_method').value = method;

        // Update Visual Card
        document.querySelectorAll('.payment-card').forEach(card => {
            card.classList.remove('border-indigo-600', 'bg-indigo-50');
            card.classList.add('border-gray-200');
        });
        
        // Highlight selected card
        const selectedCard = method === 'cash' ? document.querySelectorAll('.payment-card')[0] : document.querySelectorAll('.payment-card')[1];
        selectedCard.classList.remove('border-gray-200');
        selectedCard.classList.add('border-indigo-600', 'bg-indigo-50');
    }

    // 2. Logic Membuka Modal
    function openPaymentModal() {
        const method = document.getElementById('hidden_payment_method').value;
        const total = document.getElementById('qris-amount').innerText; // Ambil total dari DOM jika perlu, atau pass via PHP
        
        if (method === 'qris') {
            // Generate QR Code Dinamis menggunakan API Gratis
            // Data QR berisi Total Bayar agar terlihat beda tiap transaksi
            const totalAmount = {{ $total }};
            const qrData = "PAYMENT:" + new Date().toISOString() + ":AMOUNT:" + totalAmount;
            document.getElementById('qris-image').src = `https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${encodeURIComponent(qrData)}`;
            document.getElementById('qris-amount').innerText = new Intl.NumberFormat('id-ID').format(totalAmount);
            
            document.getElementById('modal-qris').classList.remove('hidden');
            document.getElementById('modal-qris').classList.add('flex');
        } else {
            // Tunai: Tampilkan modal loading
            document.getElementById('cash-loading-state').classList.remove('hidden');
            document.getElementById('cash-success-state').classList.add('hidden');
            document.getElementById('modal-cash').classList.remove('hidden');
            document.getElementById('modal-cash').classList.add('flex');

            // Simulasi proses kasir (3 detik loading -> submit)
            setTimeout(() => {
                document.getElementById('cash-loading-state').classList.add('hidden');
                document.getElementById('cash-success-state').classList.remove('hidden');
                
                // Submit form setelah sukses simulasi
                setTimeout(() => {
                    document.getElementById('checkout-form').submit();
                }, 1500);
            }, 2000);
        }
    }

    // 3. Logic Konfirmasi QRIS (User klik "Sudah Bayar")
    function confirmQris() {
        // Langsung submit form
        document.getElementById('checkout-form').submit();
    }

    function closeModals() {
        document.getElementById('modal-qris').classList.add('hidden');
        document.getElementById('modal-cash').classList.add('hidden');
    }

    // Init default selection
    selectPayment('cash');
</script>
@endsection