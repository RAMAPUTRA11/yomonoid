<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Archive - YomonoID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background: #fff; min-height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; padding: 20px 0; }
        .register-box { width: 100%; max-width: 450px; padding: 40px; border: 2px solid #000; background: #fff; }
        .logo-auth { height: 50px; display: block; margin: 0 auto 25px; }
        .form-control { border-radius: 0; border: 2px solid #eee; padding: 12px; font-size: 0.85rem; }
        .form-control:focus { border-color: #000; box-shadow: none; }
        .btn-auth { background: #000; color: #fff; border: none; border-radius: 0; padding: 12px; width: 100%; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; transition: 0.3s; }
        .btn-auth:hover { background: #333; }
        .auth-label { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; display: block; color: #666; }
        .error-text { color: #ff0000; font-size: 0.7rem; margin-top: 5px; display: block; font-weight: 600; }
    </style>
</head>
<body>

<div class="register-box">
    <a href="/">
        <img src="{{ asset('images/logo_yomono.jpg') }}" alt="YomonoID" class="logo-auth">
    </a>

    <h5 class="text-center fw-black text-uppercase mb-4" style="letter-spacing: -1px;">Create Account</h5>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label class="auth-label">Full Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus autocomplete="name">
            @error('name') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="auth-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autocomplete="username">
            @error('email') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="auth-label">Password</label>
            <input type="password" name="password" class="form-control" required autocomplete="new-password">
            @error('password') <span class="error-text">{{ $message }}</span> @enderror
        </div>

        <div class="mb-4">
            <label class="auth-label">Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
        </div>

        <button type="submit" class="btn btn-auth">
            Join Now
        </button>

        <div class="text-center mt-4 pt-2 border-top">
            <p class="small fw-bold text-muted mb-1" style="font-size: 0.6rem;">ALREADY REGISTERED?</p>
            <a href="{{ route('login') }}" class="text-dark small fw-black text-decoration-none text-uppercase" style="font-size: 0.75rem;">Login to Account</a>
        </div>
    </form>
</div>

</body>
</html>