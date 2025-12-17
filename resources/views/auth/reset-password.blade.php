@extends('auth.auth')

@section('title', 'Reset Password')

@section('content')
<h1>Reset Password</h1>
<form method="POST" action="{{ route('password.update') }}">
@csrf


<input type="hidden" name="token" value="{{ $request->route('token') }}">


<input type="email" name="email" value="{{ old('email', $request->email) }}" required>
@error('email') <div class="error">{{ $message }}</div> @enderror


<input type="password" name="password" placeholder="New Password" required>
@error('password') <div class="error">{{ $message }}</div> @enderror


<input type="password" name="password_confirmation" placeholder="Confirm Password" required>


<button type="submit">Reset Password</button>
</form>
<a href="{{ route('login') }}">Back to Login</a>
@endsection