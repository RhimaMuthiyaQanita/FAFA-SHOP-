<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $query = Order::with('user')->latest();

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $orders = $query->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('user', 'items');
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Order $order, Request $request)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,shipped,done,cancelled'
        ]);

        $order->update(['status' => $request->status]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diperbarui!');
    }

    public function create()
    {
        $products = Product::active()->get();
        return view('admin.orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $order = Order::create([
            'user_id'        => auth()->id(),
            'order_number'   => 'ORD-' . strtoupper(uniqid()),
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'address'        => $request->address,
            'delivery_type'  => $request->delivery_type,
            'notes'          => $request->notes,
            'total_price'    => $request->total_price,
            'status'         => 'pending',
        ]);

        foreach ($request->items as $item) {
            $order->items()->create([
                'product_id'   => $item['product_id'],
                'product_name' => $item['product_name'],
                'price'        => $item['price'],
                'quantity'     => $item['quantity'],
                'size'         => $item['size'] ?? null,
                'color'        => $item['color'] ?? null,
                'subtotal'     => $item['subtotal'],
            ]);
        }

        return response()->json(['success' => true]);
    }
}
