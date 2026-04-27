<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'sku', 'price', 'stock', 'category_id', 'description', 'image', 'barcode', 'code', 'is_active'];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke tabel categories
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Generate barcode otomatis saat create produk
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->barcode)) {
                $model->barcode = $model->generateBarcode();
            }
        });
    }

    /**
     * Generate unique barcode (13 digit universal product code format)
     */
    public function generateBarcode()
    {
        $prefix = '6'; // Indonesia, bisa disesuaikan
        
        // Generate 12 random digits
        $randomPart = str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
        
        // Hitung check digit (Luhn algorithm)
        $digits = $prefix . substr($randomPart, 0, 11);
        $sum = 0;
        
        for ($i = 0; $i < 12; $i++) {
            $digit = (int)$digits[$i];
            if ($i % 2 == 0) {
                $digit *= 3;
            }
            $sum += $digit;
        }
        
        $checkDigit = (10 - ($sum % 10)) % 10;
        $barcode = $digits . $checkDigit;
        
        // Ensure barcode is unique
        if (self::where('barcode', $barcode)->exists()) {
            return $this->generateBarcode();
        }
        
        return $barcode;
    }
}