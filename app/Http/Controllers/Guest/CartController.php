<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CartController extends Controller
{
    protected CartService $cart;

    public function __construct(CartService $cart) 
    { 
        $this->cart = $cart; 
    }

    public function index()
    {
        $cart = $this->cart->get();
        $total = $this->cart->total();

        return view('guest.cart', compact('cart', 'total'));
    }

    public function add(Request $request, int $productId): JsonResponse
    {
        try {
            $product = Product::findOrFail($productId);
            
            if ($product->stock <= 0) {
                return response()->json(['success' => false, 'error' => 'Stok produk habis'], 400);
            }

            $qty = $request->input('qty', 1);
            
            $this->cart->add([
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'stock' => $product->stock,
                'image' => $product->image,
            ], $qty);

            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan',
                'cart' => array_values($this->cart->get()),
                'count' => $this->cart->count(),
                'total' => $this->cart->total()
            ]);
            
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, int $productId): JsonResponse
    {
        try {
            $this->cart->update($productId, (int) $request->input('qty', 1));
            
            return response()->json([
                'success' => true,
                'cart' => array_values($this->cart->get()),
                'count' => $this->cart->count(),
                'total' => $this->cart->total()
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function remove(int $productId): JsonResponse
    {
        try {
            $this->cart->remove($productId);
            
            return response()->json([
                'success' => true,
                'cart' => array_values($this->cart->get()),
                'count' => $this->cart->count(),
                'total' => $this->cart->total()
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }

    public function clear(): JsonResponse
    {
        $this->cart->clear();
        return response()->json(['success' => true, 'cart' => [], 'count' => 0, 'total' => 0]);
    }

    public function sync(): JsonResponse
    {
        return response()->json([
            'cart' => array_values($this->cart->get()),
            'count' => $this->cart->count(),
            'total' => $this->cart->total()
        ]);
    }
}