<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceProduct;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('riceProduct')->get();
        $riceItems = RiceProduct::all(); 
        return view('orders.index', compact('orders', 'riceItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'rice_product_id' => 'required|exists:rice_products,id',
            'quantity' => 'required|integer|min:1',
        ]);

       
        $rice = RiceProduct::findOrFail($request->rice_product_id);
        
       
        $totalAmount = $request->quantity * $rice->price_per_kg;

        
        Order::create([
            'rice_product_id' => $request->rice_product_id,
            'quantity' => $request->quantity,
            'total_amount' => $totalAmount,
        ]);

        return redirect()->back()->with('success', 'Order created successfully!');
    }
}
