<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="{{ asset('css/admin-login.css') }}">
</head>
<body>
    <form action="{{ route('admin.register.submit') }}" method="POST">
        @csrf
        <h2>Admin Registration</h2>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <label>Confirm Password:</label>
        <input type="password" name="password_confirmation" required>

        <button type="submit">Register</button>

        <p style="text-align:center; margin-top:1rem;">
            Already have an account? <a href="{{ route('admin.login') }}" style="color: var(--primary); text-decoration: none;">Login</a>
        </p>
    </form>
</body>
</html>
