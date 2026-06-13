@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active">Home</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn-admin">
        <i class="fas fa-plus me-2"></i>Add Product
    </a>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4 col-lg-2">
        <div class="stat-card primary">
            <div class="stat-icon"><i class="fas fa-boxes"></i></div>
            <div class="stat-value">{{ $stats['total_products'] }}</div>
            <div class="stat-label">Total Products</div>
            <div class="stat-trend up"><i class="fas fa-arrow-up me-1"></i>All categories</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card success">
            <div class="stat-icon"><i class="fas fa-shopping-bag"></i></div>
            <div class="stat-value">{{ $stats['total_orders'] }}</div>
            <div class="stat-label">Total Orders</div>
            <div class="stat-trend up"><i class="fas fa-arrow-up me-1"></i>All time</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card warning">
            <div class="stat-icon"><i class="fas fa-clock"></i></div>
            <div class="stat-value">{{ $stats['pending_orders'] }}</div>
            <div class="stat-label">Pending Orders</div>
            <div class="stat-trend down"><i class="fas fa-arrow-down me-1"></i>Needs action</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card info">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-value">{{ $stats['total_customers'] }}</div>
            <div class="stat-label">Customers</div>
            <div class="stat-trend up"><i class="fas fa-arrow-up me-1"></i>Registered</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card danger">
            <div class="stat-icon"><i class="fas fa-naira-sign"></i></div>
            <div class="stat-value">N{{ number_format($stats['total_revenue'], 0) }}</div>
            <div class="stat-label">Revenue</div>
            <div class="stat-trend up"><i class="fas fa-arrow-up me-1"></i>Delivered</div>
        </div>
    </div>
    <div class="col-md-4 col-lg-2">
        <div class="stat-card secondary">
            <div class="stat-icon"><i class="fas fa-envelope"></i></div>
            <div class="stat-value">{{ $stats['unread_messages'] }}</div>
            <div class="stat-label">Unread</div>
            <div class="stat-trend down"><i class="fas fa-arrow-down me-1"></i>Messages</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Orders -->
    <div class="col-lg-8">
        <div class="content-card">
            <div class="card-header">
                <h5><i class="fas fa-shopping-bag"></i> Recent Orders</h5>
                <a href="{{ route('admin.orders') }}" class="btn-admin-outline btn-sm">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table admin-table">
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td><span class="fw-bold">#{{ $order->order_number }}</span></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-2" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        {{ substr($order->user->name ?? 'G', 0, 1) }}
                                    </div>
                                    {{ $order->user->name ?? 'Guest' }}
                                </div>
                            </td>
                            <td class="fw-bold">N{{ number_format($order->total_amount, 2) }}</td>
                            <td><span class="status-badge {{ $order->status }}">{{ $order->status_label }}</span></td>
                            <td class="text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Low Stock & Messages -->
    <div class="col-lg-4">
        <div class="content-card mb-4">
            <div class="card-header">
                <h5><i class="fas fa-exclamation-triangle"></i> Low Stock Alert</h5>
            </div>
            <div class="list-group list-group-flush">
                @forelse($lowStockProducts as $product)
                <div class="list-group-item d-flex justify-content-between align-items-center px-4 py-3">
                    <div class="d-flex align-items-center">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb me-3" alt="">
                        @else
                            <div class="product-thumb-placeholder me-3">
                                <i class="fas fa-box"></i>
                            </div>
                        @endif
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $product->name }}</h6>
                            <small class="text-muted">{{ ucfirst($product->category) }}</small>
                        </div>
                    </div>
                    <span class="badge bg-danger">{{ $product->stock_quantity }} left</span>
                </div>
                @empty
                <div class="list-group-item text-center py-4">
                    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                    <p class="text-muted mb-0">All products well stocked!</p>
                </div>
                @endforelse
            </div>
        </div>

        <div class="content-card">
            <div class="card-header">
                <h5><i class="fas fa-envelope"></i> Recent Messages</h5>
                <a href="{{ route('admin.messages') }}" class="btn-admin-outline btn-sm">View All</a>
            </div>
            <div class="list-group list-group-flush">
                @foreach($recentMessages as $msg)
                <div class="list-group-item px-4 py-3 {{ !$msg->is_read ? 'bg-light' : '' }}">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6 class="mb-1 fw-bold">{{ $msg->name }}</h6>
                            <p class="mb-0 text-muted small">{{ Str::limit($msg->subject, 40) }}</p>
                        </div>
                        @if(!$msg->is_read)
                            <span class="badge bg-danger">New</span>
                        @elseif($msg->reply)
                            <span class="badge bg-success">Replied</span>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection