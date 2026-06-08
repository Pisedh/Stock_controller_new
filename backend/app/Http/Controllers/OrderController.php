<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        return response()->json(Order::all());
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

        $order = Order::create($request->only([
            'product_id', 'name', 'price', 'discount', 'image', 'quantity'
        ]));

        return response()->json($order, 201);
    }

    public function show(Order $order)
    {
        return response()->json($order);
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);
        $order->update(['quantity' => $request->quantity]);
        return response()->json($order);
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return response()->json(['message' => 'Order deleted.']);
    }
}
