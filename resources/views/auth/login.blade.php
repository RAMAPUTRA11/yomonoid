<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - YomonoID</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;800;900&display=swap');
        body { font-family: 'Inter', sans-serif; background: #fff; height: 100vh; display: flex; align-items: center; justify-content: center; margin: 0; }
        .login-box { width: 100%; max-width: 400px; padding: 40px; border: 2px solid #000; }
        .logo-login { height: 60px; display: block; margin: 0 auto 30px; }
        .form-control { border-radius: 0; border: 2px solid #eee; padding: 12px; font-size: 0.9rem; }
        .form-control:focus { border-color: #000; box-shadow: none; }
        .btn-login { background: #000; color: #fff; border: none; border-radius: 0; padding: 12px; width: 100%; font-weight: 900; text-transform: uppercase; letter-spacing: 1px; margin-top: 20px; }
        .btn-login:hover { background: #333; }
        .auth-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 5px; display: block; }
        .error-list { color: red; font-size: 0.75rem; margin-bottom: 20px; list-style: none; padding: 0; }
    </style>
</head>
<body>

<div class="login-box">
    <a href="/">
        <img src="{{ asset('images/logo_yomono.jpg') }}" alt="YomonoID" class="logo-login">
    </a>

    <h5 class="text-center fw-black text-uppercase mb-4" style="letter-spacing: -1px;">Login to Archive</h5>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="auth-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="mb-3">
            <label class="auth-label">Password</label>
            <input type="password" name="password" class="form-control" required autocomplete="current-password">
        </div>

        <div class="form-check mb-3">
            <input class="form-check-input rounded-0" type="checkbox" name="remember" id="remember_me">
            <label class="form-check-label small fw-bold text-uppercase" for="remember_me" style="font-size: 0.65rem;">
                Remember me
            </label>
        </div>

        <button type="submit" class="btn btn-login shadow">
            Sign In
        </button>

        <div class="text-center mt-4">
            <a href="{{ route('register') }}" class="text-dark small fw-bold text-decoration-none text-uppercase" style="font-size: 0.7rem;">Create an Account</a>
        </div>
    </form>
</div>

</body>
</html>