@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-file-invoice me-2 text-primary"></i>Order {{ $order->order_number }}</h3>
                <a href="{{ route('admin.orders') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Order Information</span>
                    <span class="status-badge bg-white text-primary">{{ $order->status_label }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Customer</p>
                            <p class="fw-bold">{{ $order->user->name ?? 'N/A' }}</p>
                            <p class="text-muted mb-0">{{ $order->user->email ?? '' }}</p>
                            <p class="text-muted">{{ $order->user->phone ?? '' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Order Date</p>
                            <p class="fw-bold">{{ $order->created_at->format('F d, Y \a\t h:i A') }}</p>
                            <p class="text-muted mb-1">Payment Method</p>
                            <p class="fw-bold">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Delivery Address</p>
                            <p class="fw-bold">{{ $order->delivery_address }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="text-muted mb-1">Contact Phone</p>
                            <p class="fw-bold">{{ $order->delivery_phone }}</p>
                        </div>
                        @if($order->notes)
                        <div class="col-12">
                            <p class="text-muted mb-1">Customer Notes</p>
                            <p class="fw-bold">{{ $order->notes }}</p>
                        </div>
                        @endif
                    </div>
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
                                <th class="text-end">Unit Price</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">N{{ number_format($item->unit_price, 2) }}</td>
                                <td class="text-end fw-bold">N{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end fw-bold h5">Total Amount:</td>
                                <td class="text-end fw-bold h5">N{{ number_format($order->total_amount, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="card">
                <div class="card-header fw-bold">Update Status</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.orders.status', $order->id) }}">
                        @csrf
                        <div class="row g-3 align-items-end">
                            <div class="col-md-8">
                                <label class="form-label">Order Status</label>
                                <select name="status" class="form-select">
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="ready" {{ $order->status == 'ready' ? 'selected' : '' }}>Ready for Delivery</option>
                                    <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-sync me-2"></i>Update Status</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection