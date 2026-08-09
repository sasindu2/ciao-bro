<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#080503">
    <title>Login - {{ config('app.name', 'Ciao Broo') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Italianno&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/storefront-fixes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-background.css') }}">
</head>
<body class="storefront login-screen">
    @if (session('success'))
        <div class="toast toast--success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="toast toast--error" role="alert">{{ $errors->first() }}</div>
    @endif

    <main class="login-page">
        <section class="login-card" aria-labelledby="customer-login-title">
            <img class="system-logo system-logo--login" src="{{ asset('images/Logo.png') }}" alt="Ciao Broo">
            <div>
                <span class="section-kicker">Customer login</span>
                <h1 id="customer-login-title">Welcome to Ciao Broo</h1>
            </div>

            <form action="{{ route('customer.login') }}" method="post" class="customer-login__form">
                @csrf
                <label>
                    <span>Name</span>
                    <input type="text" name="display_name" value="{{ old('display_name') }}" placeholder="Mario Rossi" autocomplete="name" required autofocus>
                </label>
                <label>
                    <span>Phone number</span>
                    <input type="tel" name="phone_number" value="{{ old('phone_number') }}" placeholder="+39 333 123 4567" autocomplete="tel" required>
                </label>
                <button class="button button--primary button--block" type="submit">Login</button>
            </form>

            <a class="text-button" href="{{ route('admin.login') }}">Admin login</a>
        </section>
    </main>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
