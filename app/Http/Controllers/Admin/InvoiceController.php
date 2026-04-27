<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $query = Transaction::with(['items.product', 'cashier'])->latest();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('invoice', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        $invoices = $query->paginate(15);
        return view('admin.invoices.index', compact('invoices', 'search'));
    }

    public function show($invoice)
    {
        $transaction = Transaction::with(['items.product.category', 'cashier'])
            ->where('invoice', $invoice)
            ->firstOrFail();
            
        return view('admin.invoices.show', compact('transaction'));
    }
}