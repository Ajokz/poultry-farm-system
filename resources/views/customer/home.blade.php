@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero-section">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">Fresh From Our Farm to Your Table</h1>
        <p class="lead mb-4">Premium quality birds, fresh eggs, and poultry supplies delivered to your doorstep</p>
        <a href="{{ route('products') }}" class="btn btn-light btn-lg me-2"><i class="fas fa-shopping-basket me-2"></i>Shop Now</a>
        <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">Learn More</a>
    </div>
</div>

<div class="container py-5">
    <!-- Stats Section -->
    <div class="row g-4 mb-5">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-success bg-opacity-10 text-success"><i class="fas fa-egg"></i></div>
                <h5>Fresh Eggs</h5>
                <p class="text-muted mb-0">Daily collection</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="fas fa-dove"></i></div>
                <h5>Healthy Birds</h5>
                <p class="text-muted mb-0">All breeds available</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="fas fa-truck"></i></div>
                <h5>Fast Delivery</h5>
                <p class="text-muted mb-0">Same day delivery</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon bg-info bg-opacity-10 text-info"><i class="fas fa-shield-alt"></i></div>
                <h5>Quality Guaranteed</h5>
                <p class="text-muted mb-0">100% satisfaction</p>
            </div>
        </div>
    </div>

    <!-- Featured Birds Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-dove me-2 text-primary"></i>Featured Birds</h2>
        <a href="{{ route('products') }}?category=bird" class="btn btn-outline-primary">View All</a>
    </div>
    <div class="row g-4 mb-5">
        @forelse($featuredBirds as $product)
        <div class="col-md-3">
            <div class="card h-100">
                <!-- Product Image -->
                <div class="position-relative">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="product-img w-100" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="product-img w-100 bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            <i class="fas fa-dove fa-3x text-muted"></i>
                        </div>
                    @endif
                    <!-- Stock Status Badge -->
                    <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}" style="position: absolute; top: 10px; right: 10px;">
                        {{ $product->stock_status }}
                    </span>
                </div>
                <!-- Product Details -->
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <!-- Price Display -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 text-primary mb-0 fw-bold">N{{ number_format($product->price, 2) }}</span>
                        <span class="text-muted small">per {{ $product->unit }}</span>
                    </div>
                </div>
                <!-- Action Button -->
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">No birds available at the moment.</p>
        </div>
        @endforelse
    </div>

    <!-- Fresh Eggs Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-egg me-2 text-warning"></i>Fresh Eggs</h2>
        <a href="{{ route('products') }}?category=egg" class="btn btn-outline-warning">View All</a>
    </div>
    <div class="row g-4 mb-5">
        @forelse($featuredEggs as $product)
        <div class="col-md-3">
            <div class="card h-100">
                <!-- Product Image -->
                <div class="position-relative">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="product-img w-100" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="product-img w-100 bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            <i class="fas fa-egg fa-3x text-muted"></i>
                        </div>
                    @endif
                    <!-- Stock Status Badge -->
                    <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}" style="position: absolute; top: 10px; right: 10px;">
                        {{ $product->stock_status }}
                    </span>
                </div>
                <!-- Product Details -->
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <!-- Price Display -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 text-primary mb-0 fw-bold">N{{ number_format($product->price, 2) }}</span>
                        <span class="text-muted small">per {{ $product->unit }}</span>
                    </div>
                </div>
                <!-- Action Button -->
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">No eggs available at the moment.</p>
        </div>
        @endforelse
    </div>

    <!-- Other Products Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-box me-2 text-secondary"></i>Other Products</h2>
        <a href="{{ route('products') }}" class="btn btn-outline-secondary">View All</a>
    </div>
    <div class="row g-4">
        @forelse($otherProducts as $product)
        <div class="col-md-3">
            <div class="card h-100">
                <!-- Product Image -->
                <div class="position-relative">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="product-img w-100" alt="{{ $product->name }}" style="height: 220px; object-fit: cover;">
                    @else
                        <div class="product-img w-100 bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            <i class="fas fa-box fa-3x text-muted"></i>
                        </div>
                    @endif
                    <!-- Stock Status Badge -->
                    <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}" style="position: absolute; top: 10px; right: 10px;">
                        {{ $product->stock_status }}
                    </span>
                </div>
                <!-- Product Details -->
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="text-muted small">{{ Str::limit($product->description, 60) }}</p>
                    <!-- Price Display -->
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="h5 text-primary mb-0 fw-bold">N{{ number_format($product->price, 2) }}</span>
                        <span class="text-muted small">per {{ $product->unit }}</span>
                    </div>
                </div>
                <!-- Action Button -->
                <div class="card-footer bg-transparent border-0 pb-3">
                    <a href="{{ route('product.show', $product->id) }}" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5">
            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
            <p class="text-muted">No other products available at the moment.</p>
        </div>
        @endforelse
    </div>
</div>
@endsection