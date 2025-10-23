<!-- resources/views/auth/login.blade.php -->
@extends('layouts.app')

@section('content')
<style>
    /* 🌈 Animated gradient background with subtle T-shirt collage overlay */
   body {
    background:
        linear-gradient(270deg, #ff7e5f, #feb47b, #86a8e7, #91eae4),
        url("{{ asset('image/background.jpg') }}") no-repeat center center fixed;
    background-size: cover;
    background-blend-mode: overlay;
    animation: gradientShift 10s ease infinite;
    font-family: 'Poppins', sans-serif;
    overflow: hidden;
}



    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* 🪩 Vibrant Login Container */
    .login-container {
        background: linear-gradient(145deg, rgba(255,255,255,0.85), rgba(255,255,255,0.7));
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        max-width: 420px;
        margin: 80px auto;
        padding: 45px 35px;
        text-align: center;
        transition: all 0.6s ease;
        animation: slideUp 1.2s ease-out;
        backdrop-filter: blur(8px);
    }

    .login-container:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        background: linear-gradient(145deg, rgba(255,255,255,0.95), rgba(255,255,255,0.85));
    }

    /* 🎨 Header styling */
    .login-container h2 {
        background: linear-gradient(90deg, #ff7e5f, #feb47b, #86a8e7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 25px;
        animation: fadeIn 1.5s ease;
    }

    /* 👕 Input fields */
    .login-container .form-control {
        border-radius: 10px;
        padding: 12px;
        border: 2px solid transparent;
        background-color: rgba(255, 255, 255, 0.8);
        transition: all 0.4s ease;
    }

    .login-container .form-control:focus {
        border-color: #ff7e5f;
        box-shadow: 0 0 10px rgba(255, 126, 95, 0.6);
        background-color: #fff;
    }

    /* ✨ Buttons with gradient glow */
    .login-container .btn-primary {
        background: linear-gradient(45deg, #ff6f61, #ffcc70, #6a11cb, #2575fc);
        background-size: 400% 400%;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        color: white;
        font-weight: 600;
        transition: all 0.4s ease;
        animation: gradientFlow 6s ease infinite;
    }

    .login-container .btn-primary:hover {
        transform: scale(1.07);
        box-shadow: 0 0 15px rgba(255, 126, 95, 0.8);
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    /* 🔗 Links */
    .login-container a {
        color: #ff7e5f;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .login-container a:hover {
        color: #6a11cb;
        text-shadow: 0 0 8px rgba(255, 200, 150, 0.8);
    }

    /* 💫 Animation effects */
    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
</style>

<div class="login-container">
    <h2>👕 Login to Your Account</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}">
        @csrf

        <div class="mb-3 text-start">
            <label>Email Address</label>
            <input type="email" name="email" placeholder ="Enter your email" class="form-control" required>
        </div>

        <div class="mb-3 text-start">
            <label>Password</label>
            <input type="password" name="password" placeholder ="Enter your password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="mt-3">
        Don’t have an account? <a href="{{ route('register') }}">Register here</a><br>
        <a href="{{ route('password.request') }}">Forgot Password?</a>
    </p>
</div>
@endsection
