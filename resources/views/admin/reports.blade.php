@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="container-fluid py-4">
    <h2 class="fw-bold mb-4"><i class="fas fa-chart-bar me-2 text-primary"></i>Sales Reports</h2>
    
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Monthly Sales ({{ date('Y') }})</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Revenue (N)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec']; @endphp
                            @foreach($monthlySales as $sale)
                            <tr>
                                <td>{{ $months[$sale->month - 1] ?? 'Month ' . $sale->month }}</td>
                                <td class="text-end fw-bold">{{ number_format($sale->total, 2) }}</td>
                            </tr>
                            @endforeach
                            @if($monthlySales->isEmpty())
                            <tr><td colspan="2" class="text-center text-muted">No sales data yet</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Top Selling Products</h5>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th class="text-end">Sold</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($topProducts as $product)
                            <tr>
                                <td>{{ $product->product->name ?? 'Deleted Product' }}</td>
                                <td class="text-end fw-bold">{{ $product->total_sold }}</td>
                            </tr>
                            @endforeach
                            @if($topProducts->isEmpty())
                            <tr><td colspan="2" class="text-center text-muted">No data yet</td></tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection