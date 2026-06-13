@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Products</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Products</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn-admin">
        <i class="fas fa-plus me-2"></i>Add Product
    </a>
</div>

<div class="content-card">
    <div class="table-responsive">
        <table class="table admin-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb me-3" alt="{{ $product->name }}">
                            @else
                                <div class="product-thumb-placeholder me-3">
                                    <i class="fas fa-box"></i>
                                </div>
                            @endif
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $product->name }}</h6>
                                @if($product->bird_type)
                                <small class="text-muted">{{ ucfirst($product->bird_type) }}</small>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-light text-dark">{{ ucfirst($product->category) }}</span></td>
                    <td class="fw-bold text-primary">N{{ number_format($product->price, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}">
                            {{ $product->stock_quantity }}
                        </span>
                    </td>
                    <td>
                        @if($product->is_available)
                            <span class="status-badge ready">Active</span>
                        @else
                            <span class="status-badge cancelled">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn-action edit"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}" class="d-inline" onsubmit="return confirm('Delete this product?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-action delete"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $products->links() }}
</div>
@endsection