<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
 <div class="card">
            <!-- Back Button at the Top -->
            <div class="form-actions" style="justify-content:flex-start; margin-bottom:15px;">
                <a href="{{ route('welcome') }}" class="btn btn-back">&larr; Back</a>
            </div>


    <div class="container">
        <h1>Login</h1>
        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>

         <div class="forgot-password">
                <a href="{{ route('password.request') }}">Forgot Password?</a>
            </div>

        <p class="register link">
            Don't have an account?
        <a href="{{ route('register') }}" style="color:blue; text-decoration:underline;"> Register here</a></p>
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
</p>
    </div>
</body>
</html>




