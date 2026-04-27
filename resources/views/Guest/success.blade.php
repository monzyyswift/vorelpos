@extends('layouts.checkout-layout')
@section('title', 'Pembayaran Berhasil')

@section('content')
<div class="min-h-screen bg-gray-50 py-12 px-4 relative overflow-hidden">
    
    {{-- Confetti Canvas --}}
    <canvas id="confetti-canvas" class="fixed inset-0 pointer-events-none z-0"></canvas>

    <div class="max-w-lg mx-auto relative z-10">
        
        {{-- Main Success Card --}}
        <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-8 sm:p-12 text-center animate-fade-in-up">
            
            {{-- Animated Checkmark Icon --}}
            <div class="w-24 h-24 mx-auto mb-6 relative">
                <div class="absolute inset-0 bg-green-100 rounded-full animate-pulse"></div>
                <div class="relative bg-green-500 rounded-full w-full h-full flex items-center justify-center shadow-lg shadow-green-200">
                    <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Pembayaran Berhasil!</h1>
            <p class="text-gray-500 mb-8">Terima kasih, pesanan Anda sedang kami proses.</p>

            {{-- Details Card --}}
            <div class="bg-gray-50 rounded-2xl p-6 mb-8 text-left border border-gray-100">
                <div class="flex justify-between items-center mb-4 pb-4 border-b border-gray-200">
                    <span class="text-gray-500 text-sm font-medium">Nomor Invoice</span>
                    <div class="flex items-center gap-2 group cursor-pointer" onclick="copyInvoice('{{ $transaction->invoice }}')">
                        <span class="font-mono font-bold text-gray-900 text-lg">{{ $transaction->invoice }}</span>
                        <svg class="w-4 h-4 text-gray-400 group-hover:text-indigo-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                        </svg>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Metode Pembayaran</span>
                        <span class="font-semibold text-gray-900 capitalize">
                            {{ $transaction->payment_method === 'qris' ? '📱 QRIS' : '💵 Tunai' }}
                        </span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-600">Tanggal</span>
                        <span class="font-semibold text-gray-900">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <span class="text-gray-900 font-bold">Total Bayar</span>
                        <span class="text-2xl font-extrabold text-indigo-600">Rp {{ number_format($transaction->total, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('home') }}" class="flex-1 flex items-center justify-center gap-2 px-6 py-4 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-bold transition-all duration-300 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    Belanja Lagi
                </a>
                <a href="{{ route('checkout.print', $transaction->invoice) }}" target="_blank" class="flex-1 flex items-center justify-center gap-2 px-6 py-4 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white rounded-xl font-bold shadow-lg shadow-indigo-200 transition-all duration-300 active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Cetak Struk
                </a>
            </div>
        </div>
        
        {{-- Footer Note --}}
        <p class="text-center text-gray-400 text-sm mt-6">
            💡 Klik "Cetak Struk" untuk halaman print yang rapi, atau gunakan Ctrl+P / Cmd+P untuk print langsung.
        </p>
    </div>
</div>

{{-- Toast Notification for Copy --}}
<div id="copy-toast" class="fixed bottom-5 right-5 bg-gray-900 text-white px-4 py-2 rounded-lg shadow-lg text-sm font-medium transform translate-y-20 opacity-0 transition-all duration-300 z-50">
    ✅ Invoice berhasil disalin!
</div>

{{-- Toast Notification for Copy --}}
<div id="copy-toast" class="fixed bottom-5 right-5 bg-gray-900 text-white px-4 py-2 rounded-lg shadow-lg text-sm font-medium transform translate-y-20 opacity-0 transition-all duration-300 z-50">
    ✅ Invoice berhasil disalin!
</div>

<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.6s ease-out forwards; }

    /* Print Styles */
    @media print {
        /* Hide navbar and ui elements */
        nav,
        header,
        footer,
        .navbar,
        #confetti-canvas,
        .flex.flex-col.sm\\:flex-row.gap-4 {
            display: none !important;
        }

        /* Hide background elements */
        body {
            background: white !important;
            color: black !important;
        }

        .min-h-screen {
            background: white !important;
            min-height: auto !important;
            padding: 0 !important;
            margin: 0 !important;
        }

        .max-w-lg {
            max-width: 100% !important;
            margin: 0 !important;
        }

        /* Focus on card */
        .bg-white.rounded-3xl {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
            border-radius: 0 !important;
            page-break-after: avoid;
        }

        /* Print Buttons */
        .flex.flex-col.sm\\:flex-row.gap-4,
        .mt-6.text-center {
            display: none !important;
        }

        /* Optimize for print */
        * {
            box-shadow: none !important;
            page-break-inside: avoid;
        }

        /* Details card print style */
        .bg-gray-50.rounded-2xl {
            border: 1px solid #ccc !important;
            background: white !important;
            padding: 15px !important;
            page-break-inside: avoid;
        }

        /* Text colors for print */
        .text-gray-900 {
            color: black !important;
        }

        .text-indigo-600 {
            color: black !important;
        }

        .text-2xl.font-extrabold.text-indigo-600 {
            font-size: 18px !important;
            color: black !important;
        }

        /* Remove animations */
        .animate-pulse {
            animation: none !important;
        }

        /* Page break settings */
        h1, h2, h3, p {
            page-break-after: avoid;
        }

        /* Ensure proper spacing */
        .mb-2 { margin-bottom: 4px !important; }
        .mb-4 { margin-bottom: 8px !important; }
        .mb-6 { margin-bottom: 12px !important; }
        .mb-8 { margin-bottom: 16px !important; }
    }
</style>

<script>
    // 1. Copy Invoice Function
    function copyInvoice(text) {
        navigator.clipboard.writeText(text).then(() => {
            const toast = document.getElementById('copy-toast');
            toast.classList.remove('translate-y-20', 'opacity-0');
            setTimeout(() => {
                toast.classList.add('translate-y-20', 'opacity-0');
            }, 2000);
        });
    }

    // 2. Simple Confetti Effect
    const canvas = document.getElementById('confetti-canvas');
    const ctx = canvas.getContext('2d');
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;

    const particles = [];
    const colors = ['#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe', '#00f2fe'];

    class Particle {
        constructor() {
            this.x = Math.random() * canvas.width;
            this.y = Math.random() * canvas.height - canvas.height;
            this.size = Math.random() * 8 + 4;
            this.speedY = Math.random() * 3 + 2;
            this.speedX = Math.random() * 2 - 1;
            this.color = colors[Math.floor(Math.random() * colors.length)];
            this.rotation = Math.random() * 360;
        }
        update() {
            this.y += this.speedY;
            this.x += this.speedX;
            this.rotation += 2;
            if (this.y > canvas.height) this.y = -10;
        }
        draw() {
            ctx.save();
            ctx.translate(this.x, this.y);
            ctx.rotate(this.rotation * Math.PI / 180);
            ctx.fillStyle = this.color;
            ctx.fillRect(-this.size / 2, -this.size / 2, this.size, this.size);
            ctx.restore();
        }
    }

    function initConfetti() {
        for (let i = 0; i < 100; i++) {
            particles.push(new Particle());
        }
    }

    function animateConfetti() {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        particles.forEach(p => {
            p.update();
            p.draw();
        });
        requestAnimationFrame(animateConfetti);
    }

    // Stop confetti after 5 seconds to save performance
    initConfetti();
    animateConfetti();
    setTimeout(() => {
        particles.length = 0;
        ctx.clearRect(0, 0, canvas.width, canvas.height);
    }, 5000);

    window.addEventListener('resize', () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    });
</script>
@endsection