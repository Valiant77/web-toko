<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stall;
use Illuminate\Http\Request;

class ProductController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $merchant = auth()->user()->merchant;
        $query = $merchant->stall->products();
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $sort = $request->get('sort', 'created_at');
        $direction = $request->get('direction', 'desc');
        $query->orderBy($sort, $direction);
        $products = $query->paginate(5);

        return view('merchant.products', compact('merchant', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('merchant.products.form', [
            'formType' => 'create'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $stall = auth()->user()->merchant->stall;

        $stall->products()->create([
            'stall_id' => $stall->id,
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description
        ]);
        return redirect()->route('merchant.products')->with('success', 'Product created successfully');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('merchant.products.edit', [
            'product' => $product,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $data = [
            'name' => $request->name,
            'price' => $request->price,
            'description' => $request->description,
        ];
        $product->update($data);
        return redirect()->route('merchant.products')->with('success', 'Product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('merchant.products')->with('success', 'Product deleted successfully');
    }

    public function show(Product $product)
    {
        return view('merchant.products.form', [
            'product' => $product,
            'formType' => 'detail'
        ]);
    }
}
