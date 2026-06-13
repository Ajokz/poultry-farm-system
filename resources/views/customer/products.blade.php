@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="hero-section" style="padding: 2rem 0;">
    <div class="container">
        <h1 class="fw-bold">Our Products</h1>
        <p class="lead mb-0">Browse our selection of fresh poultry products</p>
    </div>
</div>

<div class="container py-4">
    <div class="card p-3 mb-4">
        <form method="GET" action="{{ route('products') }}">
            <div class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search products..." value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Category</label>
                    <select name="category" class="form-select">
                        <option value="">All Categories</option>
                        <option value="bird" {{ request('category') == 'bird' ? 'selected' : '' }}>Birds</option>
                        <option value="egg" {{ request('category') == 'egg' ? 'selected' : '' }}>Eggs</option>
                        <option value="feed" {{ request('category') == 'feed' ? 'selected' : '' }}>Feed</option>
                        <option value="equipment" {{ request('category') == 'equipment' ? 'selected' : '' }}>Equipment</option>
                        <option value="fish" {{ request('category') == 'fish' ? 'selected' : '' }}>Fish</option>
                        <option value="other" {{ request('category') == 'other' ? 'selected' : '' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-2"></i>Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('products') }}" class="btn btn-outline-secondary w-100"><i class="fas fa-undo me-2"></i>Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($products as $product)
        <div class="col-md-4 col-lg-3">
            <div class="card h-100">
                <!-- Product Image -->
                <div class="position-relative">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-100" alt="{{ $product->name }}" style="height: 200px; object-fit: cover; border-radius: 16px 16px 0 0;">
                    @else
                        <div class="w-100 bg-light d-flex align-items-center justify-content-center" style="height: 200px; border-radius: 16px 16px 0 0;">
                            @if($product->category == 'bird')
                                <i class="fas fa-dove fa-3x text-muted"></i>
                            @elseif($product->category == 'egg')
                                <i class="fas fa-egg fa-3x text-muted"></i>
                            @elseif($product->category == 'fish')
                                <i class="fas fa-fish fa-3x text-muted"></i>
                            @else
                                <i class="fas fa-box fa-3x text-muted"></i>
                            @endif
                        </div>
                    @endif
                    <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}" style="position: absolute; top: 10px; right: 10px;">
                        {{ $product->stock_status }}
                    </span>
                </div>
                <!-- Product Details -->
                <div class="card-body">
                    <span class="badge bg-light text-dark mb-2">{{ ucfirst($product->category) }}</span>
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 80) }}</p>
                    @if($product->bird_type)
                    <p class="small text-primary"><i class="fas fa-tag me-1"></i>{{ ucfirst($product->bird_type) }} - {{ ucfirst($product->age_category ?? 'N/A') }}</p>
                    @endif
                    <!-- Price Display -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 text-primary mb-0 fw-bold">N{{ number_format($product->price, 2) }}</span>
                        <span class="text-muted small">per {{ $product->unit }}</span>
                    </div>
                </div>
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-search fa-3x text-muted mb-3"></i>
            <h4>No products found</h4>
            <p class="text-muted">Try adjusting your search or filter criteria.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->withQueryString()->links() }}
    </div>
</div>
@endsection