<?php

namespace App\Http\Controllers;

use App\Models\Stall;
use Illuminate\Http\Request;

class StallController
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('merchant.register');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $stall = Stall::create([
            'merchant_id' => auth()->user()->merchant->id,
            'name' => $request->name,
            'address' => $request->address,
        ]);
        return redirect()->intended('dashboard')->with('success', 'Stall created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Stall $stall)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stall $stall)
    {
        return view('merchant.stall', [
            'stall' => auth()->user()->merchant->with('stall')->first()->stall,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stall $stall)
    {
        $data = [
            'name' => $request->name,
            'address' => $request->address
        ];

        $stall->update($data);

        return redirect()->route('merchant')->with('success', 'Stall updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stall $stall)
    {
        //
    }
}
