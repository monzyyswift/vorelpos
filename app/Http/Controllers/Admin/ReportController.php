<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Default: 30 hari terakhir
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Query dasar
        $query = Transaction::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        // Stats
        $totalSales = $query->sum('total');
        $totalTransactions = (clone $query)->count();
        $avgTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;
        
        // Metode pembayaran breakdown
        $paymentMethods = Transaction::selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('payment_method')
            ->get();
        
        // Top 10 Produk Terlaris
        $topProducts = Product::select('products.name', 'products.sku', DB::raw('SUM(transaction_items.quantity) as sold, SUM(transaction_items.subtotal) as revenue'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('sold')
            ->take(10)
            ->get();
        
        // Grafik data per hari untuk periode yang dipilih
        $dailySales = Transaction::selectRaw('DATE(created_at) as date, SUM(total) as total, COUNT(*) as count')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return view('admin.reports.index', compact(
            'totalSales', 'totalTransactions', 'avgTransaction', 
            'paymentMethods', 'topProducts', 'dailySales',
            'startDate', 'endDate'
        ));
    }
    
    public function export(Request $request)
    {
        // Get dates from request
        $startDate = $request->get('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->format('Y-m-d'));
        
        // Get data untuk laporan
        $query = Transaction::whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
        
        $totalSales = $query->sum('total');
        $totalTransactions = (clone $query)->count();
        $avgTransaction = $totalTransactions > 0 ? $totalSales / $totalTransactions : 0;
        
        $paymentMethods = Transaction::selectRaw('payment_method, COUNT(*) as count, SUM(total) as total')
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('payment_method')
            ->get();
        
        $topProducts = Product::select('products.name', 'products.sku', DB::raw('SUM(transaction_items.quantity) as sold, SUM(transaction_items.subtotal) as revenue'))
            ->join('transaction_items', 'products.id', '=', 'transaction_items.product_id')
            ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderByDesc('sold')
            ->take(10)
            ->get();
        
        $data = [
            'title' => 'Laporan Penjualan vorelpos',
            'startDate' => $startDate,
            'endDate' => $endDate,
            'totalSales' => $totalSales,
            'totalTransactions' => $totalTransactions,
            'avgTransaction' => $avgTransaction,
            'paymentMethods' => $paymentMethods,
            'topProducts' => $topProducts,
            'generatedDate' => now()->format('d F Y H:i'),
            'generatedBy' => auth()->user()->name,
        ];
        
        // Return HTML view dengan headers untuk PDF
        return view('admin.reports.pdf-export', $data);
    }
}