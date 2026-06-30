@extends('layouts.customer')

@section('content')
    @php
        $allCategories = ($categories['food'] ?? collect())->concat($categories['drink'] ?? collect());
        $firstFoodCategory = ($categories['food'] ?? collect())->first();
        $featured = $firstFoodCategory?->items->first();
        $cartQuantity = $cartItems->sum('quantity');
    @endphp

    <section class="hero">
        <div class="hero__inner">
            <div class="hero__copy">
                <span class="eyebrow">Authentic Italian flavours</span>
                <h1><span>Good Food</span><em>Great Mood</em></h1>
                <div class="flag-line"><i></i><i></i><i></i></div>
                <p>Delicious meals made with love. Order your favourites now!</p>
                <a class="button button--primary button--large" href="#menu">Order now <span>→</span></a>
            </div>
        </div>
    </section>

    <div class="page-shell">
        <form class="search-bar" role="search" onsubmit="return false">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m16.5 16.5 4 4"/></svg>
            <input type="search" id="menu-search" placeholder="Search for food..." autocomplete="off" aria-label="Search menu">
            <button type="button" class="filter-button" aria-label="Show all menu items" title="Clear filters">
                <svg viewBox="0 0 24 24"><path d="M4 7h10m4 0h2M4 12h3m4 0h9M4 17h8m4 0h4M14 5v4M7 10v4m5 1v4"/></svg>
            </button>
        </form>

        <section class="category-section" aria-labelledby="categories-title">
            <div class="section-heading">
                <div><span class="section-kicker">Popular categories</span><h2 id="categories-title">What are you <em>craving?</em></h2></div>
                <button class="text-button" type="button" data-category="all">View all <span>→</span></button>
            </div>
            <div class="category-rail">
                @foreach ($allCategories as $category)
                    @php $categoryIcon = $category->type === 'drink' ? '🥤' : (str_contains(strtolower($category->name), 'pizza') ? '🍕' : '🍝'); @endphp
                    <button class="category-card" type="button" data-category="category-{{ $category->id }}">
                        <span class="category-card__image category-card__image--{{ $category->type }}">{{ $categoryIcon }}</span>
                        <strong>{{ $category->name }}</strong>
                        <small>{{ $category->items->count() }} items</small>
                    </button>
                @endforeach
                @if ($allCategories->isEmpty())
                    <p class="empty-state">Categories will appear here when the menu is published.</p>
                @endif
            </div>
        </section>

        @if ($featured)
            <section class="special-card" id="offers">
                <div class="special-card__copy">
                    <span>Today’s special</span>
                    <h2>{{ $featured->name }}</h2>
                    <p>{{ $featured->description }}</p>
                    <strong>€{{ number_format((float) $featured->price, 2, ',', '.') }}</strong>
                    <a href="#menu" class="button button--primary">Order now <span>→</span></a>
                </div>
                <div class="special-card__pizza" aria-hidden="true"></div>
                <div class="discount-badge">Chef’s<br><b>Pick</b></div>
            </section>
        @endif

        <section class="benefits" id="about" aria-label="Why order from us">
            <div><span class="benefit-icon">♨</span><p><strong>Fast preparation</strong><small>Fresh and ready without the wait</small></p></div>
            <div><span class="benefit-icon benefit-icon--green">✓</span><p><strong>Best quality</strong><small>Fresh ingredients &amp; top quality</small></p></div>
            <div><span class="benefit-icon">▣</span><p><strong>Secure ordering</strong><small>Reliable session-based checkout</small></p></div>
        </section>

        <section class="menu-layout" id="menu">
            <div class="menu-content">
                <div class="section-heading menu-heading">
                    <div><span class="section-kicker">Our menu</span><h2>Made fresh, <em>just for you.</em></h2></div>
                    <span class="menu-result-count">{{ $allCategories->sum(fn ($category) => $category->items->count()) }} dishes</span>
                </div>

                <div class="no-results" hidden>No dishes match your search.</div>
                @foreach (['food' => 'Food', 'drink' => 'Drinks'] as $type => $label)
                    @foreach (($categories[$type] ?? collect()) as $category)
                        <section class="menu-category" data-category-group="category-{{ $category->id }}">
                            <div class="menu-category__heading"><h3>{{ $category->name }}</h3><span>{{ $label }}</span></div>
                            <div class="menu-grid">
                                @foreach ($category->items as $item)
                                    <article class="dish-card" data-menu-item data-name="{{ strtolower($item->name . ' ' . $item->description . ' ' . $category->name) }}">
                                        <div class="dish-card__visual dish-card__visual--{{ $type }}">
                                            <span>{{ $type === 'drink' ? '🥤' : '🍕' }}</span>
                                            @if ($item->is_available)<small>Available</small>@endif
                                        </div>
                                        <div class="dish-card__body">
                                            <div class="dish-card__title"><h4>{{ $item->name }}</h4><strong>€{{ number_format((float) $item->price, 2, ',', '.') }}</strong></div>
                                            <p>{{ $item->description ?: 'Prepared fresh by our kitchen.' }}</p>
                                            @if ($type === 'drink' && $item->drinkStock)
                                                <span class="stock-note">{{ $item->drinkStock->available_quantity }} in stock</span>
                                            @endif
                                            <form action="{{ route('customer.cart.add', $item) }}" method="post" class="add-form">
                                                @csrf
                                                <label><span class="sr-only">Quantity for {{ $item->name }}</span><button type="button" class="qty-button" data-action="minus">−</button><input type="number" name="quantity" min="1" max="99" value="1"><button type="button" class="qty-button" data-action="plus">+</button></label>
                                                <button class="button button--primary" type="submit" @disabled(! $item->is_available)>Add <span>+</span></button>
                                            </form>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                @endforeach
            </div>

            <aside class="cart-panel" id="cart">
                <div class="cart-panel__heading"><div><span class="section-kicker">Your order</span><h2>My cart</h2></div><span>{{ $cartQuantity }} {{ Str::plural('item', $cartQuantity) }}</span></div>
                <div class="cart-lines">
                    @forelse ($cartItems as $line)
                        <div class="cart-line">
                            <div class="cart-line__icon">{{ $line['item']->category->type === 'drink' ? '🥤' : '🍕' }}</div>
                            <div><strong>{{ $line['item']->name }}</strong><small>Qty {{ $line['quantity'] }}</small><span>€{{ number_format($line['subtotal'], 2, ',', '.') }}</span></div>
                            <form action="{{ route('customer.cart.remove', $line['item']) }}" method="post">@csrf @method('DELETE')<button type="submit" aria-label="Remove {{ $line['item']->name }}">×</button></form>
                        </div>
                    @empty
                        <div class="cart-empty"><span>🛍️</span><strong>Your cart is empty</strong><p>Add something delicious from the menu.</p></div>
                    @endforelse
                </div>
                <div class="cart-total"><span>Total</span><strong>€{{ number_format($cartTotal, 2, ',', '.') }}</strong></div>
                <form action="{{ route('customer.orders.confirm') }}" method="post">@csrf<button class="button button--primary button--block" type="submit" @disabled($cartItems->isEmpty())>Confirm order <span>→</span></button></form>
                <small class="session-note">Order session: {{ Str::limit($customerSession->session_key, 18) }}</small>
            </aside>
        </section>

        @if ($orders->isNotEmpty())
            <section class="recent-orders" id="orders">
                <div class="section-heading"><div><span class="section-kicker">Order history</span><h2>Your recent orders</h2></div></div>
                <div class="recent-orders__grid">
                    @foreach ($orders as $order)
                        <a href="{{ route('customer.orders.show', $order) }}"><span>#{{ $order->order_number }}</span><small>{{ $order->created_at?->format('d M, H:i') }}</small><strong>€{{ number_format((float) $order->grand_total, 2, ',', '.') }}</strong><em>{{ ucfirst($order->status) }}</em></a>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
