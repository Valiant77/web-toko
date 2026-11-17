<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Product;

class CashierController
{
    public function index()
    {
        $stall = auth()->user()->merchant->stall;
        $products = $stall->products;
        $transaction = Transaction::firstOrCreate(
            [
                'stall_id' => $stall->id,
                'status' => 'pending',
            ],
            [
                'total' => 0,
            ]
        );

        $cart = session("cart.$transaction->id", []);

        return view('merchant.cashier', [
            'stall' => $stall,
            'products' => $products,
            'transaction' => $transaction,
            'cart' => $cart
        ]);
    }

    public function addToCart(Request $request, Transaction $transaction)
    {
        $cart = session("cart.$transaction->id", []);
        $id = $request->product_id;

        if (isset($cart[$id])) {
            $cart[$id]++;
        } else {
            $cart[$id] = 1;
        }

        session(["cart.$transaction->id" => $cart]);

        return back();
    }
    public function takeFromCart(Request $request, Transaction $transaction)
    {
        $cart = session("cart.$transaction->id", []);
        $id = $request->product_id;
        
        if ($cart[$id] === 1) {
            unset($cart[$id]);
        }
        else {
            $cart[$id]--;
        }

        session(["cart.$transaction->id" => $cart]);

        return back();
    }
    public function removeFromCart(Request $request, Transaction $transaction)
    {
        $cart = session("cart.$transaction->id", []);
        $id = $request->product_id;
        
        unset($cart[$id]);

        session(["cart.$transaction->id" => $cart]);

        return back();
    }

    public function checkout(Transaction $transaction)
    {
        $cart = session("cart.$transaction->id", []);

        if (empty($cart)) {
            return back()->with('error', 'Cart is empty.');
        }

        $stall = auth()->user()->merchant->stall;
        $total = 0;

        foreach ($cart as $productId => $qty) {
            $product = $stall->products()->find($productId);
            if (!$product) {
                continue; // product no longer exists or doesn't belong to stall
            }
            $lineTotal = $product->price * $qty;
            $transaction->items()->create([
                'product_id' => $product->id,
                'quantity' => $qty,
                'price' => $product->price,
            ]);
            $total += $lineTotal;
        }

        $total += $total * 0.11;

        $transaction->update([
            'total' => $total,
            'status' => 'paid',
            'paid_at' => now(),
        ]);

        session()->forget("cart.$transaction->id");

        return redirect()
            ->route('merchant.cashier')
            ->with('success', 'Transaction completed.');
    }
    
}
