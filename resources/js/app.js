import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;

// Registrar o componente catalogApp ANTES de inicializar Alpine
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
    
    closeModal() {
        this.modalOpen = false;
        // Reset modal data to prevent stale data
        this.modalId = 0;
        this.modalName = '';
        this.modalPrice = 0;
        this.modalStock = 0;
        this.modalImg = '';
        this.modalDescription = '';
        this.modalCategory = '';
        this.modalQty = 1;
    },
    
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
                if (typeof showCartAddedToast === 'function') {
                    showCartAddedToast();
                }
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

Alpine.data('authSliding', (initialIsLogin = true) => ({
    isLogin: initialIsLogin === true || initialIsLogin === 'true',
    showPasswordLogin: false,
    showPasswordReg: false,
    showConfirmPassword: false,
    strengthPercent: 0,
    strengthLabel: 'Kekuatan password: belum diisi',
    strengthColor: 'bg-slate-300',
    strengthTextColor: 'text-slate-500',
    rules: {
        minLength: false,
        firstUpper: false,
        lowerAndNumber: false,
    },
    onPasswordInput(value) {
        this.rules.minLength = value.length >= 8;
        this.rules.firstUpper = /^[A-Z]/.test(value);
        this.rules.lowerAndNumber = /[a-z]/.test(value) && /\d/.test(value);

        const score = [this.rules.minLength, this.rules.firstUpper, this.rules.lowerAndNumber].filter(Boolean).length;
        this.strengthPercent = score === 0 ? 0 : score * 33.33;

        if (score <= 1) {
            this.strengthLabel = 'Kekuatan password: lemah';
            this.strengthColor = 'bg-red-500';
            this.strengthTextColor = 'text-red-500';
            return;
        }
        if (score === 2) {
            this.strengthLabel = 'Kekuatan password: sedang';
            this.strengthColor = 'bg-amber-500';
            this.strengthTextColor = 'text-amber-500';
            return;
        }
        this.strengthLabel = 'Kekuatan password: kuat';
        this.strengthColor = 'bg-emerald-500';
        this.strengthTextColor = 'text-emerald-500';
    },
}));

// Iniciar Alpine com componente já registrado
Alpine.start();
