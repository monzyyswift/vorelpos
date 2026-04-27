<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Transaksi hari ini (Urutkan terbaru)
        $todayTransactions = Transaction::whereDate('created_at', today())
            ->latest()
            ->take(5)
            ->get();

        // Statistik
        $totalSalesToday = Transaction::whereDate('created_at', today())->sum('total');
        $countTransactionsToday = Transaction::whereDate('created_at', today())->count();

        // Stok Menipis (< 5)
        $lowStockProducts = Product::where('stock', '<', 5)->get();

        return view('cashier.dashboard', compact(
            'todayTransactions', 
            'totalSalesToday', 
            'countTransactionsToday', 
            'lowStockProducts'
        ));
    }
}