<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register — Elmin</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
  <main>
    <div class="content">
      <h1>Register</h1>

      <form class="admin-form" action="{{ route('register') }}" method="POST">
        @csrf

        <div>
          <label for="name">Name</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required>
          @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div>
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required>
          @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div>
          <label for="password">Password</label>
          <input type="password" id="password" name="password" required>
          @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div>
          <label for="password_confirmation">Confirm password</label>
          <input type="password" id="password_confirmation" name="password_confirmation" required>
        </div>

        <button class="btn" type="submit">Create account</button>

       <p style="font-size: 0.85rem; color: var(--ink-soft); margin-top: 1rem;">
        Already have an account? <a href="{{ route('login') }}">Log in here</a> &bull; <a href="{{ url('/') }}">Back to Home</a>
      </p>
      </form>
    </div>
  </main>
</body>
</html>