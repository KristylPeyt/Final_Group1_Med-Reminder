<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Med Reminder</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

    <div class="container">
        <div class="card">
            
            <div class="logo-container">
        <img src="{{ asset('images/logo.png') }}" alt="Logo" class="logo">
    </div>
            <h1>Welcome to MediSync</h1>
            <p>Please log in or register to continue.</p>

            <div class="buttons">
                <a href="{{ route('login') }}" class="btn login-btn">Login</a>
                <a href="{{ route('register') }}" class="btn register-btn">Register</a>
            </div>
        </div>
    </div>
</body>
</html>


