<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class KasirController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function index()
    {
        $categories = Category::all();
        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'sku', 'price', 'stock', 'image', 'category_id']);
        
        return view('kasir.pos', compact('categories', 'products'));
    }
}