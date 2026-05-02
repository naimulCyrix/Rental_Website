@extends('layout')

@section('content')
<h1>Available Properties</h1>

<div class="grid">
    @forelse($properties as $property)
    <div class="card">
        <img src="{{ asset($property->image) }}" alt="{{ $property->title }}">
        <div class="card-body">
            <div class="card-title">{{ $property->title }}</div>
            <div class="price">${{ $property->price }}/month</div>
            <div class="card-text">{{ $property->location }}</div>
            <div class="card-text">{{ Str::limit($property->description, 100) }}</div>
            <a href="/properties/{{ $property->id }}" class="btn btn-primary">View Details</a>
        </div>
    </div>
    @empty
    <p class="text-center mt-30">No properties available yet.</p>
    @endforelse
</div>
@endsection