<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $products = \App\Models\Product::latest()->paginate(10);
    return view('admin.products.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function __construct()
{
    $this->middleware(function ($request, $next) {
        if (auth()->user()->role !== 'admin') {
            abort(403);
        }
        return $next($request);
    });
}
public function create()
{
    return view('admin.products.create');
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'category' => 'required',
        'price' => 'required|numeric',
        'quantity_available' => 'required|integer',
        'image' => 'nullable|image'
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    \App\Models\Product::create($data);

    return redirect()->route('products.index')->with('success', 'Product created successfully');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $product = \App\Models\Product::findOrFail($id);
    return view('admin.products.edit', compact('product'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $product = \App\Models\Product::findOrFail($id);

    $request->validate([
        'name' => 'required',
        'category' => 'required',
        'price' => 'required|numeric',
        'quantity_available' => 'required|integer',
        'image' => 'nullable|image'
    ]);

    $data = $request->all();

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    $product->update($data);

    return redirect()->route('products.index')->with('success', 'Product updated');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $product = \App\Models\Product::findOrFail($id);
    $product->delete();

    return redirect()->route('products.index')->with('success', 'Product deleted');
}
}
