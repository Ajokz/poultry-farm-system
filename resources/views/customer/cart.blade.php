@extends('layouts.app')

@section('title', 'Shopping Cart')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-shopping-cart me-2 text-primary"></i>Shopping Cart</h2>
    
    @if($cartItems->count() > 0)
    <div class="row g-4">
        <div class="col-md-8">
            <div class="card">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cartItems as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <!-- Cart Item Image -->
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="rounded me-3" style="width: 60px; height: 60px; object-fit: cover;" alt="{{ $item->product->name }}">
                                        @else
                                            <div class="bg-light rounded me-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                <i class="fas fa-box text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <h6 class="mb-0">{{ $item->product->name }}</h6>
                                            <small class="text-muted">{{ ucfirst($item->product->category) }}</small>
                                            <!-- Price per unit -->
                                            <br><small class="text-primary">N{{ number_format($item->product->price, 2) }} / {{ $item->product->unit }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">N{{ number_format($item->product->price, 2) }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end fw-bold">N{{ number_format($item->subtotal, 2) }}</td>
                                <td class="text-end">
                                    <form method="POST" action="{{ route('cart.remove') }}" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="cart_item_id" value="{{ $item->id }}">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Order Summary</h5>
                <div class="d-flex justify-content-between mb-2">
                    <span>Items</span>
                    <span>{{ $cartItems->count() }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Total Quantity</span>
                    <span>{{ $cartItems->sum('quantity') }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <span class="fw-bold">Total</span>
                    <span class="fw-bold h5 text-primary">N{{ number_format($total, 2) }}</span>
                </div>
                
                <form method="POST" action="{{ route('cart.checkout') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Delivery Address</label>
                        <textarea name="delivery_address" class="form-control" rows="2" required>{{ Auth::user()->address ?? '' }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="delivery_phone" class="form-control" value="{{ Auth::user()->phone ?? '' }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Payment Method</label>
                        <select name="payment_method" class="form-select" required>
                            <option value="cash_on_delivery">Cash on Delivery</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="fas fa-check me-2"></i>Checkout</button>
                </form>
                <a href="{{ route('products') }}" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
            </div>
        </div>
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
        <h4>Your cart is empty</h4>
        <p class="text-muted">Add some products to get started!</p>
        <a href="{{ route('products') }}" class="btn btn-primary"><i class="fas fa-shopping-basket me-2"></i>Browse Products</a>
    </div>
    @endif
</div>
@endsection