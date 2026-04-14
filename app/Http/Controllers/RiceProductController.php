<?php

namespace App\Http\Controllers;

use App\Models\RiceProduct;
use Illuminate\Http\Request;

class RiceProductController extends Controller
{
    
    public function index()
    {
        $products = RiceProduct::all();
        return view('rice.index', compact('products'));
    }

    
    public function store(Request $request)
    {
       
        $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        
        RiceProduct::create($request->all());

        
        return redirect()->route('rice.index')->with('success', 'Rice product added successfully!');

    }
      public function destroy($id)
        {
        $product = RiceProduct::findOrFail($id);
        $product->delete();

        return redirect()->route('rice.index')->with('success', 'Rice product deleted!');
        }
       
      public function edit($id)
    {
        $product = RiceProduct::findOrFail($id);
        return view('rice.edit', compact('product'));
}


        public function update(Request $request, $id)
{
        $request->validate([
        'name' => 'required',
        'price_per_kg' => 'required|numeric',
        'stock_quantity' => 'required|integer',
    ]);

    $product = RiceProduct::findOrFail($id);
    $product->update($request->all());

    return redirect()->route('rice.index')->with('success', 'Rice product updated!');
}
}
