@extends('layouts.app')

@section('content')
<div class="forgot-container">
  <div class="forgot-card">
    <h2 class="forgot-title">🔑 Forgot Password</h2>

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

    {{-- Display Status Message --}}
    @if (session('status'))
      <div class="success-message">
        📧 {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
      @csrf

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email"
               placeholder="Enter your registered email"
               value="{{ old('email') }}" required>
      </div>

      <button type="submit" class="btn-forgot">
        Send Reset Link
      </button>
    </form>

    <p class="extra-links">
      Remembered your password?
      <a href="{{ route('login') }}" class="link">Go back to Login</a>
    </p>
  </div>
</div>
@endsection