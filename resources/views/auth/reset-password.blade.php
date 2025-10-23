@extends('layouts.app')

@section('content')
<div class="reset-container">
  <div class="reset-card">
    <h2 class="reset-title">🔒 Reset Your Password</h2>

    @if ($errors->any())
      <div class="error-message">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    @if (session('status'))
      <div class="success-message">
        {{ session('status') }}
      </div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
      @csrf

      <input type="hidden" name="token" value="{{ $token }}">

      <div class="form-group">
        <label for="email">Email Address</label>
        <input type="email" name="email" id="email" value="{{ old('email') }}" required>
      </div>

      <div class="form-group">
        <label for="password">New Password</label>
        <input type="password" name="password" id="password" required>
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input type="password" name="password_confirmation" id="password_confirmation" required>
      </div>

      <button type="submit" class="btn-reset">Reset Password</button>
    </form>
  </div>
</div>
@endsection