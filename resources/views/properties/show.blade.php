@extends('layout')

@section('content')
<div class="card property-detail">
    <img src="{{ asset($property->image) }}" alt="{{ $property->title }}">
    <div class="card-body">
        <h1>{{ $property->title }}</h1>
        <div class="price">${{ $property->price }}/month</div>
        <p><strong>Location:</strong> {{ $property->location }}</p>
        <p><strong>Description:</strong> {{ $property->description }}</p>
        <p>
            <strong>Status:</strong>
            <span class="status status-{{ $property->status }}">{{ ucfirst($property->status) }}</span>
        </p>

        @if(session('user_id') && $property->status == 'approved')
        <div class="mt-30">
            <h3>Send Booking Request</h3>
            <form action="/bookings" method="POST" onsubmit="return validateBooking()">
                @csrf
                <input type="hidden" name="property_id" value="{{ $property->id }}">
                <div class="form-group">
                    <label>Message to Owner</label>
                    <textarea name="message" id="booking_message" rows="3" placeholder="I am interested in this property..."></textarea>
                </div>
                <button type="submit" class="btn btn-success">Send Request</button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection