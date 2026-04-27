# ✅ Fix: Kasir Redirect to POS Dashboard

## Problem
Ketika kasir login, selalu masuk ke halaman admin dashboard padahal seharusnya masuk ke halaman kasir/POS.

## Root Cause
Ada ketidakkonsistenan dalam penggunaan role checking:

1. **Database**: User memiliki kolom `role` dengan nilai 'admin' atau 'kasir'
2. **Legacy Code**: Beberapa file masih menggunakan `hasRole()` dari Spatie Permission package
3. **Issue**: `hasRole('kasir')` gagal karena Spatie roles tidak di-setup, sehingga default redirect ke admin

## Files That Were Fixed

### 1. ✅ app/Livewire/pages/auth/login.php
**Problem**: Menggunakan `hasRole()` yang tidak konsisten
```php
// BEFORE (SALAH)
if ($user->hasRole('admin')) { ... }
elseif ($user->hasRole('kasir')) { ... }

// AFTER (BENAR)
if ($user->role === 'admin') { ... }
elseif ($user->role === 'kasir') { ... }
```

### 2. ✅ app/Http/Controllers/Guest/CatalogController.php
**Problem**: Home redirect juga menggunakan `hasRole()`
```php
// BEFORE
if (auth()->user()->hasRole('admin')) { ... }
if (auth()->user()->hasRole('kasir')) { ... }

// AFTER
if ($user->role === 'admin') { ... }
if ($user->role === 'kasir') { ... }
```

### 3. ✅ app/Http/Middleware/EnsureRole.php
**Problem**: Middleware juga menggunakan `hasRole()` yang tidak konsisten dengan LoginController
```php
// BEFORE
if (!$request->user()->hasRole($role)) { abort(403); }

// AFTER
if ($request->user()->role !== $role) { 
    // Smart redirect jika kasir coba akses admin
    if ($request->user()->role === 'kasir') {
        return redirect()->route('kasir.dashboard');
    }
    abort(403);
}
```

### 4. ✅ app/Http/Controllers/Auth/LoginController.php
**Enhancement**: Tambah logging untuk debug flow
- Sudah benar menggunakan direct column check `$user->role === 'kasir'`
- Ditambah logging untuk verify redirect logic

### 5. ✅ routes/web.php
**Improvements**:
- Dashboard redirect juga updated ke direct column check
- Tambah barcode routes ke kasir middleware

## How It Works Now

### Login Flow untuk Kasir:
```
1. User login di form/Livewire
2. Auth::attempt() cek credentials ✓
3. Cek $user->role === 'kasir' ✓
4. Redirect ke route('kasir.dashboard') ✓
5. Middleware 'role:kasir' validate ✓
6. Access to /kasir routes allowed ✓
7. View 'cashier.dashboard' ditampilkan ✓
```

### Route Protection:
```
- /admin/* → hanya role 'admin'
- /kasir/*  → hanya role 'kasir'
- /        → public
```

## Testing

### Verify Kasir Login:
1. Login dengan akun kasir
2. Seharusnya masuk ke: `http://localhost:8000/kasir`
3. Lihat cashier dashboard (bukan admin dashboard)

### Verify Admin Login:
1. Login dengan akun admin
2. Seharusnya masuk ke: `http://localhost:8000/admin`
3. Lihat admin dashboard

### Verify Route Protection:
- Kasir tidak bisa akses `/admin/*` → auto-redirect ke `/kasir`
- Admin tidak bisa akses `/kasir` role check → error

## Database Check

User role di `users.role` column:
- 'admin' untuk administrator
- 'kasir' untuk cashier/POS operator
- Default value: 'kasir'

## What Changed in Code

**Total files modified: 5**

| File | Change | Status |
|------|--------|--------|
| Livewire login | hasRole() → direct check | ✅ |
| CatalogController | hasRole() → direct check | ✅ |
| EnsureRole middleware | hasRole() → direct check + smart redirect | ✅ |
| LoginController | Enhanced with logging | ✅ |
| web.php | Dashboard redirect & barcode routes | ✅ |

## Backward Compatibility

✅ **Fully backward compatible**
- Tidak ada breaking changes
- Database schema tidak berubah
- Hanya logic yang di-fix

## Next Steps ✓

Kasir sekarang akan:
1. ✅ Login successfully
2. ✅ Redirect ke /kasir dashboard
3. ✅ Access semua /kasir/* routes
4. ✅ Blocked dari /admin/* routes

---

**Status**: ✅ FIXED
**Date**: April 14, 2026
