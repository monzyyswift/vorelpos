<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        if (empty($cart)) return redirect()->route('home')->with('error', 'Keranjang kosong.');
        return view('guest.checkout', compact('cart'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'customer_email' => 'required|email',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'payment_method' => 'required|in:cash,qris',
        ]);

        $cart = session('cart', []);
        if (empty($cart)) return back()->with('error', 'Keranjang kosong.');

        try {
            return DB::transaction(function() use($request, $cart) {
                $items = []; $total = 0;

                foreach($cart as $item) {
                    $product = Product::where('id', $item['id'])->lockForUpdate()->first();
                    if (!$product) throw new \Exception("Produk {$item['name']} tidak ditemukan");
                    if ($product->stock < $item['qty']) throw new \Exception("Stok {$product->name} tidak cukup");

                    $subtotal = $product->price * $item['qty'];
                    $total += $subtotal;
                    $items[] = ['product' => $product, 'qty' => $item['qty'], 'price' => $product->price, 'subtotal' => $subtotal];
                }

                $invoice = 'VRL-' . strtoupper(Str::random(8)) . '-' . now()->format('YmdHis');
                $transaction = Transaction::create([
                    'invoice' => $invoice, 'user_id' => null, 'cashier_id' => null, 'shift_id' => null,
                    'customer_email' => $request->customer_email, 'customer_address' => $request->customer_address,
                    'payment_method' => $request->payment_method, 'status' => 'paid',
                    'subtotal' => $total, 'discount' => 0, 'total' => $total, 'amount_paid' => $total, 'change' => 0,
                ]);

                foreach($items as $item) {
                    TransactionItem::create([
                        'transaction_id' => $transaction->id, 'product_id' => $item['product']->id,
                        'quantity' => $item['qty'], 'unit_price' => $item['price'], 'subtotal' => $item['subtotal'],
                    ]);
                    $item['product']->decrement('stock', $item['qty']);
                }

                session()->forget('cart');
                return redirect()->route('checkout.success', $transaction->invoice);
            });
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function success($invoice)
    {
        $transaction = Transaction::with('items.product.category')->where('invoice', $invoice)->firstOrFail();
        return view('guest.success', compact('transaction'));
    }

    public function printReceipt($invoice)
    {
        $transaction = Transaction::with('items.product')->where('invoice', $invoice)->firstOrFail();
        return view('guest.success-print', compact('transaction'));
    }
}