<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Merchant;
use App\Models\Stall;

class AdminController
{
    public function index()
    {
        $latestMerchants = Merchant::with('user')->latest()->take(5)->get();
        $latestStalls = Stall::with('merchant')->latest()->take(5)->get();
        // dd([
        //     'merchantCount' => Merchant::count(),
        //     'latestMerchants' => $latestMerchants
        // ]);

        return view('admin.dashboard', [
            'merchantCount' => Merchant::count(),
            'stallCount' => Stall::count(),
            'merchants' => Merchant::get(),
            'stalls' => Stall::with('merchant')->get(),
            'latestMerchants' => $latestMerchants,
            'latestStalls' => $latestStalls
        ]);
    }

    public function merchants()
    {
        $merchants = Merchant::with('user')->get();
        return view('admin.merchants', [
            'merchants' => $merchants,
        ]);
    }
    public function updateMerchant(Request $request, Merchant $merchant)
    {
        $merchant->update($request->status);
    }
    public function deleteMerchant(Merchant $merchant)
    {
        $merchant->delete();
        return redirect()->route('admin.merchants')->with('success', 'merchant deleted successfully');
    }
}
