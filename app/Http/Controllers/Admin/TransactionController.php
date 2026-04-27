<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['items.product', 'cashier'])
            ->latest()
            ->paginate(15);
        
        return view('admin.transactions.index', compact('transactions'));
    }

    public function show($invoice)
    {
        $transaction = Transaction::with(['items.product.category', 'cashier'])
            ->where('invoice', $invoice)
            ->firstOrFail();
        
        return view('admin.transactions.show', compact('transaction'));
    }
}