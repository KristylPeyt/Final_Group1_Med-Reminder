@extends('auth.auth')

@section('title', 'Forgot Password')

@section('content')

<h1>Forgot Password</h1>
@if(session('status'))
<div class="success">{{ session('status') }}</div>
@endif
<form method="POST" action="{{ route('password.email') }}">
@csrf
<input type="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
@error('email') <div class="error">{{ $message }}</div> @enderror


<button type="submit">Send Reset Link</button>
</form>

<a href="{{ route('login') }}" class="back-login">Back to Login</a>
@endsection