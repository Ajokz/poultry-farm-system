@extends('layouts.app')

@section('title', 'My Orders')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4"><i class="fas fa-box me-2 text-primary"></i>My Orders</h2>
    
    @if($orders->count() > 0)
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><span class="fw-bold">{{ $order->order_number }}</span></td>
                        <td>
                            <!-- Show first item image as thumbnail -->
                            @if($order->items->first() && $order->items->first()->product->image)
                                <img src="{{ asset('storage/' . $order->items->first()->product->image) }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;" alt="">
                            @endif
                            {{ $order->items->count() }} item(s)
                        </td>
                        <td>N{{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                        <td><span class="badge bg-light text-dark">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span></td>
                        <td>
                            <a href="{{ route('order.show', $order->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i> View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        {{ $orders->links() }}
    </div>
    @else
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
        <h4>No orders yet</h4>
        <p class="text-muted">Start shopping to place your first order!</p>
        <a href="{{ route('products') }}" class="btn btn-primary"><i class="fas fa-shopping-basket me-2"></i>Browse Products</a>
    </div>
    @endif
</div>
@endsection