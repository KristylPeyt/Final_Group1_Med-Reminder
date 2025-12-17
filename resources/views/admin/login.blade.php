<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/admin-login.css') }}">
</head>
<body>
    <div class="login-container">
        <form action="{{ route('admin.login.submit') }}" method="POST" class="login-form">
            @csrf
            <h2>Admin Login</h2>

            @if (session('success'))
                <p class="success-msg">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <div class="error-msg">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <label>Email:</label>
            <input type="email" name="email" placeholder="Enter your email" required>

            <label>Password:</label>
            <input type="password" name="password" placeholder="Enter your password" required>

            <button type="submit">Login</button>

            <p class="register-link">
                Don't have an account? 
                <a href="{{ route('admin.register') }}">Register</a>
            </p>
        </form>
    </div>
</body>
</html>
