<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — VAULT</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>
<div class="auth-split">
    <div class="auth-left">
        <div class="auth-brand">VAULT</div>
        <span class="auth-tagline">Premium Goods</span>
        <p class="auth-desc">Curated products for those who appreciate quality without compromise.</p>
    </div>
    <div class="auth-right">
        <div class="auth-box">
            <div class="auth-title">Welcome back.</div>
            <div class="auth-sub">Sign in to your account</div>
            @if(session('error'))<div class="alert alert-error">{{ session('error') }}</div>@endif
            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="lbl">Email</label>
                    <input class="inp" type="email" name="email" required autofocus>
                </div>
                <div class="form-group">
                    <label class="lbl">Password</label>
                    <input class="inp" type="password" name="password" required>
                </div>
                <div class="mt-2">
                    <button class="btn-auth" type="submit">Sign In</button>
                </div>
            </form>
            <div class="auth-switch mt-1">No account? <a href="{{ route('register') }}">Create one</a></div>
        </div>
    </div>
</div>
</body>
</html>
