@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="hero-section" style="padding: 3rem 0;">
    <div class="container text-center">
        <h1 class="fw-bold">Get In Touch</h1>
        <p class="lead">We'd love to hear from you</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5">
        <div class="col-md-5">
            <div class="card h-100 p-4">
                <h4 class="fw-bold mb-4">Contact Information</h4>
                <p><i class="fas fa-map-marker-alt text-primary me-2"></i>No3 Isewede Close Peyi, Bwari, Abuja</p>
                <p><i class="fas fa-phone text-primary me-2"></i>+234 703 222 9350</p>
                <p><i class="fas fa-envelope text-primary me-2"></i>ajokzsoftware@gmail.com</p>
            </div>
        </div>
        <div class="col-md-7">
            <div class="card p-4">
                <h4 class="fw-bold mb-4">Send Us a Message</h4>
                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Your Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone (Optional)</label>
                        <input type="tel" name="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subject</label>
                        <input type="text" name="subject" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection