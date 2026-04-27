<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Product;

class StockController extends Controller
{
    public function index()
    {
        $lowStockProducts = Product::where('stock', '<', 5)->orderBy('stock', 'asc')->get();
        return view('cashier.stock.alert', compact('lowStockProducts'));
    }
}