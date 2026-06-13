@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-shopping-bag me-2 text-primary"></i>Orders</h2>
    </div>
    
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr>
                        <td><span class="fw-bold">{{ $order->order_number }}</span></td>
                        <td>{{ $order->user->name ?? 'N/A' }}<<br><small class="text-muted">{{ $order->user->email ?? '' }}</small></td>
                        <td>{{ $order->items->count() }}</td>
                        <td>N{{ number_format($order->total_amount, 2) }}</td>
                        <td><span class="status-badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                        <td><span class="badge bg-light text-dark">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</span></td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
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
</div>
@endsection