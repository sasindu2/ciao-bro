<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#080503">
    <title>{{ config('app.name', 'Ciao Broo') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Italianno&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/storefront-fixes.css') }}">
    <link rel="stylesheet" href="{{ asset('css/menu-images.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-background.css') }}">
</head>
<body class="storefront">
    @php
        $layoutCartItems = $cartItems ?? collect();
        $layoutCartQuantity = $layoutCartItems->sum('quantity');
    @endphp
    <header class="site-header">
        <div class="site-header__inner">
            <a class="wordmark" href="{{ route('home') }}" aria-label="Ciao Broo home">
                <img class="system-logo system-logo--header" src="{{ asset('images/Logo.png') }}" alt="Ciao Broo">
            </a>
            <nav class="desktop-nav" aria-label="Main navigation">
                <a @class(['is-active' => request()->routeIs('home')]) href="{{ route('home') }}">Home</a>
                <a @class(['is-active' => request()->routeIs('customer.menu')]) href="{{ route('customer.menu') }}">Menu</a>
                <a @class(['is-active' => request()->routeIs('customer.cart')]) href="{{ route('customer.cart') }}">Cart</a>
                <a href="{{ route('home') }}#about">About us</a>
            </nav>
            <div class="header-actions">
                <a class="icon-button cart-trigger" href="{{ route('customer.cart') }}" aria-label="View cart">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 8h12l-1 12H7L6 8Zm3 0V6a3 3 0 0 1 6 0v2"/></svg>
                    @if ($layoutCartQuantity)
                        <span class="cart-count">{{ $layoutCartQuantity }}</span>
                    @endif
                </a>
                <button class="icon-button menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
            </div>
        </div>
        <div class="mobile-menu" hidden>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('customer.menu') }}">Menu</a>
            <a href="{{ route('customer.cart') }}">Cart</a>
            <a href="{{ route('home') }}#about">About us</a>
            <a href="{{ route('admin.login') }}">Admin</a>
        </div>
    </header>

    @if (session('success'))
        <div class="toast toast--success" role="status">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="toast toast--error" role="alert">{{ $errors->first() }}</div>
    @endif

    <main>@yield('content')</main>

    <nav class="bottom-nav" aria-label="Mobile navigation">
        <a @class(['is-active' => request()->routeIs('home')]) href="{{ route('home') }}"><svg viewBox="0 0 24 24"><path d="m3 11 9-8 9 8v10h-6v-6H9v6H3V11Z"/></svg><span>Home</span></a>
        <a @class(['is-active' => request()->routeIs('customer.menu')]) href="{{ route('customer.menu') }}"><svg viewBox="0 0 24 24"><path d="M6 3v8M3 3v5a3 3 0 0 0 6 0V3m0 18V8m7-5v18m0-8c3 0 5-2 5-5s-2-5-5-5"/></svg><span>Menu</span></a>
        <a class="bottom-nav__order" href="{{ route('customer.menu') }}"><svg viewBox="0 0 24 24"><path d="M6 8h12l-1 12H7L6 8Zm3 0V6a3 3 0 0 1 6 0v2"/></svg><span>Order Now</span></a>
        <a href="{{ route('home') }}#orders"><svg viewBox="0 0 24 24"><path d="M7 4h10v17H7V4Zm3-2h4v4h-4V2Zm0 8h4m-4 4h4"/></svg><span>Orders</span></a>
        <a @class(['is-active' => request()->routeIs('customer.cart')]) href="{{ route('customer.cart') }}"><svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm-7 9a7 7 0 0 1 14 0H5Z"/></svg><span>Cart</span></a>
    </nav>

    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
