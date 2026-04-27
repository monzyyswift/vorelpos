# Barcode System Documentation

## Overview
Comprehensive barcode scanning system terintegrasi untuk vorelpos POS dengan support untuk EAN13 barcodes setiap produk.

## Features

### 1. **Automatic Barcode Generation**
- Setiap produk otomatis mendapat barcode unik saat dibuat
- Format: EAN13 (13 digit universal product code)
- Checksum calculation menggunakan Luhn algorithm
- Barcode tersimpan di database untuk future reference

### 2. **Manual Barcode Generation**
- Command line tool untuk generate barcode existing products
```bash
php artisan product:generate-barcodes
php artisan product:generate-barcodes --force  # Overwrite existing
```

### 3. **Barcode Scanning**
- BarcodeInput Livewire component untuk scan barcodes
- Support untuk scanner hardware dan manual input
- Validasi format barcode (8-13 digit numeric)

### 4. **Product Lookup by Barcode**
- Find product by barcode
- Fallback ke SKU dan product code
- Active/stock validation

## Database Schema

### Products Table
```sql
ALTER TABLE products ADD COLUMN barcode VARCHAR(13) UNIQUE NULLABLE;
ALTER TABLE products ADD COLUMN code VARCHAR(50) NULLABLE;
```

### Transaction Items Table
```sql
ALTER TABLE transaction_items ADD COLUMN barcode_scanned VARCHAR(13) NULLABLE;
```

## API Reference

### BarcodeAction Class

#### `findByBarcode(string $barcode): ?Product`
Find product by barcode, SKU, or product code
```php
$product = BarcodeAction::findByBarcode('1234567890128');
```

#### `findMultipleByBarcodes(array $barcodes): Collection`
Find multiple products by array of barcodes
```php
$products = BarcodeAction::findMultipleByBarcodes(['1234567890128', '9876543210123']);
```

#### `isValidBarcode(string $barcode): bool`
Validate barcode format (8-13 numeric digits)
```php
if (BarcodeAction::isValidBarcode($barcode)) {
    // Process barcode
}
```

#### `generateBarcodeForProduct(Product $product): string`
Generate barcode untuk product yang belum punya
```php
$barcode = BarcodeAction::generateBarcodeForProduct($product);
```

### CartService Enhancements

#### `addByBarcode(string $barcode, int $qty = 1): array`
Add product ke cart via barcode scanning
```php
$result = app(CartService::class)->addByBarcode('1234567890128', 1);

// Response:
[
    'success' => true/false,
    'message' => 'Product added to cart',
    'product' => Product instance
]
```

## Livewire Components

### BarcodeInput Component
Location: `app/Livewire/BarcodeInput.php`
View: `resources/views/livewire/barcode-input.blade.php`

**Features:**
- Real-time barcode input
- Product information display
- Stock validation
- Error handling

**Usage:**
```blade
<livewire:barcode-input />
```

### BarcodeTester Page
Location: `app/Livewire/Pages/BarcodeTester.php`
Route: `/kasir/barcode-tester`

**Features:**
- Test barcode scanning
- Product lookup
- Scan history (session-based)
- Product details display

## POS Integration

### Adding Products via Barcode
```php
// In your POS checkout component
$cartService = app(CartService::class);
$result = $cartService->addByBarcode($barcode, $quantity);

if ($result['success']) {
    $this->dispatch('product-added', $result['product']);
} else {
    $this->error = $result['message'];
}
```

## EAN13 Barcode Format

### Structure
```
[Country][Manufacturer][Product][Checksum]
  2 digs     5 digs      5 digs    1 dig
Total: 12 digits + checksum = 13 digits
```

### Checksum Calculation (Luhn Algorithm)
1. Sum all digits at odd positions (1,3,5...) × 1
2. Sum all digits at even positions (2,4,6...) × 3
3. Total = sum1 + sum2
4. Checksum = (10 - (total % 10)) % 10

### Example
```
Barcode: 5901234123457
Breakdown:
- Country: 59 (Greece)
- Manufacturer: 01234
- Product: 12345
- Checksum: 7
```

## Configuration

### Barcode Prefix (Optional)
Default prefix untuk generated barcodes: '6' (Indonesia)
Di-set dalam `Product::generateBarcode()`:
```php
$prefix = '6'; // Change this untuk different country
```

## Testing

### Test Barcode Scanner
1. Go to: `http://localhost:8000/kasir/barcode-tester`
2. Scan barcode atau enter manually
3. Product details akan ditampilkan

### Generate Barcodes untuk Sample Products
```bash
php artisan product:generate-barcodes
```

## Troubleshooting

### Barcode Not Found
- Check product exists dalam database
- Verify barcode format (13 digits)
- Check product `is_active` (must be true)
- Check stock > 0

### Duplicate Barcode
- Barcode field has UNIQUE constraint
- Automatic retry logic dalam `generateBarcode()`
- Manual override dengan `--force` flag pada command

### Scanner Not Working
- Ensure scanner configured sebagai keyboard input
- Check barcode format compatibility (EAN13)
- Test manual input terlebih dahulu

## Future Enhancements

- [ ] Support QR codes
- [ ] Barcode batch import/export
- [ ] Barcode label printing
- [ ] Barcode usage analytics
- [ ] Multiple barcode per product
- [ ] Barcode expiration tracking

## Files Modified/Created

### New Files
- `app/Console/Commands/GenerateProductBarcodes.php` - Command untuk generate barcodes
- `app/Livewire/Actions/BarcodeAction.php` - Business logic untuk barcode operations
- `app/Livewire/Forms/BarcodeInput.php` - Form model untuk barcode input
- `app/Livewire/BarcodeInput.php` - Livewire component untuk barcode input
- `app/Livewire/Pages/BarcodeTester.php` - Page untuk test barcode scanner
- `resources/views/livewire/barcode-input.blade.php` - View untuk barcode input
- `resources/views/livewire/pages/barcode-tester.blade.php` - View untuk barcode tester
- `database/migrations/2026_04_13_065454_add_barcode_to_products_table.php` - Database migration

### Modified Files
- `app/Models/Product.php` - Added barcode generation logic
- `app/Models/TransactionItem.php` - Added barcode_scanned field
- `app/Services/CartService.php` - Added `addByBarcode()` method
- `routes/kasir.php` - Added barcode-tester route

## Quick Start

1. **Generate barcodes untuk products:**
   ```bash
   php artisan product:generate-barcodes
   ```

2. **Test barcode scanner:**
   Navigate ke: `http://localhost:8000/kasir/barcode-tester`

3. **Integrate ke POS:**
   ```php
   $result = $cartService->addByBarcode('1234567890128');
   if ($result['success']) {
       // Product added to cart
   }
   ```

4. **Print barcodes:**
   Get barcode dari `$product->barcode` dan render with barcode library

## Support

Untuk bantuan atau bug report, hubungi development team.
