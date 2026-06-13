@extends('layouts.app')

@section('title', 'Place Order')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4">
                <h3 class="fw-bold mb-4">Place Order</h3>
                <p>Product: <strong>{{ $product->name }}</strong></p>
                <p>Price: <strong>{{ $product->formatted_price }}</strong></p>

                <form method="POST" action="{{ route('order.store') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    
                    <div class="mb-3">
                        <label>Quantity</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" required>
                    </div>

                    <div class="mb-3">
                        <label>Delivery Address</label>
                        <textarea name="delivery_address" class="form-control" required>{{ Auth::user()->address }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="tel" name="delivery_phone" class="form-control" value="{{ Auth::user()->phone }}" required>
                    </div>

                    <div class="mb-3">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-select">
                            <option value="cash_on_delivery">Cash on Delivery</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="mobile_money">Mobile Money</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Confirm Order</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection