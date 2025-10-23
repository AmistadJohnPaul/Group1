@extends('layouts.app')

@section('content')
<style>
    /* 🌈 Animated gradient background with your existing image */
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

    /* 🧍‍♂️ Register Container */
    .register-container {
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 20px;
    }

    .register-card {
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.9), rgba(255, 255, 255, 0.8));
        border-radius: 25px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.25);
        width: 420px;
        padding: 40px 35px;
        text-align: center;
        transition: all 0.6s ease;
        animation: slideUp 1.2s ease-out;
        backdrop-filter: blur(8px);
    }

    .register-card:hover {
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.35);
        background: linear-gradient(145deg, rgba(255, 255, 255, 0.95), rgba(255, 255, 255, 0.85));
    }

    /* 🎨 Header styling */
    .register-title {
        background: linear-gradient(90deg, #ff7e5f, #feb47b, #86a8e7);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 25px;
        animation: fadeIn 1.5s ease;
    }

    /* 📋 Form Fields */
    .form-group {
        text-align: left;
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-weight: 600;
        color: #333;
        margin-bottom: 6px;
    }

    .form-group input {
        width: 100%;
        padding: 12px;
        border-radius: 10px;
        border: 2px solid transparent;
        background-color: rgba(255, 255, 255, 0.85);
        transition: all 0.4s ease;
        font-size: 15px;
    }

    .form-group input:focus {
        border-color: #ff7e5f;
        box-shadow: 0 0 10px rgba(255, 126, 95, 0.6);
        background-color: #fff;
    }

    /* ✨ Register Button */
    .btn-register {
        background: linear-gradient(45deg, #ff6f61, #ffcc70, #6a11cb, #2575fc);
        background-size: 400% 400%;
        border: none;
        border-radius: 12px;
        padding: 12px 25px;
        color: white;
        font-weight: 600;
        width: 100%;
        transition: all 0.4s ease;
        animation: gradientFlow 6s ease infinite;
        cursor: pointer;
    }

    .btn-register:hover {
        transform: scale(1.07);
        box-shadow: 0 0 15px rgba(255, 126, 95, 0.8);
    }

    /* 💬 Error & Success Messages */
    .error-message, .success-message {
        padding: 10px;
        border-radius: 10px;
        margin-bottom: 15px;
        font-weight: 500;
    }

    .error-message {
        background-color: rgba(255, 99, 71, 0.2);
        color: #c0392b;
        border: 1px solid #e74c3c;
    }

    .success-message {
        background-color: rgba(46, 204, 113, 0.2);
        color: #27ae60;
        border: 1px solid #2ecc71;
    }

    /* 🔗 Extra Links */
    .extra-links {
        margin-top: 15px;
        font-size: 14px;
    }

    .link {
        color: #ff7e5f;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
    }

    .link:hover {
        color: #6a11cb;
        text-shadow: 0 0 8px rgba(255, 200, 150, 0.8);
    }

    /* 💫 Animations */
    @keyframes slideUp {
        from { transform: translateY(50px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    @keyframes gradientFlow {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }
</style>

<div class="register-container">
  <div class="register-card">
    <h2 class="register-title">🧍‍♂️ Create Your Account</h2>

    {{-- Display Validation Errors --}}
    @if ($errors->any())
      <div class="error-message">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Display Success Message --}}
    @if (session('success'))
      <div class="success-message">
        {{ session('success') }}
      </div>
    @endif

    {{-- Registration Form --}}
    <form method="POST" action="{{ route('register.submit') }}">
      @csrf

      <div class="form-group">
        <label for="name">Full Name</label>
        <input type="text" name="name" id="name" placeholder="Enter your full name"
               value="{{ old('name') }}" required>
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" placeholder="Enter your email"
               value="{{ old('email') }}" required>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" name="password" id="password" placeholder="Create a password" required>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation"
               placeholder="Confirm your password" required>
      </div>

      <button type="submit" class="btn-register">Register</button>
    </form>

    <p class="extra-links">
      Already have an account?
      <a href="{{ route('login') }}" class="link">Login here</a>
    </p>
  </div>
</div>
@endsection
