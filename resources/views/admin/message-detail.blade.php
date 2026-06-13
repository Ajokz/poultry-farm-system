@extends('layouts.admin')

@section('title', 'Message Details')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold"><i class="fas fa-envelope me-2 text-primary"></i>Message Details</h3>
                <a href="{{ route('admin.messages') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-arrow-left me-2"></i>Back</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold">{{ $message->subject }}</span>
                    @if($message->reply)
                        <span class="badge bg-success">Replied</span>
                    @elseif($message->is_read)
                        <span class="badge bg-info">Read</span>
                    @else
                        <span class="badge bg-danger">New</span>
                    @endif
                </div>
                <div class="card-body">
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <p class="text-muted mb-1">From</p>
                            <p class="fw-bold">{{ $message->name }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Email</p>
                            <p class="fw-bold">{{ $message->email }}</p>
                        </div>
                        <div class="col-md-4">
                            <p class="text-muted mb-1">Phone</p>
                            <p class="fw-bold">{{ $message->phone ?? 'N/A' }}</p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <p class="text-muted mb-1">Received</p>
                        <p class="fw-bold">{{ $message->created_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>
                    <div class="card bg-light p-3">
                        <p class="text-muted mb-1">Message</p>
                        <p class="mb-0">{{ $message->message }}</p>
                    </div>
                </div>
            </div>

            @if($message->reply)
            <div class="card mb-4 border-success">
                <div class="card-header bg-success text-white fw-bold">Your Reply</div>
                <div class="card-body">
                    <p class="mb-0">{{ $message->reply }}</p>
                    <small class="text-muted">Sent on {{ $message->replied_at->format('F d, Y \a\t h:i A') }}</small>
                </div>
            </div>
            @else
            <div class="card">
                <div class="card-header fw-bold">Send Reply</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.messages.reply', $message->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Reply Message</label>
                            <textarea name="reply" class="form-control" rows="5" required placeholder="Type your response here..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane me-2"></i>Send Reply</button>
                    </form>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection