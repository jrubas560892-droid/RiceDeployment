<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
       
        $payments = Payment::with('order.riceProduct')->get();
        
        $unpaidOrders = Order::whereDoesntHave('payment')->get();
        
        return view('payments.index', compact('payments', 'unpaidOrders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
        ]);

        $order = Order::findOrFail($request->order_id);

        Payment::create([
            'order_id' => $order->id,
            'amount_paid' => $order->total_amount,
            'status' => 'Paid',
        ]);

        return redirect()->back()->with('success', 'Payment processed successfully!');
    }
}