@extends('layout')

@section('content')
<h1>Admin Dashboard</h1>

<div class="admin-section">
    <h2>All Properties</h2>
    <table>
        <tr>
            <th>Title</th>
            <th>Owner</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        @foreach($properties as $prop)
        <tr>
            <td>{{ $prop->title }}</td>
            <td>{{ $prop->user->name }}</td>
            <td>${{ $prop->price }}</td>
            <td><span class="status status-{{ $prop->status }}">{{ ucfirst($prop->status) }}</span></td>
            <td>
                @if($prop->status == 'pending')
                <form action="/admin/properties/{{ $prop->id }}/approve" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-success small-btn">Approve</button>
                </form>
                <form action="/admin/properties/{{ $prop->id }}/reject" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-warning small-btn">Reject</button>
                </form>
                @endif
                <form action="/admin/properties/{{ $prop->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger small-btn">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>

<div class="admin-section">
    <h2>All Bookings</h2>
    <table>
        <tr>
            <th>Property</th>
            <th>Requested By</th>
            <th>Message</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        @foreach($bookings as $booking)
        <tr>
            <td>{{ $booking->property->title }}</td>
            <td>{{ $booking->user->name }}</td>
            <td>{{ $booking->message }}</td>
            <td><span class="status status-{{ $booking->status }}">{{ ucfirst($booking->status) }}</span></td>
            <td>
                @if($booking->status == 'pending')
                <form action="/admin/bookings/{{ $booking->id }}/approve" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-success small-btn">Approve</button>
                </form>
                <form action="/admin/bookings/{{ $booking->id }}/reject" method="POST" style="display:inline;">
                    @csrf
                    <button class="btn btn-danger small-btn">Reject</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </table>
</div>

<div class="admin-section">
    <h2>All Users</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>
                <form action="/admin/users/{{ $user->id }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger small-btn">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</div>
@endsection