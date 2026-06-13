@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fas fa-envelope me-2 text-primary"></i>Customer Messages</h2>
    </div>
    
    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $msg)
                    <tr class="{{ !$msg->is_read ? 'table-warning' : '' }}">
                        <td><span class="fw-bold">{{ $msg->name }}</span></td>
                        <td>{{ $msg->email }}</td>
                        <td>{{ Str::limit($msg->subject, 40) }}</td>
                        <td>
                            @if($msg->reply)
                                <span class="badge bg-success">Replied</span>
                            @elseif($msg->is_read)
                                <span class="badge bg-info">Read</span>
                            @else
                                <span class="badge bg-danger">New</span>
                            @endif
                        </td>
                        <td>{{ $msg->created_at->format('M d, Y') }}</td>
                        <td>
                            <a href="{{ route('admin.messages.show', $msg->id) }}" class="btn btn-sm btn-outline-primary"><i class="fas fa-eye"></i></a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">
        {{ $messages->links() }}
    </div>
</div>
@endsection