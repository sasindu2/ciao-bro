@extends('layouts.customer')

@section('content')
    <section class="hero">
        <div class="hero__inner">
            <div class="hero__copy">
                <span class="eyebrow">Authentic Italian flavours</span>
                <h1><span>Good Food</span><em>Great Mood</em></h1>
                <div class="flag-line"><i></i><i></i><i></i></div>
                <p>Delicious meals made with love. Order your favourites now!</p>
                <a class="button button--primary button--large" href="{{ route('customer.menu') }}">Order now <span>&rarr;</span></a>
            </div>
        </div>
    </section>

    <div class="page-shell">
        <section class="category-section" aria-labelledby="categories-title">
            <div class="section-heading">
                <div><span class="section-kicker">Popular categories</span><h2 id="categories-title">What are you <em>craving?</em></h2></div>
                <a class="text-button" href="{{ route('customer.menu') }}">View all <span>&rarr;</span></a>
            </div>
            <div class="category-rail">
                @foreach ($allCategories as $category)
                    @php $categoryIcon = $category->type === 'drink' ? '&#129380;' : (str_contains(strtolower($category->name), 'pizza') ? '&#127829;' : '&#127837;'); @endphp
                    <a class="category-card" href="{{ route('customer.menu') }}">
                        @if ($category->image_path && str_starts_with($category->image_path, 'category-images/'))
                            <img class="category-card__image category-card__image--uploaded" src="{{ route('categories.image', $category) }}" alt="{{ $category->name }}">
                        @else
                            <span class="category-card__image category-card__image--{{ $category->type }}">{!! $categoryIcon !!}</span>
                        @endif
                        <strong>{{ $category->name }}</strong>
                        <small>{{ $category->items->count() }} items</small>
                    </a>
                @endforeach
                @if ($allCategories->isEmpty())
                    <p class="empty-state">Categories will appear here when the menu is published.</p>
                @endif
            </div>
        </section>

        @if ($featured)
            <section class="special-card" id="offers">
                <div class="special-card__copy">
                    <span>Today's special</span>
                    <h2>{{ $featured->name }}</h2>
                    <p>{{ $featured->description }}</p>
                    <strong>&euro;{{ number_format((float) $featured->price, 2, ',', '.') }}</strong>
                    <a href="{{ route('customer.menu') }}" class="button button--primary">Order now <span>&rarr;</span></a>
                </div>
                <div class="special-card__pizza" aria-hidden="true"></div>
                <div class="discount-badge">Chef's<br><b>Pick</b></div>
            </section>
        @endif

        <section class="benefits" id="about" aria-label="Why order from us">
            <div><span class="benefit-icon">&#9828;</span><p><strong>Fast preparation</strong><small>Fresh and ready without the wait</small></p></div>
            <div><span class="benefit-icon benefit-icon--green">&#10003;</span><p><strong>Best quality</strong><small>Fresh ingredients &amp; top quality</small></p></div>
            <div><span class="benefit-icon">&#9635;</span><p><strong>Secure ordering</strong><small>Reliable session-based checkout</small></p></div>
        </section>

        @if ($orders->isNotEmpty())
            <section class="recent-orders" id="orders">
                <div class="section-heading"><div><span class="section-kicker">Order history</span><h2>Your recent orders</h2></div></div>
                <div class="recent-orders__grid">
                    @foreach ($orders as $order)
                        <a href="{{ route('customer.orders.show', $order) }}"><span>#{{ $order->order_number }}</span><small>{{ $order->created_at?->format('d M, H:i') }}</small><strong>&euro;{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong><em>{{ ucfirst($order->status) }}</em></a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
