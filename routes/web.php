<?php

use App\Http\Controllers\Guest\CatalogController;
use App\Http\Controllers\Guest\CartController;
use App\Http\Controllers\Guest\CheckoutController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Auth\LoginController; // ← Tambahkan ini
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ProfileController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// ── PUBLIC ROUTES (No Auth Required) ──
Route::get('/', [CatalogController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'catalog'])->name('catalog');
Route::get('/product/{id}', [CatalogController::class, 'show'])->name('product.show');

// ── AUTH ROUTES: Login & Register (PUBLIC) ──
Route::middleware('guest')->group(function () {
    Route::get('/register', function () {
        return view('auth.auth', ['authMode' => 'register']);
    })->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');

    Route::get('/login', function () {
        return view('auth.auth', ['authMode' => 'login']);
    })->name('login');
    
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
    
    // Forgot Password
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
    
    Route::post('/forgot-password', function () {
        // Implementasi reset password nanti
        return back()->with('status', 'Link reset password telah dikirim');
    })->name('password.email');
});

// ── LOGOUT ROUTE (Butuh Auth) ──
Route::post('/logout', function () {
    auth()->logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('home');
})->middleware('auth')->name('logout');

// ── DASHBOARD REDIRECT (Butuh Auth) ──
Route::get('/dashboard', function () {
    $user = auth()->user();
    
    if ($user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    if ($user->role === 'kasir') {
        return redirect()->route('kasir.dashboard');
    }
    
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ── CART ROUTES ──
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{id}', [CartController::class, 'add'])->name('add');
    Route::post('/update/{id}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{id}', [CartController::class, 'remove'])->name('remove');
    Route::post('/clear', [CartController::class, 'clear'])->name('clear');
    Route::post('/api/sync', [CartController::class, 'sync'])->name('api.sync');
});

// ── CHECKOUT ROUTES ──
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success/{invoice}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/checkout/print/{invoice}', [CheckoutController::class, 'printReceipt'])->name('checkout.print');

// ── API ──
Route::get('/api/products', function () {
    $query = Product::with('category')->where('is_active', true);
    if (request('filter') && request('filter') !== 'all') {
        $query->where('category_id', request('filter'));
    }
    if (request('search')) {
        $query->where('name', 'like', '%' . request('search') . '%');
    }
    return $query->get(['id', 'name', 'sku', 'price', 'stock', 'image']);
});

// ── PROFILE ROUTES (Admin/Kasir saja) ──
Route::middleware(['auth', 'role:admin|kasir'])->group(function () {
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password');
});

// ── PROFILE ROUTES (Pembeli) ──
Route::middleware(['auth', 'role:pembeli'])->group(function () {
    Route::get('/user/profile', [ProfileController::class, 'userProfile'])->name('user.profile');
    Route::put('/user/profile', [ProfileController::class, 'updateUserProfile'])->name('user.profile.update');
    Route::put('/user/profile/password', [ProfileController::class, 'updateUserPassword'])->name('user.profile.password');
});

// ── ADMIN ROUTES (Butuh Auth + Role Admin) ──
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    require __DIR__.'/admin.php';
    
    Route::get('/transactions', [App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{invoice}', [App\Http\Controllers\Admin\TransactionController::class, 'show'])->name('transactions.show');

    // Reports Routes
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');

    // Invoice Routes
    Route::get('/invoices', [App\Http\Controllers\Admin\InvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/invoices/{invoice}', [App\Http\Controllers\Admin\InvoiceController::class, 'show'])->name('invoices.show');

    // Schedule Routes
    Route::get('/schedules', [App\Http\Controllers\Admin\ScheduleController::class, 'index'])->name('schedules.index');
    Route::post('/schedules', [App\Http\Controllers\Admin\ScheduleController::class, 'store'])->name('schedules.store');
    Route::delete('/schedules/{id}', [App\Http\Controllers\Admin\ScheduleController::class, 'destroy'])->name('schedules.destroy');

    // API untuk grafik penjualan
    Route::get('/api/sales-data', [App\Http\Controllers\Admin\DashboardController::class, 'getSalesData'])
        ->name('api.sales-data');
});

// ── KASIR ROUTES (Butuh Auth + Role Kasir) ──
Route::middleware(['auth', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    
    // Dashboard Utama
    Route::get('/', [App\Http\Controllers\Cashier\DashboardController::class, 'index'])->name('dashboard');
    
    // History Transaksi
    Route::get('/transactions', [App\Http\Controllers\Cashier\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{invoice}', [App\Http\Controllers\Cashier\TransactionController::class, 'show'])->name('transactions.show');
    
    // Notifikasi Stok Menipis
    Route::get('/low-stock', [App\Http\Controllers\Cashier\StockController::class, 'index'])->name('stock.alert');
    
    // Profile Routes
    Route::get('/profile', [App\Http\Controllers\Cashier\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\Cashier\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\Cashier\ProfileController::class, 'updatePassword'])->name('profile.update-password');
    
    // Barcode Routes
    Route::get('/barcode-tester', \App\Livewire\Pages\BarcodeTester::class)->name('barcode-tester');
    
    // ⚠️ JANGAN TARUH LOGIN DI SINI! Login sudah di public routes di atas.
});