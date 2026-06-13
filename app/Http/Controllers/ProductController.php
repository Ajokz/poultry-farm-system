<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::available();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('bird_type')) {
            $query->where('bird_type', $request->bird_type);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->latest()->paginate(12);
        $categories = Product::select('category')->distinct()->pluck('category');
        $birdTypes = Product::whereNotNull('bird_type')->select('bird_type')->distinct()->pluck('bird_type');

        return view('customer.products', compact('products', 'categories', 'birdTypes'));
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);
        $relatedProducts = Product::available()
            ->where('category', $product->category)
            ->where('id', '!=', $product->id)
            ->take(4)
            ->get();

        return view('customer.product-detail', compact('product', 'relatedProducts'));
    }
}