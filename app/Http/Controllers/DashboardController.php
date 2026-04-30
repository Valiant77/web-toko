<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MerchantController;

class DashboardController
{
    public function index()
    {
        return auth()->user()->role === 'admin'
        ? (new AdminController())->index()
        : (new MerchantController())->index();
    }
}
