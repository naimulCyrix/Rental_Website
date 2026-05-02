@extends('layout')

@section('content')
<h1>Post a Property</h1>

<form action="/properties" method="POST" enctype="multipart/form-data" onsubmit="return validateProperty()">
    @csrf
    <div class="form-group">
        <label>Title</label>
        <input type="text" name="title" id="title">
    </div>
    <div class="form-group">
        <label>Price ($ per month)</label>
        <input type="number" name="price" id="price">
    </div>
    <div class="form-group">
        <label>Location</label>
        <input type="text" name="location" id="location">
    </div>
    <div class="form-group">
        <label>Description</label>
        <textarea name="description" id="description" rows="4"></textarea>
    </div>
    <div class="form-group">
        <label>Property Image</label>
        <input type="file" name="image" id="image" accept="image/*">
    </div>
    <button type="submit" class="btn btn-success">Post Property</button>
</form>
@endsection