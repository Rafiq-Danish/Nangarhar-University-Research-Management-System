@extends('layout.app')
@section('content')
<div class="container py-4">
    
    <div class="card p-3">
        <div class="row mb-3">
            <div class="col-md-6">
                <h3>Message Details</h3> 
            </div>
            <div class="col-md-6 text-end">
                <a href="{{ route('admin.contact.messages') }}" class="btn btn-secondary">Cancel</a>
            </div>   
        </div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $message->name }}</p>
            <p><strong>Email:</strong> {{ $message->email }}</p>
            <p><strong>Message:</strong></p>
            <p>{{ $message->message }}</p>
            <p><strong>Sent At:</strong> {{ $message->created_at->format('Y-m-d H:i') }}</p>
        </div>

        <form action="{{ route('message.delete', $message->id) }}" method="GET" class="d-inline">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
        </form>
    </div>
</div>
@endsection
