<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — VAULT</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="/css/app.css" rel="stylesheet">
</head>
<body>
<div class="auth-split">
    <div class="auth-left">
        <div class="auth-brand">VAULT</div>
        <span class="auth-tagline">Premium Goods</span>
        <p class="auth-desc">Join thousands of members who trust VAULT for premium, hand-picked products.</p>
    </div>
    <div class="auth-right">
        <div class="auth-box">
            <div class="auth-title">Create account.</div>
            <div class="auth-sub">Join VAULT — it's free</div>
            <form action="{{ route('register.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="lbl">Full Name</label>
                    <input class="inp" type="text" name="name" required autofocus>
                </div>
                <div class="form-group">
                    <label class="lbl">Email</label>
                    <input class="inp" type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label class="lbl">Password</label>
                    <input class="inp" type="password" name="password" required>
                </div>
                <div class="mt-2">
                    <button class="btn-auth" type="submit">Create Account</button>
                </div>
            </form>
            <div class="auth-switch mt-1">Already have an account? <a href="{{ route('login') }}">Sign in</a></div>
        </div>
    </div>
</div>
</body>
</html>
