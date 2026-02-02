<?php

namespace App\Http\Controllers\Order;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('items')->paginate(20);
        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Order::class);

        $data = $request->validate([
            'order_number' => 'required|string|unique:orders,order_number',
            'total' => 'required|numeric',
        ]);

        $order = Order::create(array_merge($data, [
            'tenant_id' => auth()->user()->tenant_id,
            'created_by' => auth()->id(),
        ]));

        return redirect()->route('orders.show', $order);
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        $order->load('items');
        return view('orders.show', compact('order'));
    }

    public function transition(Request $request, Order $order)
    {
        $to = $request->input('to');
        $user = $request->user();

        if (!$order->canTransition($to, $user)) {
            abort(403);
        }

        $success = $order->transition($to, $user);

        if (!$success) {
            abort(400, 'Transition failed');
        }

        return redirect()->back();
    }
}
