<?php

namespace App\Livewire\Actions;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class BarcodeAction
{
    /**
     * Find product by barcode
     */
    public static function findByBarcode(string $barcode): ?Product
    {
        return Product::where('barcode', $barcode)
            ->orWhere('code', $barcode)
            ->orWhere('sku', $barcode)
            ->first();
    }

    /**
     * Find multiple products by barcodes
     */
    public static function findMultipleByBarcodes(array $barcodes): Collection
    {
        return Product::whereIn('barcode', $barcodes)
            ->orWhereIn('code', $barcodes)
            ->orWhereIn('sku', $barcodes)
            ->get();
    }

    /**
     * Validate barcode format
     */
    public static function isValidBarcode(string $barcode): bool
    {
        // Basic validation: barcode should be numeric and between 8-13 characters
        return preg_match('/^\d{8,13}$/', $barcode) === 1;
    }

    /**
     * Generate barcode if product doesn't have one
     */
    public static function generateBarcodeForProduct(Product $product): string
    {
        if (!$product->barcode) {
            $product->update(['barcode' => $product->generateBarcode()]);
        }

        return $product->barcode;
    }
}
