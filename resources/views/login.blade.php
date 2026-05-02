@extends('layout')

@section('content')
<div class="auth-box">
    <h1>Login</h1>

    <form action="/login" method="POST" onsubmit="return validateLogin()">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" id="email">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" id="password">
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Login</button>
        <p>New user? <a href="/register">Register here</a></p>
    </form>
</div>
@endsection