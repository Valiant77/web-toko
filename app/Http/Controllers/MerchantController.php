<?php

namespace App\Http\Controllers;

use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MerchantController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $merchant = auth()->user()->merchant;

        return view('merchant.dashboard', [
            'name' => $merchant->name,
            'stall' => $merchant->stall
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function profile(Merchant $merchant)
    {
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
    public function update(Request $request, Merchant $merchant)
    {
        $user = auth()->user();
        $merchant = $user->merchant;

        DB::transaction(function () use ($request, $user, $merchant) {
            $user->update([
                'username' => $request->username,
                'email' => $request->email
            ]);
            $merchant->update([
                'name' => $request->name,
                'phone' => $request->phone
            ]);
        });

        return redirect()->route('merchant')->with('Merchant data updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Merchant $merchant)
    {
        //
    }
}
