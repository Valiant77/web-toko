<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MerchantController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $merchant = auth()->user()->merchant;
        if (!$merchant->stall) {
            return view('merchant.dashboard', ['merchant' => $merchant]);
        }
        
        $dailyTransactions = Transaction::where('stall_id', $merchant->stall->id)
        ->where('status', 'paid')
        ->whereDate('updated_at', today())
        ->get();
        $weeklyTransactions = Transaction::where('stall_id', $merchant->stall->id)
        ->where('status', 'paid')
        ->whereBetween('updated_at', [now()->startOfWeek(), now()->endOfWeek()])
        ->get();
        $productSales = TransactionItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
        ->join('transactions', 'transaction_items.transaction_id', '=', 'transactions.id')
        ->where('transactions.stall_id', $merchant->stall->id)
        ->where('transactions.status', 'paid')
        ->groupBy('product_id')
        ->with('product')
        ->get();

        $revenueByDay = $weeklyTransactions->groupBy(function ($transaction) {
            return $transaction->updated_at->format('D');
        });
        $revenueData = $revenueByDay->map(function ($transactions) {
            return $transactions->sum('total');
        })->values();

        return view('merchant.dashboard', [
            'merchant' => $merchant,
            'dailyTransactions' => $dailyTransactions,
            'weeklyTransactions' => $weeklyTransactions,    
            'productChartData' => [
                'labels' => $productSales->pluck('product.name'),
                'data' => $productSales->pluck('total_sold')
            ],
            'revenueChartData' => [
                'labels' => $revenueByDay->keys()->values(),
                'data' => $revenueData
            ]
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function profile(Merchant $merchant)
    {
        $user = auth()->user();
        return view('merchant.profile', [
            'user' => auth()->user(),
            'merchant' => auth()->user()->merchant,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Merchant $merchant)
    {
        return view('merchant.form', [
            'user' => auth()->user(),
            'merchant' => auth()->user()->merchant,
            'formType' => 'merchant'
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $user = auth()->user();
        $merchant = $user->merchant;

        DB::transaction(function () use ($request, $user, $merchant) {
            $userData = [
                'username' => $request->username,
                'email' => $request->email
            ];
            $merchant->update([
                'name' => $request->name,
                'phone' => $request->phone
            ]);

            if ($request->hasFile('profile_picture')) {
                if ($user->profile_picture) {
                    Storage::disk('public')->delete($user->profile_picture);
                }
                $userData['profile_picture'] = $request->file('profile_picture')->store('profile_picture', 'public');
            }
            $user->update($userData);
        });

        return redirect()->route('merchant')->with('success', 'Merchant data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Merchant $merchant)
    {
        //
    }
}
