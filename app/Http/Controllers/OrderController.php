<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'country' => 'required',
            'address' => 'required',
            'phone' => 'required',
            'quantity' => 'required|integer',
            'payment_method' => 'required',
            'trx_number' => 'nullable',
            'trx_id' => 'nullable',
            'product_id' => 'required',
        ]);

        $product = Product::findOrFail($data['product_id']);

        $data['total'] = $product->discount_price * $data['quantity'];

        $lastOrder = Order::latest('id')->first();
        if ($lastOrder && $lastOrder->order_id) {
            $nextId = (int)$lastOrder->order_id + 1;
        } else {
            $nextId = 1;
        }
        $orderId = str_pad($nextId, 10, '0', STR_PAD_LEFT);
        $data['order_id'] = $orderId;

        Order::create($data);

        return back()->with('status', 'Order Placed Successfully');
    }

    // admin 
    public function index(Request $request)
    {
        $search = $request->search;

        $orders = Order::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")
                ->orWhere('total', 'like', "%{$search}%")
                ->orWhere('payment_method', 'like', "%{$search}%")
                ->orWhere('trx_number', 'like', "%{$search}%")
                ->orWhere('trx_id', 'like', "%{$search}%")
                ->orWhere('order_id', 'like', "%{$search}%")
                ->orWhere('status', 'like', "%{$search}%");
        })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('Admin/Products/Order', [
            'orders' => $orders,
            'search' => $search,
        ]);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => 'required|in:Pending,Cancelled,Paid'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return back()->with('status', 'Order Updated');
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();

        return back()->with('status', 'Order Deleted');
    }

    public function detailes($id)
    {
        $order = Order::with('product')->findOrFail($id);

        return Inertia::render('Admin/Products/Detailes', [
            'order' => $order
        ]);
    }

    public function updateQuantity(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = $order->product;

        $order->quantity = $request->quantity;
        $order->total = $product->discount_price * $request->quantity;

        $order->save();

        return back()->with('status', 'Quantity Updated');
    }
}
