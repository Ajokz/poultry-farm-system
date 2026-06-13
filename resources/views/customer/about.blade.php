@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="hero-section" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="fw-bold">About Our Farm</h1>
        <p class="lead">Passionate about poultry, committed to quality</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5 align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Our Story</h2>
            <p class="text-muted">Founded with a passion for sustainable farming, our poultry farm has grown from a small family operation to a trusted supplier of premium poultry products.</p>
        </div>
        <div class="col-md-6">
            <div class="card p-4 bg-light">
                <h4>Why Choose Us?</h4>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-success me-2"></i>Fresh daily collection of eggs</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i>Wide variety of bird breeds</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i>Competitive wholesale prices</li>
                    <li><i class="fas fa-check-circle text-success me-2"></i>Same-day delivery available</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection