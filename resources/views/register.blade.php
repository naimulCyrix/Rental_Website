@extends('layout')

@section('content')
<div class="auth-box">
    <h1>Register</h1>

    <form action="/register" method="POST" onsubmit="return validateRegister()">
        @csrf
        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" id="name">
        </div>
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="email">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password">
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" id="password_confirmation">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Register</button>
        <p>Already have an account? <a href="/login">Login here</a></p>
    </form>
</div>
@endsection