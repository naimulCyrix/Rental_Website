@extends('layout')

@section('content')
<div class="auth-box">
    <h1>Admin Login</h1>
    <form action="/admin/login" method="POST">
        @csrf
        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;">Login as Admin</button>
    </form>
</div>
@endsection