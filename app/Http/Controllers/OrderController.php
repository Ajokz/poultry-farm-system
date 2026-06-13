<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->latest()->paginate(10);
        return view('customer.orders', compact('orders'));
    }

    public function create(Product $product)
    {
        return view('customer.order-create', compact('product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
            'delivery_address' => 'required|string|max:500',
            'delivery_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash_on_delivery,bank_transfer,mobile_money',
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $total = $product->price * $validated['quantity'];

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'POUL-' . strtoupper(Str::random(8)),
            'status' => 'pending',
            'total_amount' => $total,
            'delivery_address' => $validated['delivery_address'],
            'delivery_phone' => $validated['delivery_phone'],
            'payment_method' => $validated['payment_method'],
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $validated['quantity'],
            'unit_price' => $product->price,
            'subtotal' => $total,
        ]);

        $product->decrement('stock_quantity', $validated['quantity']);

        return redirect()->route('orders')->with('success', 'Order placed! #' . $order->order_number);
    }

    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        return view('customer.order-detail', compact('order'));
    }

    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $validated['product_id'])
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity', $validated['quantity']);
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $validated['product_id'],
                'quantity' => $validated['quantity'],
            ]);
        }

        return back()->with('success', 'Added to cart!');
    }

    public function cart()
    {
        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();
        $total = $cartItems->sum(function ($item) {
            return $item->subtotal;
        });
        return view('customer.cart', compact('cartItems', 'total'));
    }

    public function removeFromCart(Request $request)
    {
        CartItem::where('id', $request->cart_item_id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Item removed.');
    }

    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'delivery_address' => 'required|string|max:500',
            'delivery_phone' => 'required|string|max:20',
            'payment_method' => 'required|in:cash_on_delivery,bank_transfer,mobile_money',
        ]);

        $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();
        if ($cartItems->isEmpty()) {
            return back()->with('error', 'Your cart is empty.');
        }

        $total = $cartItems->sum(function ($item) {
            return $item->subtotal;
        });

        $order = Order::create([
            'user_id' => Auth::id(),
            'order_number' => 'POUL-' . strtoupper(Str::random(8)),
            'status' => 'pending',
            'total_amount' => $total,
            'delivery_address' => $validated['delivery_address'],
            'delivery_phone' => $validated['delivery_phone'],
            'payment_method' => $validated['payment_method'],
        ]);

        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->product->price,
                'subtotal' => $item->subtotal,
            ]);
            $item->product->decrement('stock_quantity', $item->quantity);
        }

        CartItem::where('user_id', Auth::id())->delete();

        return redirect()->route('orders')->with('success', 'Order placed! #' . $order->order_number);
    }
}