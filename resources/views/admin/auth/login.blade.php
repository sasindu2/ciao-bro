<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-background.css') }}">
</head>
<body class="app-shell">
    <div class="container" style="max-width: 520px; padding-top: 48px;">
        <div class="panel">
            <div class="brand" style="margin-bottom: 16px;">
                <img class="system-logo system-logo--admin" src="{{ asset('images/Logo.png') }}" alt="Ciao Broo">
                <div class="brand-copy">
                    <h1>Admin Login</h1>
                    <p>Ciao Broo dashboard access</p>
                </div>
            </div>

            <form method="post" action="{{ route('admin.login.store') }}" class="stack">
                @csrf
                <label class="stack tight">
                    <span class="muted">Email</span>
                    <input class="input" type="email" name="email" value="{{ old('email') }}" required>
                </label>
                <label class="stack tight">
                    <span class="muted">Password</span>
                    <input class="input" type="password" name="password" required>
                </label>
                <label class="item-meta">
                    <span class="muted">Remember me</span>
                    <input type="checkbox" name="remember" value="1">
                </label>
                <button class="btn btn-primary btn-block" type="submit">Sign in</button>
            </form>
        </div>
    </div>
</body>
</html>
