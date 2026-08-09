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
<body class="app-shell" data-order-feed-url="{{ route('admin.feed') }}" data-order-base-url="{{ url('admin/orders') }}" data-last-order-id="{{ $latestOrderId ?? 0 }}">
    <div class="container">
        <div class="brand-bar">
            <div class="brand">
                <img class="system-logo system-logo--admin" src="{{ asset('images/Logo.png') }}" alt="Ciao Broo">
                <div class="brand-copy">
                    <span class="admin-eyebrow">Ciao Broo back office</span>
                    <h1>@yield('page-title', 'Admin Dashboard')</h1>
                    <p>@yield('page-description', 'Keep service running smoothly.')</p>
                </div>
            </div>
            <form action="{{ route('admin.logout') }}" method="post">
                @csrf
                <button class="btn admin-logout" type="submit">
                    <svg aria-hidden="true" viewBox="0 0 24 24"><path d="M10 17l5-5-5-5M15 12H3m8-8h7a3 3 0 013 3v10a3 3 0 01-3 3h-7"/></svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>

        <nav class="nav-row panel" aria-label="Admin navigation">
            <a class="btn btn-secondary {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" href="{{ route('admin.dashboard') }}">Overview</a>
            <a class="btn btn-secondary {{ request()->routeIs('admin.orders.*') ? 'is-active' : '' }}" href="{{ route('admin.orders.index') }}">Orders <span class="nav-count" data-order-badge>0</span></a>
            <a class="btn btn-secondary {{ request()->routeIs('admin.categories.*') ? 'is-active' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a>
            <a class="btn btn-secondary {{ request()->routeIs('admin.items.*') ? 'is-active' : '' }}" href="{{ route('admin.items.index') }}">Menu items</a>
            <a class="btn btn-secondary {{ request()->routeIs('admin.stock.*') ? 'is-active' : '' }}" href="{{ route('admin.stock.index') }}">Stock</a>
            <a class="btn btn-secondary {{ request()->routeIs('admin.reports.*') ? 'is-active' : '' }}" href="{{ route('admin.reports.index') }}">Reports</a>
        </nav>

        @if (session('success'))
            <div class="flash success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="flash error">{{ $errors->first() }}</div>
        @endif

        @yield('content')
    </div>
    <script src="{{ asset('js/app.js') }}" defer></script>
    @stack('scripts')
    <script>
        document.querySelectorAll('[data-image-input]').forEach((input) => {
            input.addEventListener('change', () => {
                const name = document.getElementById(input.dataset.imageName);
                name.textContent = input.files.length ? input.files[0].name : 'No image selected';
            });
        });
    </script>
</body>
</html>
