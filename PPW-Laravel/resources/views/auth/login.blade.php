<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Elmin</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <main>
    <div class="content">
      <h1>Login</h1>

      <form class="admin-form" action="{{ route('login') }}" method="POST">
        @csrf

        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
          @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div>
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div>
          <label><input type="checkbox" name="remember"> Remember me</label>
        </div>

        <button class="btn" type="submit">Log in</button>

        <p style="font-size: 0.85rem; color: var(--ink-soft); margin-top: 1rem;">
          Don't have an account? <a href="{{ route('register') }}">Register here</a> &bull; <a href="{{ url('/') }}">Back to Home</a>
        </p>
      </form>
    </div>
  </main>
</body>
</html>