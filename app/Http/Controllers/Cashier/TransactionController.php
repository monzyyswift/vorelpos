<?php

namespace App\Http\Controllers\Cashier;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::whereDate('created_at', today())->latest();
        
        // Filter berdasarkan metode pembayaran dari sidebar
        if ($request->has('method')) {
            $query->where('payment_method', $request->method);
        }
        
        $transactions = $query->paginate(15);
        $method = $request->method;
        
        return view('cashier.transactions.index', compact('transactions', 'method'));
    }

    public function show($invoice)
    {
        $transaction = Transaction::with(['items.product', 'cashier'])
            ->where('invoice', $invoice)
            ->firstOrFail();

        return view('cashier.transactions.show', compact('transaction'));
    }
}