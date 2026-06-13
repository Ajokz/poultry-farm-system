@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Welcome, {{ Auth::user()->name }}!</h2>
    
    <div class="row g-4 mb-5">
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <h3 class="fw-bold">{{ $totalOrders }}</h3>
                <p class="text-muted mb-0">Total Orders</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <h3 class="fw-bold">{{ $recentOrders->where('status', 'pending')->count() }}</h3>
                <p class="text-muted mb-0">Pending Orders</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-4 text-center">
                <h3 class="fw-bold">{{ $recentOrders->where('status', 'delivered')->count() }}</h3>
                <p class="text-muted mb-0">Delivered Orders</p>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="fw-bold mb-0">Recent Orders</h5>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                    <tr>
                        <td>{{ $order->order_number }}</td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>N{{ number_format($order->total_amount, 2) }}</td>
                        <td>{{ ucfirst($order->status) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection