# Barcode System - Quick Reference Card

## 🔍 Finding Products

### By Barcode
```php
use App\Livewire\Actions\BarcodeAction;

$product = BarcodeAction::findByBarcode('1234567890128');
// Also searches: SKU, Product Code
```

### By Multiple Barcodes
```php
$products = BarcodeAction::findMultipleByBarcodes([
    '1234567890128',
    '9876543210123'
]);
```

## 🛒 Adding to Cart

### Via Barcode
```php
$cartService = app(\App\Services\CartService::class);
$result = $cartService->addByBarcode('1234567890128', 1);

if ($result['success']) {
    // $result['product'] - Product instance
    // $result['message'] - Success message
} else {
    // Handle error
}
```

### Via Product Object
```php
$cartService->add([
    'id' => $product->id,
    'name' => $product->name,
    'price' => $product->price,
    'stock' => $product->stock,
    'barcode' => $product->barcode,
], $qty);
```

## 📊 Validation

### Check Barcode Format
```php
BarcodeAction::isValidBarcode('1234567890128'); // true/false
// Accepts: 8-13 numeric digits
```

### Generate Barcode if Missing
```php
$barcode = BarcodeAction::generateBarcodeForProduct($product);
```

## 🔧 Bulk Operations

### Generate for All Products
```bash
php artisan product:generate-barcodes
php artisan product:generate-barcodes --force  # Overwrite
```

### Find Products Without Barcodes
```php
use App\Models\Product;

$products = Product::whereNull('barcode')->get();
foreach ($products as $product) {
    $product->update(['barcode' => $product->generateBarcode()]);
}
```

### Find Duplicate Barcodes
```php
use Illuminate\Support\Facades\DB;

DB::select("
    SELECT barcode, COUNT(*) as count 
    FROM products 
    GROUP BY barcode 
    HAVING count > 1
");
```

## 💾 Database Queries

### Count with/without Barcodes
```php
use App\Models\Product;

Product::whereNotNull('barcode')->count();
Product::whereNull('barcode')->count();
```

### Find by Barcode
```php
Product::where('barcode', '1234567890128')->first();
// Also try: where('sku', ...) or where('code', ...)
```

### Update Barcode
```php
$product->update(['barcode' => '1234567890128']);
```

## 📱 Livewire Usage

### In Blade Template
```blade
<livewire:barcode-input />
```

### In Livewire Component
```php
public function addViaBarcode()
{
    $service = app(\App\Services\CartService::class);
    $result = $service->addByBarcode($this->barcode);
    
    $this->dispatch('product-added', [
        'success' => $result['success'],
        'message' => $result['message']
    ]);
}
```

### Listen to Barcode Event
```php
// In Livewire component
#[On('barcode-scanned')]
public function handleBarcode($product)
{
    $this->addToCart($product);
}
```

## 🧪 Testing

### Test Page
```
http://localhost:8000/kasir/barcode-tester
```

### Manual Query
```php
// In tinker
php artisan tinker

$product = App\Models\Product::first();
dd($product->barcode);

// Test scanning
$service = app(App\Services\CartService::class);
$result = $service->addByBarcode($product->barcode);
dd($result);
```

## 📋 Common Errors & Solutions

| Error | Cause | Solution |
|-------|-------|----------|
| Invalid barcode format | Not 8-13 digits | Check input, verify scanner |
| Product not found | Barcode doesn't exist | Verify barcode in DB |
| Product is inactive | is_active = false | Activate product in admin |
| Out of stock | stock <= 0 | Check inventory |
| Duplicate barcode | Multiple products, same barcode | Regenerate with --force |

## ⚙️ Configuration

### Barcode Prefix (EAN13)
In `Product::generateBarcode()`:
```php
$prefix = '6'; // Change for different country
```

### Validation Rules
In `CartService::addByBarcode()`:
- Format: 8-13 numeric digits only
- Must find product in database
- Must be active (`is_active = true`)
- Must have stock (`stock > 0`)

## 🔗 File Locations

| Component | Location |
|-----------|----------|
| BarcodeAction | `app/Livewire/Actions/BarcodeAction.php` |
| CartService | `app/Services/CartService.php` |
| BarcodeInput | `app/Livewire/BarcodeInput.php` |
| BarcodeTester | `app/Livewire/Pages/BarcodeTester.php` |
| Generate Command | `app/Console/Commands/GenerateProductBarcodes.php` |
| Product Model | `app/Models/Product.php` |
| Migration | `database/migrations/2026_04_13_*_add_barcode...` |

## 📚 Complete Docs

- **Full Documentation:** `BARCODE_SYSTEM.md`
- **Integration Guide:** `BARCODE_INTEGRATION_GUIDE.md`
- **This Reference:** `BARCODE_QUICK_REFERENCE.md`

## 🎯 Quick Commands

```bash
# Generate barcodes
php artisan product:generate-barcodes

# Regenerate all
php artisan product:generate-barcodes --force

# Clear cache
php artisan cache:clear

# Run tests
php artisan test

# Debug with tinker
php artisan tinker
```

---

**Version:** 1.0.0  
**Last Updated:** 2026-04-13
