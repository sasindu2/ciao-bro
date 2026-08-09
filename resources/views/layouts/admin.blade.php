<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin - {{ config('app.name', 'Ciao Broo') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="{{ asset('css/logo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-background.css') }}">
</head>
<body class="app-shell" data-order-feed-url="{{ route('admin.feed') }}" data-last-order-id="{{ $latestOrderId ?? 0 }}">
    <div class="container">
        <div class="brand-bar">
            <div class="brand">
                <img class="system-logo system-logo--admin" src="{{ asset('images/Logo.png') }}" alt="Ciao Broo">
                <div class="brand-copy">
                    <h1>Admin Dashboard</h1>
                    <p>Orders, stock, reports</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button class="btn admin-logout" type="submit">Logout</button>
            </form>
        </div>

        <div class="nav-row panel">
            <a class="btn btn-secondary" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="btn btn-secondary" href="{{ route('admin.orders.index') }}">Orders</a>
            <a class="btn btn-secondary" href="{{ route('admin.categories.index') }}">Categories</a>
            <a class="btn btn-secondary" href="{{ route('admin.items.index') }}">Items</a>
            <a class="btn btn-secondary" href="{{ route('admin.stock.index') }}">Stock</a>
            <a class="btn btn-secondary" href="{{ route('admin.reports.index') }}">Reports</a>
            <span class="badge warning" data-order-badge>0</span>
        </div>

        @if (session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
