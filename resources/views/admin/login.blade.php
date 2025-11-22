@extends('layouts.admin')
@section('title','Admin Login')

@section('content')
<div class="card auth-card">
    <h2>Admin login</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Email <input type="email" name="email" required></label>
        <label>Password <input type="password" name="password" required></label>
        <div class="form-actions">
            <button class="btn" type="submit">Sign in</button>
        </div>
    </form>
</div>
@endsection
