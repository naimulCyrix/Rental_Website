@extends('layout')

@section('content')
<h1>Welcome, {{ $user->name }}</h1>

<div class="admin-section">
    <h2>My Properties</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Price</th>
            <th>Status</th>
            <th>Posted On</th>
        </tr>
        @forelse($myProperties as $prop)
        <tr>
            <td>{{ $prop->title }}</td>
            <td>${{ $prop->price }}</td>
            <td><span class="status status-{{ $prop->status }}">{{ ucfirst($prop->status) }}</span></td>
            <td>{{ $prop->created_at->format('Y-m-d') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">No properties posted yet.</td></tr>
        @endforelse
    </table>
</div>

<div class="admin-section">
    <h2>My Booking Requests</h2>
    <table>
        <tr>
            <th>Property</th>
            <th>Message</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        @forelse($myBookings as $booking)
        <tr>
            <td>{{ $booking->property->title }}</td>
            <td>{{ $booking->message }}</td>
            <td><span class="status status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
            <td>{{ $booking->created_at->format('Y-m-d') }}</td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center">No booking requests yet.</td></tr>
        @endforelse
    </table>
</div>
@endsection