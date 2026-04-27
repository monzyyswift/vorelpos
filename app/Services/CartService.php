<?php

namespace App\Services;

use App\Livewire\Actions\BarcodeAction;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function get(): array 
    { 
        return Session::get('cart', []); 
    }

    public function add(array $product, int $qty = 1): void
    {
        $cart = $this->get();
        $id = $product['id'];
        
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = min($cart[$id]['qty'] + $qty, $cart[$id]['stock'] ?? 999);
        } else {
            $cart[$id] = array_merge($product, ['qty' => min($qty, $product['stock'] ?? 999)]);
        }
        
        Session::put('cart', $cart);
    }

    /**
     * Add product to cart by barcode
     */
    public function addByBarcode(string $barcode, int $qty = 1): array
    {
        // Validate barcode
        if (!BarcodeAction::isValidBarcode($barcode)) {
            return [
                'success' => false,
                'message' => 'Invalid barcode format',
                'product' => null
            ];
        }

        // Find product by barcode
        $product = BarcodeAction::findByBarcode($barcode);

        if (!$product) {
            return [
                'success' => false,
                'message' => "Product not found with barcode: {$barcode}",
                'product' => null
            ];
        }

        if (!$product->is_active) {
            return [
                'success' => false,
                'message' => "Product '{$product->name}' is inactive",
                'product' => null
            ];
        }

        if ($product->stock <= 0) {
            return [
                'success' => false,
                'message' => "Product '{$product->name}' is out of stock",
                'product' => null
            ];
        }

        // Add to cart
        $cartItem = [
            'id' => $product->id,
            'name' => $product->name,
            'sku' => $product->sku,
            'price' => $product->price,
            'stock' => $product->stock,
            'barcode' => $product->barcode,
            'image' => $product->image,
            'category_id' => $product->category_id,
        ];

        $this->add($cartItem, $qty);

        return [
            'success' => true,
            'message' => "Product '{$product->name}' added to cart",
            'product' => $product
        ];
    }

    public function update(int $id, int $qty): void
    {
        $cart = $this->get();
        if (!isset($cart[$id])) return;
        
        if ($qty <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['qty'] = min($qty, $cart[$id]['stock'] ?? 999);
        }
        
        Session::put('cart', $cart);
    }

    public function remove(int $id): void
    {
        $cart = $this->get();
        unset($cart[$id]);
        Session::put('cart', $cart);
    }

    public function clear(): void 
    { 
        Session::forget('cart'); 
    }

    public function count(): int 
    { 
        return array_sum(array_column($this->get(), 'qty')); 
    }

    public function total(): float 
    { 
        return array_reduce($this->get(), fn($c, $i) => $c + ($i['price'] * $i['qty']), 0); 
    }
}