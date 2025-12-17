<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

 <div class="card">
            <!-- Back Button at the Top -->
            <div class="form-actions" style="justify-content:flex-start; margin-bottom:15px;">
                <a href="{{ route('welcome') }}" class="btn btn-back">&larr; Back</a>
            </div>


    <div class="container">
        <h1>Register</h1>
        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}" required>
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>

        <!-- Display validation errors -->
        @if ($errors->any())
            <div class="error-messages">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li style="color:red">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <p class="login-link">
            Already have an account? 
            <a href="{{ route('login') }}" style="color:blue; text-decoration:underline;">Log-In here</a>
        </p>
    </div>
</body>
</html>





