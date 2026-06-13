@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-file-invoice me-2 text-primary"></i>Order Details</h3>
                <a href="{{ route('orders') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">{{ $order->order_number }}</span>
                    <span class="badge bg-white text-primary">{{ $order->status_label }}</span>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Order Date</p>
                            <p class="fw-bold">{{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Payment Method</p>
                            <p class="fw-bold">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Delivery Address</p>
                            <p class="fw-bold">{{ $order->delivery_address }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Contact Phone</p>
                            <p class="fw-bold">{{ $order->delivery_phone }}</p>
                        </div>
                    </div>
                    @if($order->notes)
                    <div class="mb-3">
                        <p class="text-muted mb-1">Notes</p>
                        <p class="fw-bold">{{ $order->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header fw-bold">Order Items</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Price</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <!-- Order Item Image -->
                                        @if($item->product->image)
                                            <img src="{{ asset('storage/' . $item->product->image) }}" class="rounded me-2" style="width: 50px; height: 50px; object-fit: cover;" alt="{{ $item->product->name }}">
                                        @else
                                            <div class="bg-light rounded me-2 d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-box text-muted"></i>
                                            </div>
                                        @endif
                                        <span>{{ $item->product->name }}</span>
                                    </div>
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">N{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end fw-bold">N{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end fw-bold h5">Total:</td>
                                <td class="text-end fw-bold h5">N{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header fw-bold">Order Timeline</div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <span class="badge bg-success"><i class="fas fa-shopping-cart"></i></span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Order Placed</h6>
                                <small class="text-muted">{{ $order->created_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                        @if($order->confirmed_at)
                        <div class="d-flex mb-3">
                            <div class="flex-shrink-0">
                                <span class="badge bg-info"><i class="fas fa-check"></i></span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Order Confirmed</h6>
                                <small class="text-muted">{{ $order->confirmed_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                        @endif
                        @if($order->delivered_at)
                        <div class="d-flex">
                            <div class="flex-shrink-0">
                                <span class="badge bg-primary"><i class="fas fa-truck"></i></span>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h6 class="mb-0">Delivered</h6>
                                <small class="text-muted">{{ $order->delivered_at->format('M d, Y h:i A') }}</small>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection