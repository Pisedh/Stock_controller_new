<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function index()
    {
        return response()->json(Payment::all());
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|integer',
            'name'       => 'required|string',
            'price'      => 'required|numeric',
            'discount'   => 'nullable|numeric',
            'image'      => 'nullable|string',
            'quantity'   => 'required|integer|min:1',
        ]);

        // Save to payments table
        $payment = Payment::create($request->only([
            'product_id', 'name', 'price', 'discount', 'image', 'quantity'
        ]));

        // Remove from orders if order_id provided
        if ($request->has('id')) {
            Order::where('id', $request->id)->delete();
        }

        return response()->json($payment, 201);
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return response()->json(['message' => 'Payment deleted.']);
    }
}
