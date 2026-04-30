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
    
        return view('dashboard.admin', [
            'merchantCount' => Merchant::count(),
            'stallCount' => Stall::count(),
            'latestMerchants' => $latestMerchants,
            'latestStalls' => $latestStalls
        ]);
    }
}
