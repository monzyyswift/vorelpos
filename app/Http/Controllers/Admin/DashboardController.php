<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{

    public function getSalesData(Request $request)
    {
        $period = $request->get('period', 'day'); // day, month, year
        
        if ($period === 'day') {
            // Data per hari (7 hari terakhir)
            $salesData = Transaction::selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as count')
                ->whereDate('created_at', '>=', now()->subDays(7))
                ->groupBy('date')
                ->orderBy('date')
                ->get();
                
            return response()->json([
                'labels' => $salesData->pluck('date')->map(function($date) {
                    return \Carbon\Carbon::parse($date)->format('d M');
                }),
                'totals' => $salesData->pluck('total'),
                'counts' => $salesData->pluck('count')
            ]);
            
        } elseif ($period === 'month') {
            // Data per bulan (6 bulan terakhir)
            $salesData = Transaction::selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total) as total, COUNT(*) as count')
                ->whereDate('created_at', '>=', now()->subMonths(6))
                ->groupBy('month')
                ->orderBy('month')
                ->get();
                
            return response()->json([
                'labels' => $salesData->pluck('month')->map(function($month) {
                    return \Carbon\Carbon::createFromFormat('Y-m', $month)->format('M Y');
                }),
                'totals' => $salesData->pluck('total'),
                'counts' => $salesData->pluck('count')
            ]);
            
        } else {
            // Data per tahun (5 tahun terakhir)
            $salesData = Transaction::selectRaw('YEAR(created_at) as year, SUM(total) as total, COUNT(*) as count')
                ->whereYear('created_at', '>=', now()->subYears(5))
                ->groupBy('year')
                ->orderBy('year')
                ->get();
                
            return response()->json([
                'labels' => $salesData->pluck('year'),
                'totals' => $salesData->pluck('total'),
                'counts' => $salesData->pluck('count')
            ]);
        }
    }

    public function index()
    {
        $today = now()->startOfDay();
        $yesterday = now()->subDay()->startOfDay();
        
        // 1. Penjualan Hari Ini & Kemarin
        $todaySales = Transaction::whereDate('created_at', $today)->sum('total');
        $yesterdaySales = Transaction::whereDate('created_at', $yesterday)->sum('total');
        
        // Hitung Persentase Perubahan
        if ($yesterdaySales > 0) {
            $percentageChange = (($todaySales - $yesterdaySales) / $yesterdaySales) * 100;
        } elseif ($todaySales > 0) {
            $percentageChange = 100; // Kemarin 0, hari ini ada = +100%
        } else {
            $percentageChange = 0; // Keduanya 0
        }
        
        $totalTransactions = Transaction::count();
        $totalKasir = User::where('role', 'kasir')->count();
        $totalPembeli = User::where('role', 'pembeli')->count();
        $lowStockCount = Product::where('stock', '<', 5)->count();

        // 2. Total Produk Terjual (Hari Ini)
        $totalProductsSoldToday = TransactionItem::whereHas('transaction', function($q) use ($today) {
            $q->whereDate('created_at', $today);
        })->sum('quantity');

        // 3. Jumlah Produk di Katalog
        $totalProducts = Product::count();

        // 4. Produk Terlaris (Top 5)
        $bestSellingProducts = Product::select('products.name', 'products.image', 'products.sku', 
                                      DB::raw('SUM(transaction_items.quantity) as sold_count'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->groupBy('products.id', 'products.name', 'products.image', 'products.sku')
            ->orderByDesc('sold_count')
            ->take(5)
            ->get();

        // 5. Stok Terkecil (Top 5 Kritis)
        $lowestStockProducts = Product::with('category')
            ->where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // Data transaksi terbaru untuk tabel
        $recentTransactions = Transaction::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'todaySales',
            'yesterdaySales',
            'percentageChange',
            'totalTransactions',
            'totalKasir',
            'totalPembeli',
            'lowStockCount',
            'totalProductsSoldToday',
            'totalProducts',
            'bestSellingProducts',
            'lowestStockProducts',
            'recentTransactions'
        ));
    }
}