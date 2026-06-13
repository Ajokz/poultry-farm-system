<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\Contact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function dashboard()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/')->with('error', 'Unauthorized access.');
        }

        $stats = [
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_revenue' => Order::where('status', 'delivered')->sum('total_amount'),
            'unread_messages' => Contact::where('is_read', false)->count(),
        ];

        $recentOrders = Order::latest()->take(5)->get();
        $recentMessages = Contact::latest()->take(5)->get();
        $lowStockProducts = Product::where('stock_quantity', '<=', 10)->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'recentMessages', 'lowStockProducts'));
    }

    public function products()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $products = Product::latest()->paginate(20);
        return view('admin.products', compact('products'));
    }

    public function createProduct()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        return view('admin.product-create');
    }

    public function storeProduct(Request $request)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category' => 'required|in:bird,egg,feed,equipment,fish,other',
            'bird_type' => 'nullable|in:chicken,turkey,duck,quail,guinea_fowl,other',
            'age_category' => 'nullable|in:day_old,grower,layer,broiler,mature',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available', true);

        Product::create($validated);

        return redirect('/admin/products')->with('success', 'Product added successfully.');
    }

    public function editProduct($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $product = Product::findOrFail($id);
        return view('admin.product-edit', compact('product'));
    }

    public function updateProduct(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:200',
            'description' => 'nullable|string',
            'category' => 'required|in:bird,egg,feed,equipment,fish,other',
            'bird_type' => 'nullable|in:chicken,turkey,duck,quail,guinea_fowl,other',
            'age_category' => 'nullable|in:day_old,grower,layer,broiler,mature',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'unit' => 'required|string|max:20',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image) {
                \Storage::disk('public')->delete($product->image);
            }
            $validated['image'] = $request->file('image')->store('products', 'public');
        }

        $validated['is_available'] = $request->boolean('is_available', true);

        $product->update($validated);

        return redirect('/admin/products')->with('success', 'Product updated successfully.');
    }

    public function destroyProduct($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $product = Product::findOrFail($id);
        
        if ($product->image) {
            \Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    public function orders()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $orders = Order::latest()->paginate(20);
        return view('admin.orders', compact('orders'));
    }

    public function orderDetail($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $order = Order::with(['user', 'items.product'])->findOrFail($id);
        return view('admin.order-detail', compact('order'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,processing,ready,delivered,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $validated['status']]);

        if ($validated['status'] === 'confirmed') {
            $order->update(['confirmed_at' => now()]);
        }
        if ($validated['status'] === 'delivered') {
            $order->update(['delivered_at' => now()]);
        }

        return back()->with('success', 'Order status updated.');
    }

    public function messages()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $messages = Contact::latest()->paginate(20);
        return view('admin.messages', compact('messages'));
    }

    public function messageDetail($id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $message = Contact::findOrFail($id);
        $message->update(['is_read' => true]);
        return view('admin.message-detail', compact('message'));
    }

    public function replyMessage(Request $request, $id)
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $validated = $request->validate([
            'reply' => 'required|string|max:2000',
        ]);

        $message = Contact::findOrFail($id);
        $message->update([
            'reply' => $validated['reply'],
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Reply sent successfully.');
    }

    public function customers()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $customers = User::where('role', 'customer')->latest()->paginate(20);
        return view('admin.customers', compact('customers'));
    }

    public function reports()
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            return redirect('/');
        }

        $monthlySales = Order::selectRaw('MONTH(created_at) as month, SUM(total_amount) as total')
            ->whereYear('created_at', now()->year)
            ->where('status', 'delivered')
            ->groupBy('month')
            ->get();

        $topProducts = \App\Models\OrderItem::selectRaw('product_id, SUM(quantity) as total_sold')
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->take(10)
            ->get();

        return view('admin.reports', compact('monthlySales', 'topProducts'));
    }
}