@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row g-5">
        <div class="col-md-6">
            <!-- Product Image -->
            <div class="card">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded-4" alt="{{ $product->name }}" style="width: 100%; height: 400px; object-fit: cover;">
                @else
                    <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px; border-radius: 16px;">
                        @if($product->category == 'bird')
                            <i class="fas fa-dove fa-5x text-muted"></i>
                        @elseif($product->category == 'egg')
                            <i class="fas fa-egg fa-5x text-muted"></i>
                        @elseif($product->category == 'fish')
                            <i class="fas fa-fish fa-5x text-muted"></i>
                        @else
                            <i class="fas fa-box fa-5x text-muted"></i>
                        @endif
                    </div>
                @endif
            </div>
        </div>
        <div class="col-md-6">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('products') }}">Products</a></li>
                    <li class="breadcrumb-item active">{{ $product->name }}</li>
                </ol>
            </nav>
            
            <span class="badge bg-primary mb-2">{{ ucfirst($product->category) }}</span>
            <h1 class="fw-bold">{{ $product->name }}</h1>
            <p class="text-muted">{{ $product->description }}</p>
            
            <!-- Price Display -->
            <div class="d-flex align-items-center mb-3">
                <h2 class="text-primary mb-0 me-3 fw-bold">N{{ number_format($product->price, 2) }}</h2>
                <span class="text-muted">per {{ $product->unit }}</span>
            </div>
            
            <div class="mb-3">
                <span class="badge bg-{{ $product->stock_quantity > 10 ? 'success' : ($product->stock_quantity > 0 ? 'warning' : 'danger') }}">
                    <i class="fas fa-box me-1"></i>{{ $product->stock_quantity }} in stock - {{ $product->stock_status }}
                </span>
            </div>
            
            @if($product->bird_type)
            <div class="card bg-light mb-4 p-3">
                <h6 class="fw-bold">Specifications</h6>
                <div class="row">
                    <div class="col-6"><strong>Bird Type:</strong> {{ ucfirst($product->bird_type) }}</div>
                    <div class="col-6"><strong>Age Category:</strong> {{ ucfirst($product->age_category ?? 'N/A') }}</div>
                </div>
            </div>
            @endif
            
            @auth
                @if($product->stock_quantity > 0)
                <div class="card p-3 mb-3">
                    <form method="POST" action="{{ route('cart.add') }}">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        <div class="row g-3 align-items-center">
                            <div class="col-4">
                                <label class="form-label">Quantity</label>
                                <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->stock_quantity }}">
                            </div>
                            <div class="col-8">
                                <label class="form-label d-block">&nbsp;</label>
                                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-cart-plus me-2"></i>Add to Cart</button>
                            </div>
                        </div>
                    </form>
                </div>
                <a href="{{ route('order.create', $product->id) }}" class="btn btn-success w-100"><i class="fas fa-bolt me-2"></i>Buy Now</a>
                @else
                <button class="btn btn-secondary w-100" disabled><i class="fas fa-times-circle me-2"></i>Out of Stock</button>
                @endif
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>Please <a href="{{ route('login') }}">login</a> or <a href="{{ route('register') }}">register</a> to place an order.
                </div>
            @endauth
        </div>
    </div>

    @if($relatedProducts->count() > 0)
    <div class="mt-5">
        <h3 class="fw-bold mb-4">Related Products</h3>
        <div class="row g-4">
            @foreach($relatedProducts as $related)
            <div class="col-md-3">
                <div class="card h-100">
                    <!-- Related Product Image -->
                    @if($related->image)
                        <img src="{{ asset('storage/' . $related->image) }}" class="w-100" alt="{{ $related->name }}" style="height: 180px; object-fit: cover; border-radius: 16px 16px 0 0;">
                    @else
                        <div class="w-100 bg-light d-flex align-items-center justify-content-center" style="height: 180px; border-radius: 16px 16px 0 0;">
                            <i class="fas fa-box fa-3x text-muted"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h6 class="card-title">{{ $related->name }}</h6>
                        <!-- Price -->
                        <span class="text-primary fw-bold">N{{ number_format($related->price, 2) }}</span>
                        <span class="text-muted small">/ {{ $related->unit }}</span>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="{{ route('product.show', $related->id) }}" class="btn btn-outline-primary btn-sm w-100">View</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection